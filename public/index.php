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


Flight::route('GET /', 'pageAccueil');
Flight::route('GET /tournee/nouvelle', 'pageNouvelleTournee');
Flight::route('POST /tournee', 'traiterTournee');

Flight::start();
