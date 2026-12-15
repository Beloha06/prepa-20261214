<?php

require_once __DIR__ . '/../config/db.php';

/* ============================================================
 *  Références (formulaires)
 * ========================================================== */

function listeMotos(): array
{
    return db()
        ->query('SELECT id, immatriculation, modele FROM moto ORDER BY immatriculation')
        ->fetchAll();
}

function listeLivreurs(): array
{
    return db()
        ->query('SELECT id, nom FROM livreur ORDER BY nom')
        ->fetchAll();
}

function listeTrajets(): array
{
    $sql = 'SELECT t.id, t.distance_km, d.nom AS depot, z.nom AS zone
              FROM trajet t
              JOIN depot d ON d.id = t.depot_id
              JOIN zone  z ON z.id = t.zone_id
             ORDER BY d.nom, z.nom';
    return db()->query($sql)->fetchAll();
}

/* ============================================================
 *  Contrôles et saisie d'une tournée  (partie 3)
 * ========================================================== */

/**
 * Contrôles de saisie d'une tournée :
 * - la fin est postérieure au début ;
 * - la moto n'est pas en panne sur la période ;
 * - un livreur ne change pas de moto en cours de tournée
 *   (même jour = même moto, et pas de chevauchement avec une autre moto).
 */
function controlerTournee(int $motoId, int $livreurId, string $debut, string $fin): array
{
    $erreurs = [];

    if ($motoId <= 0) {
        $erreurs[] = 'Choisissez une moto.';
    }
    if ($livreurId <= 0) {
        $erreurs[] = 'Choisissez un livreur.';
    }
    if ($debut === '' || $fin === '') {
        $erreurs[] = 'La date/heure de début et la date/heure de fin sont obligatoires.';
    } elseif ($fin <= $debut) {
        $erreurs[] = 'La fin doit être postérieure au début.';
    }
    if ($erreurs !== []) {
        return $erreurs;
    }

    // La moto ne doit pas être en panne sur la période de la tournée.
    $sql = 'SELECT id, date_debut, date_fin, motif
              FROM panne
             WHERE moto_id = ?
               AND date_debut <= DATE(?)
               AND (date_fin IS NULL OR date_fin >= DATE(?))';
    $stmt = db()->prepare($sql);
    $stmt->execute([$motoId, $fin, $debut]);
    $panne = $stmt->fetch();
    if ($panne !== false) {
        $periode = 'du ' . date('d/m/Y', strtotime($panne['date_debut']))
            . ' au ' . ($panne['date_fin'] ? date('d/m/Y', strtotime($panne['date_fin'])) : 'en cours');
        $erreurs[] = 'Cette moto est en panne ' . $periode
            . ' (tournée impossible du ' . date('d/m/Y', strtotime($debut)) . ' au '
            . date('d/m/Y', strtotime($fin)) . ').';
    }

    $sql = 'SELECT id, moto_id
              FROM tournee
             WHERE livreur_id = ?
               AND (DATE(debut) = DATE(?) OR (debut < ? AND fin > ?))';
    $stmt = db()->prepare($sql);
    $stmt->execute([$livreurId, $debut, $fin, $debut]);

    foreach ($stmt->fetchAll() as $autre) {
        if ((int) $autre['moto_id'] !== $motoId) {
            $erreurs[] = 'Ce livreur est déjà sur une autre moto ce jour-là (tournée n°'
                . (int) $autre['id'] . ') : un livreur ne change pas de moto en cours de tournée.';
            break;
        }
    }

    return $erreurs;
}

function insererTournee(array $d): void
{
    $sql = 'INSERT INTO tournee (moto_id, livreur_id, trajet_id, debut, fin, recette, carburant)
            VALUES (?, ?, ?, ?, ?, ?, ?)';
    db()->prepare($sql)->execute([
        (int) $d['moto_id'],
        (int) $d['livreur_id'],
        (int) $d['trajet_id'],
        $d['debut'],
        $d['fin'],
        (int) $d['recette'],
        (int) $d['carburant'],
    ]);
}

/* ============================================================
 *  Partie 4 — Bénéfices et rentabilité
 *  (mêmes requêtes que database/requetes.sql)
 * ========================================================== */

/** 1. Liste par jour des motos et du livreur, avec km, recette, carburant. */
function listeJournal(): array
{
    $sql = 'SELECT DATE(t.debut)       AS jour,
                   m.immatriculation   AS moto,
                   l.nom               AS livreur,
                   SUM(tr.distance_km) AS km_effectues,
                   SUM(t.recette)      AS montant_recette,
                   SUM(t.carburant)    AS montant_carburant
              FROM tournee t
              JOIN moto    m ON m.id   = t.moto_id
              JOIN livreur l ON l.id   = t.livreur_id
              JOIN trajet  tr ON tr.id = t.trajet_id
             GROUP BY DATE(t.debut), m.id, m.immatriculation, l.id, l.nom
             ORDER BY jour, moto';
    return db()->query($sql)->fetchAll();
}

/** 2. Total du bénéfice par moto (bénéfice = recette − carburant). */
function beneficeParMoto(): array
{
    $sql = 'SELECT m.immatriculation,
                   m.modele,
                   SUM(t.recette - t.carburant) AS total_benefice,
                   COUNT(*)                     AS nb_tournees
              FROM tournee t
              JOIN moto m ON m.id = t.moto_id
             GROUP BY m.id, m.immatriculation, m.modele
             ORDER BY total_benefice DESC';
    return db()->query($sql)->fetchAll();
}

/** 3. Total du bénéfice par jour. */
function beneficeParJour(): array
{
    $sql = 'SELECT DATE(debut)              AS jour,
                   SUM(recette - carburant) AS total_benefice,
                   COUNT(*)                 AS nb_tournees
              FROM tournee
             GROUP BY DATE(debut)
             ORDER BY jour';
    return db()->query($sql)->fetchAll();
}

/** 4. Tournées les plus rentables par jour (bénéfice maximal de la journée). */
function tourneesRentables(): array
{
    $sql = 'SELECT DATE(t.debut)             AS jour,
                   m.immatriculation         AS moto,
                   l.nom                     AS livreur,
                   TIME(t.debut)             AS heure_debut,
                   (t.recette - t.carburant) AS benefice
              FROM tournee t
              JOIN moto    m ON m.id = t.moto_id
              JOIN livreur l ON l.id = t.livreur_id
              JOIN (
                    SELECT DATE(debut)              AS jour,
                           MAX(recette - carburant) AS benefice_max
                      FROM tournee
                     GROUP BY DATE(debut)
              ) x ON x.jour = DATE(t.debut)
             WHERE (t.recette - t.carburant) = x.benefice_max
             ORDER BY jour, heure_debut';
    return db()->query($sql)->fetchAll();
}

/* ============================================================
 *  Partie 5 — Pannes et disponibilité
 * ========================================================== */

function listePannes(): array
{
    $sql = 'SELECT p.id, p.date_debut, p.date_fin, p.motif,
                   m.immatriculation
              FROM panne p
              JOIN moto m ON m.id = p.moto_id
             ORDER BY p.date_debut DESC, m.immatriculation';
    return db()->query($sql)->fetchAll();
}

/** Contrôles de saisie d'une période de panne. */
function controlerPanne(int $motoId, string $debut, string $fin): array
{
    $erreurs = [];

    if ($motoId <= 0) {
        $erreurs[] = 'Choisissez une moto.';
    }
    if ($debut === '' || !validerDate($debut)) {
        $erreurs[] = 'La date de début est obligatoire (format AAAA-MM-JJ).';
    }
    if ($fin !== '' && !validerDate($fin)) {
        $erreurs[] = 'La date de fin doit être au format AAAA-MM-JJ.';
    }
    if ($erreurs !== []) {
        return $erreurs;
    }
    if ($fin !== '' && $fin < $debut) {
        $erreurs[] = 'La date de fin doit être postérieure ou égale à la date de début.';
    }
    if ($erreurs !== []) {
        return $erreurs;
    }

    // Pas de deux pannes qui se chevauchent pour la même moto.
    $sql = 'SELECT id, date_debut, date_fin
              FROM panne
             WHERE moto_id = ?
               AND date_debut <= ?
               AND (date_fin IS NULL OR date_fin >= ?)';
    $stmt = db()->prepare($sql);
    $stmt->execute([$motoId, $fin !== '' ? $fin : $debut, $debut]);
    $chevauchement = $stmt->fetch();
    if ($chevauchement !== false) {
        $deja = 'du ' . date('d/m/Y', strtotime($chevauchement['date_debut']))
            . ' au ' . ($chevauchement['date_fin']
                ? date('d/m/Y', strtotime($chevauchement['date_fin'])) : 'en cours');
        $erreurs[] = 'Cette moto est déjà en panne ' . $deja . ' : la période demandée se chevauche.';
    }

    return $erreurs;
}

function insererPanne(int $motoId, string $debut, string $fin, string $motif): void
{
    $sql = 'INSERT INTO panne (moto_id, date_debut, date_fin, motif) VALUES (?, ?, ?, ?)';
    db()->prepare($sql)->execute([$motoId, $debut, $fin !== '' ? $fin : null, $motif]);
}

/** 1. Motos disponibles à une date donnée (non en panne ce jour-là). */
function motosDisponibles(string $date): array
{
    $sql = 'SELECT m.id, m.immatriculation, m.modele
              FROM moto m
             WHERE NOT EXISTS (
                    SELECT 1
                      FROM panne p
                     WHERE p.moto_id = m.id
                       AND p.date_debut <= ?
                       AND (p.date_fin IS NULL OR p.date_fin >= ?)
             )
             ORDER BY m.immatriculation';
    $stmt = db()->prepare($sql);
    $stmt->execute([$date, $date]);
    return $stmt->fetchAll();
}

/** Motos en panne à une date donnée (pour afficher le contraire aussi). */
function motosEnPanne(string $date): array
{
    $sql = 'SELECT m.immatriculation, p.date_debut, p.date_fin, p.motif
              FROM panne p
              JOIN moto m ON m.id = p.moto_id
             WHERE p.date_debut <= ?
               AND (p.date_fin IS NULL OR p.date_fin >= ?)
             ORDER BY m.immatriculation';
    $stmt = db()->prepare($sql);
    $stmt->execute([$date, $date]);
    return $stmt->fetchAll();
}

/**
 * 2. Taux de pannes par mois et par moto, en pourcentage.
 * Base : 25 jours de travail par mois.
 */
function tauxPannes(): array
{
    $sql = 'SELECT m.immatriculation                       AS moto,
                   mois.mois                               AS mois,
                   COALESCE(SUM(
                       GREATEST(0,
                           DATEDIFF(
                               LEAST(COALESCE(p.date_fin, \'2099-12-31\'), LAST_DAY(mois.mois)),
                               GREATEST(p.date_debut, mois.mois)
                           ) + 1
                       )
                   ), 0)                                   AS jours_panne,
                   ROUND(100 * COALESCE(SUM(
                       GREATEST(0,
                           DATEDIFF(
                               LEAST(COALESCE(p.date_fin, \'2099-12-31\'), LAST_DAY(mois.mois)),
                               GREATEST(p.date_debut, mois.mois)
                           ) + 1
                       )
                   ), 0) / 25, 1)                          AS taux_pourcentage
              FROM moto m
              CROSS JOIN (
                    SELECT DISTINCT DATE_FORMAT(debut, \'%Y-%m-01\') AS mois
                      FROM tournee
              ) mois
              LEFT JOIN panne p
                     ON p.moto_id = m.id
                    AND p.date_debut <= LAST_DAY(mois.mois)
                    AND (p.date_fin IS NULL OR p.date_fin >= mois.mois)
             GROUP BY m.id, m.immatriculation, mois.mois
             ORDER BY mois, moto';
    return db()->query($sql)->fetchAll();
}

/* ============================================================
 *  Partie 6 — Salaire des livreurs
 *  Versement = total des recettes de la moto du livreur pour la
 *  journée. Taux et minimums historisés par date d'effet : on
 *  applique toujours la valeur en vigueur à la date du travail,
 *  les salaires déjà calculés ne changent donc jamais.
 * ========================================================== */

/** 1. Salaire journalier de chaque livreur pour une date donnée. */
function salairesDuJour(string $date): array
{
    $sql = 'SELECT DATE(t.debut)                              AS jour,
                   l.nom                                      AS livreur,
                   m.immatriculation                          AS moto,
                   SUM(t.recette)                             AS versement,
                   COALESCE(vm.montant, 0)                    AS versement_minimum,
                   ps.taux_atteint,
                   ps.taux_non_atteint,
                   CASE WHEN SUM(t.recette) >= COALESCE(vm.montant, 0)
                        THEN ps.taux_atteint
                        ELSE ps.taux_non_atteint
                   END                                        AS taux_applique,
                   ROUND(SUM(t.recette) *
                         CASE WHEN SUM(t.recette) >= COALESCE(vm.montant, 0)
                              THEN ps.taux_atteint
                              ELSE ps.taux_non_atteint
                         END / 100)                           AS salaire
              FROM tournee t
              JOIN moto    m ON m.id = t.moto_id
              JOIN livreur l ON l.id = t.livreur_id
              LEFT JOIN versement_minimum vm
                     ON vm.moto_id = t.moto_id
                    AND vm.date_effet = (
                          SELECT MAX(v2.date_effet)
                            FROM versement_minimum v2
                           WHERE v2.moto_id = t.moto_id
                             AND v2.date_effet <= DATE(t.debut)
                    )
              JOIN parametre_salaire ps
                ON ps.date_effet = (
                          SELECT MAX(p2.date_effet)
                            FROM parametre_salaire p2
                           WHERE p2.date_effet <= DATE(t.debut)
                    )
             WHERE DATE(t.debut) = ?
             GROUP BY DATE(t.debut), t.livreur_id, l.nom, t.moto_id,
                      m.immatriculation, vm.montant,
                      ps.taux_atteint, ps.taux_non_atteint
             ORDER BY livreur';
    $stmt = db()->prepare($sql);
    $stmt->execute([$date]);
    return $stmt->fetchAll();
}

/** Historique des pourcentages (les lignes passées ne sont pas modifiables). */
function listeTaux(): array
{
    $sql = 'SELECT date_effet, taux_atteint, taux_non_atteint
              FROM parametre_salaire
             ORDER BY date_effet DESC';
    return db()->query($sql)->fetchAll();
}

/**
 * Ajoute (ou met à jour si la date est future) un jeu de pourcentages.
 * Un paramètre déjà en vigueur n'est jamais écrasé : c'est ce qui
 * garantit que les anciens salaires restent inchangés.
 */
function controlerTaux(string $dateEffet, $tauxAtteint, $tauxNonAtteint): array
{
    $erreurs = [];

    if (!validerDate($dateEffet)) {
        $erreurs[] = 'La date d\'effet doit être au format AAAA-MM-JJ.';
    }
    $champs = ['taux atteint (25 %)' => $tauxAtteint, 'taux non atteint (8 %)' => $tauxNonAtteint];
    foreach ($champs as $libelle => $valeur) {
        if ($valeur === '' || !is_numeric($valeur) || (float) $valeur < 0 || (float) $valeur > 100) {
            $erreurs[] = 'Le ' . $libelle . ' doit être un pourcentage entre 0 et 100.';
        }
    }
    if ($erreurs !== []) {
        return $erreurs;
    }

    $stmt = db()->prepare('SELECT 1 FROM parametre_salaire WHERE date_effet = ?');
    $stmt->execute([$dateEffet]);
    if ($stmt->fetch() !== false && $dateEffet <= date('Y-m-d')) {
        $erreurs[] = 'Un pourcentage s\'applique déjà à cette date : ajoutez une date d\'effet plus '
            . 'récente, sinon les salaires déjà calculés changeraient.';
    }

    return $erreurs;
}

function insererTaux(string $dateEffet, $tauxAtteint, $tauxNonAtteint): void
{
    $sql = 'INSERT INTO parametre_salaire (date_effet, taux_atteint, taux_non_atteint)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE taux_atteint = VALUES(taux_atteint),
                                    taux_non_atteint = VALUES(taux_non_atteint)';
    db()->prepare($sql)->execute([$dateEffet, (float) $tauxAtteint, (float) $tauxNonAtteint]);
}

/** Historique des versements minimums par moto. */
function listeMinimums(): array
{
    $sql = 'SELECT v.moto_id, m.immatriculation, v.date_effet, v.montant
              FROM versement_minimum v
              JOIN moto m ON m.id = v.moto_id
             ORDER BY m.immatriculation, v.date_effet DESC';
    return db()->query($sql)->fetchAll();
}

function controlerMinimum(int $motoId, string $dateEffet, $montant): array
{
    $erreurs = [];

    if ($motoId <= 0) {
        $erreurs[] = 'Choisissez une moto.';
    }
    if (!validerDate($dateEffet)) {
        $erreurs[] = 'La date d\'effet doit être au format AAAA-MM-JJ.';
    }
    if ($montant === '' || !ctype_digit((string) $montant)) {
        $erreurs[] = 'Le versement minimum doit être un montant entier en Ariary.';
    }
    if ($erreurs !== []) {
        return $erreurs;
    }

    $stmt = db()->prepare('SELECT 1 FROM versement_minimum WHERE moto_id = ? AND date_effet = ?');
    $stmt->execute([$motoId, $dateEffet]);
    if ($stmt->fetch() !== false && $dateEffet <= date('Y-m-d')) {
        $erreurs[] = 'Un versement minimum s\'applique déjà à cette moto pour cette date : '
            . 'choisissez une date d\'effet plus récente.';
    }

    return $erreurs;
}

function insererMinimum(int $motoId, string $dateEffet, $montant): void
{
    $sql = 'INSERT INTO versement_minimum (moto_id, date_effet, montant)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE montant = VALUES(montant)';
    db()->prepare($sql)->execute([$motoId, $dateEffet, (int) $montant]);
}

/* ============================================================
 *  Utilitaires
 * ========================================================== */

/** Vrai si la chaîne est une date valide au format AAAA-MM-JJ. */
function validerDate(string $date): bool
{
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m)) {
        return false;
    }
    return checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
}

/** Liste des jours qui ont vu au moins une tournée (pour les listes déroulantes). */
function joursDeTournee(): array
{
    return db()
        ->query('SELECT DISTINCT DATE(debut) AS jour FROM tournee ORDER BY jour DESC')
        ->fetchAll();
}
