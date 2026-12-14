<?php

function afficher(string $vue, string $titre, array $donnees = []): void
{
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre, 'erreur' => Flight::request()->query['erreur'] ?? '']);
}

function pageAccueil(): void
{
    afficher('accueil', 'Accueil');
}
