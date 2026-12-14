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
    Flight::redirect('/tournee/nouvelle?message=' . rawurlencode('Tournée enregistrée.'));
}
