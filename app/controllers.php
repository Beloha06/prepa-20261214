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
