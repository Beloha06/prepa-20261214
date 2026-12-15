<?php

function afficher(string $vue, string $titre, array $donnees = []): void
{
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', [
        'titre'   => $titre,
        'erreur'  => Flight::request()->query['erreur'] ?? '',
        'message' => Flight::request()->query['message'] ?? '',
    ]);
}

function rediriger(string $chemin, string $message): void
{
    Flight::redirect($chemin . '?message=' . rawurlencode($message));
}

/* ============================================================
 *  Accueil et tournées  (étapes 0 et 3)
 * ========================================================== */

function pageAccueil(): void
{
    afficher('accueil', 'Accueil');
}

function pageNouvelleTournee(): void
{
    afficher('tournee_form', 'Saisie d\'une tournée', [
        'motos'    => listeMotos(),
        'livreurs' => listeLivreurs(),
        'trajets'  => listeTrajets(),
        'valeurs'  => [],
        'erreurs'  => [],
    ]);
}

function traiterTournee(): void
{
    $requete = Flight::request();

    $d = [
        'moto_id'    => (string) ($requete->data['moto_id'] ?? ''),
        'livreur_id' => (string) ($requete->data['livreur_id'] ?? ''),
        'trajet_id'  => (string) ($requete->data['trajet_id'] ?? ''),
        'debut'      => str_replace('T', ' ', (string) ($requete->data['debut'] ?? '')),
        'fin'        => str_replace('T', ' ', (string) ($requete->data['fin'] ?? '')),
        'recette'    => trim((string) ($requete->data['recette'] ?? '')),
        'carburant'  => trim((string) ($requete->data['carburant'] ?? '')),
    ];

    $erreurs = controlerTournee((int) $d['moto_id'], (int) $d['livreur_id'], $d['debut'], $d['fin']);

    if ($d['trajet_id'] === '' || !ctype_digit($d['trajet_id'])) {
        $erreurs[] = 'Choisissez un trajet (dépôt de départ → zone de livraison).';
    }
    if ($d['recette'] === '' || !ctype_digit($d['recette'])) {
        $erreurs[] = 'La recette est obligatoire (montant entier en Ariary).';
    }
    if ($d['carburant'] === '' || !ctype_digit($d['carburant'])) {
        $erreurs[] = 'Le carburant est obligatoire (montant entier en Ariary).';
    }

    if ($erreurs !== []) {
        afficher('tournee_form', 'Saisie d\'une tournée', [
            'motos'    => listeMotos(),
            'livreurs' => listeLivreurs(),
            'trajets'  => listeTrajets(),
            'valeurs'  => $d,
            'erreurs'  => $erreurs,
        ]);
        return;
    }

    insererTournee($d);
    rediriger('/tournee/nouvelle', 'Tournée enregistrée.');
}

/* ============================================================
 *  Partie 4 — Bénéfices et rentabilité
 * ========================================================== */

function pageJournal(): void
{
    afficher('journal', 'Liste par jour des motos et des livreurs', [
        'lignes' => listeJournal(),
    ]);
}

function pageBeneficeMoto(): void
{
    afficher('benefice_moto', 'Total du bénéfice par moto', [
        'lignes' => beneficeParMoto(),
    ]);
}

function pageBeneficeJour(): void
{
    afficher('benefice_jour', 'Total du bénéfice par jour', [
        'lignes' => beneficeParJour(),
    ]);
}

function pageRentables(): void
{
    afficher('rentables', 'Tournées les plus rentables par jour', [
        'lignes' => tourneesRentables(),
    ]);
}

/* ============================================================
 *  Partie 5 — Pannes et disponibilité
 * ========================================================== */

function pagePannes(): void
{
    afficher('pannes', 'Pannes : saisie et historique', [
        'motos'  => listeMotos(),
        'pannes' => listePannes(),
        'valeurs' => [],
        'erreurs' => [],
    ]);
}

function traiterPanne(): void
{
    $requete = Flight::request();
    $d = [
        'moto_id' => (string) ($requete->data['moto_id'] ?? ''),
        'debut'   => trim((string) ($requete->data['debut'] ?? '')),
        'fin'     => trim((string) ($requete->data['fin'] ?? '')),
        'motif'   => trim((string) ($requete->data['motif'] ?? '')),
    ];

    $erreurs = controlerPanne((int) $d['moto_id'], $d['debut'], $d['fin']);

    if ($erreurs !== []) {
        afficher('pannes', 'Pannes : saisie et historique', [
            'motos'   => listeMotos(),
            'pannes'  => listePannes(),
            'valeurs' => $d,
            'erreurs' => $erreurs,
        ]);
        return;
    }

    insererPanne((int) $d['moto_id'], $d['debut'], $d['fin'], $d['motif']);
    rediriger('/pannes', 'Période de panne enregistrée.');
}

function pageDisponibilite(): void
{
    $requete = Flight::request();
    $date = (string) ($requete->query['date'] ?? '');
    if ($date === '') {
        $date = date('Y-m-d');
    }

    $donnees = [
        'date'        => $date,
        'date_valide' => validerDate($date),
        'disponibles' => [],
        'en_panne'    => [],
    ];

    if ($donnees['date_valide']) {
        $donnees['disponibles'] = motosDisponibles($date);
        $donnees['en_panne']    = motosEnPanne($date);
    }

    afficher('disponibilite', 'Motos disponibles à une date donnée', $donnees);
}

function pageTauxPannes(): void
{
    afficher('taux_pannes', 'Taux de pannes par mois et par moto', [
        'lignes' => tauxPannes(),
    ]);
}

/* ============================================================
 *  Partie 6 — Salaire des livreurs
 * ========================================================== */

function pageSalaires(): void
{
    $requete = Flight::request();
    $date = (string) ($requete->query['date'] ?? '');
    if ($date === '') {
        $jours = joursDeTournee();
        $date = $jours !== [] ? (string) $jours[0]['jour'] : date('Y-m-d');
    }

    $donnees = [
        'date'        => $date,
        'date_valide' => validerDate($date),
        'salaires'    => [],
        'taux'        => [],
    ];

    if ($donnees['date_valide']) {
        $donnees['salaires'] = salairesDuJour($date);
        $taux = listeTaux();
        foreach ($taux as $ligne) {
            if ((string) $ligne['date_effet'] <= $date) {
                $donnees['taux'] = $ligne;
                break;
            }
        }
    }

    afficher('salaires', 'Salaire journalier des livreurs', $donnees);
}

/** Vue des paramètres (partagée par l'affichage et les rejets de formulaire). */
function vueParametres(array $valeurs, array $erreurs): void
{
    afficher('parametres', 'Paramètres : pourcentages et versements minimums', [
        'motos'    => listeMotos(),
        'taux'     => listeTaux(),
        'minimums' => listeMinimums(),
        'valeurs'  => $valeurs,
        'erreurs'  => $erreurs,
    ]);
}

function pageParametres(): void
{
    $requete = Flight::request();
    vueParametres([
        'moto_id'          => (string) ($requete->query['moto_id'] ?? ''),
        'date_effet'       => date('Y-m-d'),
        'montant'          => (string) ($requete->query['montant'] ?? ''),
        'taux_atteint'     => (string) ($requete->query['taux_atteint'] ?? '25'),
        'taux_non_atteint' => (string) ($requete->query['taux_non_atteint'] ?? '8'),
    ], []);
}

function traiterTaux(): void
{
    $requete = Flight::request();
    $d = [
        'moto_id'          => (string) ($requete->data['moto_id'] ?? ''),
        'montant'          => (string) ($requete->data['montant'] ?? ''),
        'date_effet'       => trim((string) ($requete->data['date_effet'] ?? '')),
        'taux_atteint'     => trim((string) ($requete->data['taux_atteint'] ?? '')),
        'taux_non_atteint' => trim((string) ($requete->data['taux_non_atteint'] ?? '')),
    ];

    $erreurs = controlerTaux($d['date_effet'], $d['taux_atteint'], $d['taux_non_atteint']);

    if ($erreurs !== []) {
        vueParametres($d, $erreurs);
        return;
    }

    insererTaux($d['date_effet'], $d['taux_atteint'], $d['taux_non_atteint']);
    rediriger('/parametres', 'Pourcentages enregistrés à partir du ' . date('d/m/Y', strtotime($d['date_effet']))
        . '. Les salaires des jours antérieurs sont inchangés.');
}

function traiterMinimum(): void
{
    $requete = Flight::request();
    $d = [
        'moto_id'          => (string) ($requete->data['moto_id'] ?? ''),
        'montant'          => trim((string) ($requete->data['montant'] ?? '')),
        'date_effet'       => trim((string) ($requete->data['date_effet'] ?? '')),
        'taux_atteint'     => (string) ($requete->data['taux_atteint'] ?? '25'),
        'taux_non_atteint' => (string) ($requete->data['taux_non_atteint'] ?? '8'),
    ];

    $erreurs = controlerMinimum((int) $d['moto_id'], $d['date_effet'], $d['montant']);

    if ($erreurs !== []) {
        vueParametres($d, $erreurs);
        return;
    }

    insererMinimum((int) $d['moto_id'], $d['date_effet'], $d['montant']);
    rediriger('/parametres', 'Versement minimum enregistré à partir du '
        . date('d/m/Y', strtotime($d['date_effet'])) . '.');
}
