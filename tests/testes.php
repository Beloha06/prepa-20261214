<?php

/**
 * Tests de bout en bout — Coopérative de livraison à moto.
 *
 * Exécution (les identifiants sont ceux de config/db.php, surchargeables
 * par variables d'environnement) :
 *
 *     php tests/testes.php
 *     DB_HOST=127.0.0.1 DB_PORT=3307 php tests/testes.php
 *
 * Avec TEST_URL, les pages HTTP sont aussi testées (le serveur doit
 * tourner : php -S 127.0.0.1:8099 -t public public/index.php) :
 *
 *     TEST_URL=http://127.0.0.1:8099 php tests/testes.php
 *
 * Sortie : une ligne [OK] ou [ECHEC] par vérification, puis le bilan.
 * Code retour 0 si tout est OK, 1 sinon.
 */

require __DIR__ . '/../config/db.php';
require __DIR__ . '/../app/models.php';

$tests = 0;
$echecs = 0;

function ok(bool $condition, string $libelle): void
{
    global $tests, $echecs;
    $tests++;
    if ($condition) {
        echo "[OK]    " . $libelle . "\n";
    } else {
        $echecs++;
        echo "[ECHEC] " . $libelle . "\n";
    }
}

/** Retourne la ligne dont la colonne $col vaut $valeur, ou null. */
function trouver(array $lignes, string $col, string $valeur): ?array
{
    foreach ($lignes as $ligne) {
        if ((string) ($ligne[$col] ?? '') === $valeur) {
            return $ligne;
        }
    }
    return null;
}

/* ============================================================
 * 1. Jeu de données de test
 * ========================================================== */

echo "\n-- 1. Jeu de données --\n";

ok((int) db()->query('SELECT COUNT(*) FROM moto')->fetchColumn() === 5, '5 motos insérées');
ok((int) db()->query('SELECT COUNT(*) FROM livreur')->fetchColumn() === 5, '5 livreurs insérés');
ok((int) db()->query('SELECT COUNT(*) FROM depot')->fetchColumn() >= 2, 'au moins 2 dépôts');
ok((int) db()->query('SELECT COUNT(*) FROM zone')->fetchColumn() >= 4, 'au moins 4 zones');
ok((int) db()->query('SELECT COUNT(*) FROM tournee')->fetchColumn() === 38, '38 tournées sur 2 mois');
ok((int) db()->query('SELECT COUNT(DISTINCT DATE(debut)) FROM tournee')->fetchColumn() === 16, '16 jours de tournées');
ok((int) db()->query('SELECT COUNT(*) FROM panne')->fetchColumn() === 3, '3 pannes insérées');

/* ============================================================
 * 2. Partie 4 — bénéfices et rentabilité
 * ========================================================== */

echo "\n-- 2. Bénéfices et rentabilité --\n";

$journal = listeJournal();
ok(count($journal) === 38, 'requête 1 : 38 lignes (jour × moto × livreur)');
$journal02 = null;
foreach ($journal as $l) {
    if ($l['jour'] === '2026-11-02' && $l['moto'] === 'MOTO-001') {
        $journal02 = $l;
    }
}
ok($journal02 !== null
    && (float) $journal02['km_effectues'] === 14.0
    && (int) $journal02['montant_recette'] === 40000
    && (int) $journal02['montant_carburant'] === 12000,
    'requête 1 : 02/11 MOTO-001 → 14 km, 40 000 Ar, 12 000 Ar');

$parMoto = beneficeParMoto();
$moto2 = trouver($parMoto, 'immatriculation', 'MOTO-002');
ok($moto2 !== null && (int) $moto2['total_benefice'] === 290500
    && (int) $moto2['nb_tournees'] === 10,
    'requête 2 : MOTO-002 → 290 500 Ar de bénéfice sur 10 tournées');

$parJour = beneficeParJour();
$jour02 = trouver($parJour, 'jour', '2026-11-02');
ok($jour02 !== null && (int) $jour02['total_benefice'] === 93000,
    'requête 3 : 02/11/2026 → 93 000 Ar de bénéfice');
ok(count($parJour) === 16, 'requête 3 : 16 jours de bénéfice');
ok(array_sum(array_column($parMoto, 'total_benefice'))
    === array_sum(array_column($parJour, 'total_benefice')),
    'requêtes 2 et 3 : les totaux par moto et par jour sont cohérents');

$rentables = tourneesRentables();
ok(count($rentables) === 16, 'requête 4 : une tournée gagnante par jour');
$rent02 = trouver($rentables, 'jour', '2026-11-02');
ok($rent02 !== null && $rent02['moto'] === 'MOTO-003' && (int) $rent02['benefice'] === 40000,
    'requête 4 : 02/11/2026 → MOTO-003 (13:00), 40 000 Ar');

/* ============================================================
 * 3. Partie 5 — pannes et disponibilité
 * ========================================================== */

echo "\n-- 3. Pannes et disponibilité --\n";

$dispo = motosDisponibles('2026-11-25');
ok(count($dispo) === 4 && trouver($dispo, 'immatriculation', 'MOTO-003') === null,
    'motos disponibles le 25/11/2026 : 4 motos, MOTO-003 absente (en panne)');

$dispo = motosDisponibles('2026-11-07');
ok(count($dispo) === 4 && trouver($dispo, 'immatriculation', 'MOTO-001') === null,
    'motos disponibles le 07/11/2026 : MOTO-001 absente (panne 06→08/11)');

$dispo = motosDisponibles('2026-12-12');
ok(count($dispo) === 4 && trouver($dispo, 'immatriculation', 'MOTO-004') === null,
    'motos disponibles le 12/12/2026 : MOTO-004 absente (panne en cours)');

$dispo = motosDisponibles('2026-12-15');
ok(count($dispo) === 4 && trouver($dispo, 'immatriculation', 'MOTO-004') === null,
    'motos disponibles le 15/12/2026 : MOTO-004 absente (panne en cours)');

$taux = tauxPannes();
$cas = [
    ['MOTO-003', '2026-11-01', 11, 44.0, 'panne 20/11→05/12 : 11 jours en novembre'],
    ['MOTO-003', '2026-12-01', 5, 20.0, 'panne 20/11→05/12 : 5 jours en décembre'],
    ['MOTO-001', '2026-11-01', 3, 12.0, 'panne 06→08/11 : 3 jours'],
    ['MOTO-004', '2026-12-01', 22, 88.0, 'panne à partir du 10/12 : 22 jours'],
    ['MOTO-002', '2026-11-01', 0, 0.0, 'aucune panne en novembre'],
];
foreach ($cas as $c) {
    $l = null;
    foreach ($taux as $t) {
        if ($t['moto'] === $c[0] && $t['mois'] === $c[1]) {
            $l = $t;
        }
    }
    ok($l !== null && (int) $l['jours_panne'] === $c[2]
        && (float) $l['taux_pourcentage'] === $c[3],
        'taux de pannes : ' . $c[4] . ' → ' . $c[2] . ' jours, ' . $c[3] . ' %');
}

/* ============================================================
 * 4. Partie 6 — salaires (calculs sans modification)
 * ========================================================== */

echo "\n-- 4. Salaires journaliers --\n";

$salaires = salairesDuJour('2026-11-02');
ok(count($salaires) === 3, '02/11/2026 : 3 salaires à calculer');
$andry = trouver($salaires, 'livreur', 'Andry Fetra');
ok($andry !== null && (int) $andry['versement'] === 55000
    && (int) $andry['versement_minimum'] === 55000
    && (float) $andry['taux_applique'] === 25.0
    && (int) $andry['salaire'] === 13750,
    '02/11 : versement 55 000 ≥ minimum 55 000 → 25 % → 13 750 Ar');
$rakoto = trouver($salaires, 'livreur', 'Rakoto Hery');
ok($rakoto !== null && (int) $rakoto['versement'] === 40000
    && (int) $rakoto['versement_minimum'] === 60000
    && (float) $rakoto['taux_applique'] === 8.0
    && (int) $rakoto['salaire'] === 3200,
    '02/11 : versement 40 000 < minimum 60 000 → 8 % → 3 200 Ar');

$salaires = salairesDuJour('2026-11-16');
$tiana = trouver($salaires, 'livreur', 'Tiana Sarobidy');
ok($tiana !== null && (int) $tiana['versement'] === 50000
    && (float) $tiana['taux_applique'] === 25.0 && (int) $tiana['salaire'] === 12500,
    '16/11 : Tiana Sarobidy, 50 000 ≥ 50 000 → 25 % → 12 500 Ar');

/* ============================================================
 * 5. Contrôles de saisie
 * ========================================================== */

echo "\n-- 5. Contrôles de saisie --\n";

ok(controlerTournee(1, 1, '2026-12-20 10:00', '2026-12-20 08:00') !== [],
    'tournée refusée si la fin est antérieure au début');
ok(controlerTournee(3, 5, '2026-11-25 08:00', '2026-11-25 10:00') !== [],
    'tournée refusée si la moto est en panne');
ok(controlerTournee(2, 1, '2026-11-02 14:00', '2026-11-02 16:00') !== [],
    'tournée refusée si le livreur change de moto dans la journée');
ok(controlerTournee(1, 1, '2026-12-20 08:00', '2026-12-20 10:00') === [],
    'tournée acceptée sinon');
ok(controlerPanne(1, '2026-11-07', '2026-11-09') !== [],
    'panne refusée si elle chevauche une panne existante');
ok(controlerPanne(2, '2026-11-07', '2026-11-09') === [],
    'panne acceptée sinon');
ok(controlerPanne(2, '2026-12-10', '2026-12-01') !== [],
    'panne refusée si la fin est antérieure au début');

/* ============================================================
 * 6. Historisation : modifier les pourcentages ne change pas
 *    les salaires déjà calculés
 * ========================================================== */

echo "\n-- 6. Historisation des pourcentages --\n";

$avant = salairesDuJour('2026-12-08');
$avantRakoto = trouver($avant, 'livreur', 'Rakoto Hery');
$avantValeur = $avantRakoto !== null ? (int) $avantRakoto['salaire'] : -1;

$pdo = db();
$pdo->beginTransaction();
try {
    // Nouveaux pourcentages à partir du 01/01/2027 : 30 % et 10 %.
    insererTaux('2027-01-01', 30, 10);
    // Nouveau versement minimum pour la moto 1 à la même date.
    insererMinimum(1, '2027-01-01', 70000);

    $apres = salairesDuJour('2026-12-08');
    $apresRakoto = trouver($apres, 'livreur', 'Rakoto Hery');
    ok($apresRakoto !== null && (int) $apresRakoto['salaire'] === $avantValeur
        && (float) $apresRakoto['taux_applique'] === 8.0,
        'après modification : le salaire du 08/12/2026 reste à '
        . number_format($avantValeur, 0, ',', ' ') . ' Ar avec 8 %');

    // Une tournée du 05/01/2027 doit utiliser les nouveaux pourcentages :
    // 60 000 < 70 000 → 10 % → 6 000 Ar.
    $stmt = $pdo->prepare('INSERT INTO tournee (moto_id, livreur_id, trajet_id, debut, fin, recette, carburant)
                           VALUES (1, 1, 1, ?, ?, 60000, 10000)');
    $stmt->execute(['2027-01-05 08:00', '2027-01-05 10:00']);

    $futur = salairesDuJour('2027-01-05');
    $futurRakoto = trouver($futur, 'livreur', 'Rakoto Hery');
    ok($futurRakoto !== null
        && (float) $futurRakoto['taux_applique'] === 10.0
        && (int) $futurRakoto['salaire'] === 6000,
        'nouvelle tournée du 05/01/2027 : 60 000 < 70 000 → 10 % → 6 000 Ar');
} finally {
    $pdo->rollBack();
}

$compteur = 'SELECT COUNT(*) FROM parametre_salaire';
ok((int) $pdo->query($compteur)->fetchColumn() === 1,
    'le rollback a bien annulé les modifications de test (1 seul jeu de pourcentages)');

/* ============================================================
 * 7. Pages HTTP (si TEST_URL est défini)
 * ========================================================== */

$urlTest = getenv('TEST_URL');
if ($urlTest === false || $urlTest === '') {
    echo "\n-- 7. Pages HTTP : ignoré (TEST_URL non défini) --\n";
} else {
    echo "\n-- 7. Pages HTTP (" . $urlTest . ") --\n";

    $pages = [
        '/', '/tournee/nouvelle', '/journal', '/benefice/moto', '/benefice/jour',
        '/rentables', '/pannes', '/pannes/disponibles?date=2026-11-25',
        '/pannes/taux', '/salaires?date=2026-12-08', '/parametres',
    ];

    foreach ($pages as $page) {
        $corps = @file_get_contents(rtrim($urlTest, '/') . $page);
        $code = 0;
        foreach ($http_response_header ?? [] as $entete) {
            if (preg_match('#HTTP/\S+\s+(\d+)#', $entete, $m)) {
                $code = (int) $m[1];
            }
        }
        ok($corps !== false && $code === 200
            && strpos($corps, 'Fatal error') === false
            && strpos($corps, 'Warning:') === false,
            'GET ' . $page . ' → 200 sans erreur PHP');
    }

    // Rejet d'une tournée invalide : le formulaire est réaffiché avec l'erreur.
    $contexte = stream_context_create(['http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => http_build_query([
            'moto_id' => 1, 'livreur_id' => 1, 'trajet_id' => 1,
            'debut' => '2026-12-20 10:00', 'fin' => '2026-12-20 08:00',
            'recette' => 40000, 'carburant' => 12000,
        ]),
    ]]);
    $corps = @file_get_contents(rtrim($urlTest, '/') . '/tournee', false, $contexte);
    ok($corps !== false && strpos($corps, 'La fin doit être postérieure au début.') !== false,
        'POST /tournee avec une fin antérieure → message d\'erreur affiché');
}

/* ============================================================
 * Bilan
 * ========================================================== */

echo "\n" . str_repeat('-', 60) . "\n";
echo $tests . ' vérification(s), ' . $echecs . ' échec(s).';
echo $echecs === 0 ? "  Tout est OK.\n" : "\n";

exit($echecs === 0 ? 0 : 1);
