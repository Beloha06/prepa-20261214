<?php

require_once __DIR__ . '/../config/db.php';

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

/**
 * Contrôles de saisie d'une tournée :
 * - la fin est postérieure au début ;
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
