<?php
require __DIR__ . '/../lib/flight/autoload.php';
require __DIR__ . '/../app/models.php';
require __DIR__ . '/../app/controllers.php';

date_default_timezone_set('Indian/Antananarivo');

Flight::set('flight.views.path', __DIR__ . '/../app/views');


function h($texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES);
}

function ar($montant): string
{
    return number_format((float) $montant, 0, ',', ' ') . ' Ar';
}

function url(string $chemin): string
{
    return rtrim(Flight::request()->base, '/') . $chemin;
}


// ---------- Routes (une par page) ----------

// Étapes 0 et 3
Flight::route('GET /', 'pageAccueil');
Flight::route('GET /tournee/nouvelle', 'pageNouvelleTournee');
Flight::route('POST /tournee', 'traiterTournee');

// Partie 4 — bénéfices et rentabilité
Flight::route('GET /journal', 'pageJournal');
Flight::route('GET /benefice/moto', 'pageBeneficeMoto');
Flight::route('GET /benefice/jour', 'pageBeneficeJour');
Flight::route('GET /rentables', 'pageRentables');

// Partie 5 — pannes et disponibilité
Flight::route('GET /pannes', 'pagePannes');
Flight::route('POST /panne', 'traiterPanne');
Flight::route('GET /pannes/disponibles', 'pageDisponibilite');
Flight::route('GET /pannes/taux', 'pageTauxPannes');

// Partie 6 — salaires
Flight::route('GET /salaires', 'pageSalaires');
Flight::route('GET /parametres', 'pageParametres');
Flight::route('POST /parametres/taux', 'traiterTaux');
Flight::route('POST /parametres/minimum', 'traiterMinimum');

Flight::start();
