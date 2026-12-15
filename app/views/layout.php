<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($titre) ?> - Livraison moto</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; color: #1c1c1c; }
        nav { background: #1f3a5f; padding: .6rem 1rem; display: flex; flex-wrap: wrap; gap: .8rem; }
        nav a { color: #fff; text-decoration: none; font-size: .92rem; }
        nav a:hover { text-decoration: underline; }
        main { padding: 1rem 1.2rem 3rem; max-width: 70rem; margin: 0 auto; }
        h1 { font-size: 1.4rem; }
        h2 { font-size: 1.1rem; margin-top: 1.8rem; }
        table { border-collapse: collapse; width: 100%; margin: .6rem 0 1.4rem; font-size: .93rem; }
        th, td { border: 1px solid #c9d3e0; padding: .35rem .5rem; text-align: left; }
        thead th { background: #eef2f7; }
        tfoot th, tfoot td { background: #f7f9fc; }
        .nombre { text-align: right; white-space: nowrap; }
        .erreurs { color: #a40000; background: #fdecec; border: 1px solid #f2b8b8; padding: .5rem 1rem .5rem 2rem; }
        .erreur { color: #a40000; background: #fdecec; border: 1px solid #f2b8b8; padding: .5rem .8rem; }
        .message { color: #0b6623; background: #e9f7ee; border: 1px solid #b7e3c4; padding: .5rem .8rem; }
        .note { background: #f7f9fc; border-left: 4px solid #1f3a5f; padding: .5rem .8rem; font-size: .93rem; }
        form { background: #f7f9fc; border: 1px solid #dde5ee; padding: .6rem 1rem 1rem; max-width: 32rem; }
        form p { display: flex; flex-direction: column; gap: .25rem; margin: .6rem 0; }
        input, select { padding: .3rem .4rem; font-size: 1rem; }
        button { padding: .4rem .9rem; font-size: 1rem; cursor: pointer; align-self: flex-start; }
        a.retour { font-size: .9rem; }
    </style>
</head>
<body>
<nav>
    <a href="<?= url('/') ?>">Accueil</a>
    <a href="<?= url('/tournee/nouvelle') ?>">Saisie d'une tournée</a>
    <a href="<?= url('/journal') ?>">Journal des tournées</a>
    <a href="<?= url('/benefice/moto') ?>">Bénéfice par moto</a>
    <a href="<?= url('/benefice/jour') ?>">Bénéfice par jour</a>
    <a href="<?= url('/rentables') ?>">Tournées rentables</a>
    <a href="<?= url('/pannes') ?>">Pannes</a>
    <a href="<?= url('/pannes/disponibles') ?>">Motos disponibles</a>
    <a href="<?= url('/pannes/taux') ?>">Taux de pannes</a>
    <a href="<?= url('/salaires') ?>">Salaires</a>
    <a href="<?= url('/parametres') ?>">Paramètres</a>
</nav>
<main>
    <h1><?= h($titre) ?></h1>
    <?php if (!empty($erreur)): ?><p class="erreur"><?= h($erreur) ?></p><?php endif ?>
    <?php if (!empty($message)): ?><p class="message"><?= h($message) ?></p><?php endif ?>
    <?= $contenu ?>
</main>
</body>
</html>
