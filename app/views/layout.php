<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($titre) ?> - Livraison moto</title>
</head>
<body>
<nav>
    <a href="<?= url('/') ?>">Accueil</a>
    <a href="<?= url('/tournee/nouvelle') ?>">Saisie d'une tournée</a>
</nav>
<main>
    <h1><?= h($titre) ?></h1>
    <?php if (!empty($erreur)): ?><p class="erreur"><?= h($erreur) ?></p><?php endif ?>
    <?php if (!empty($message)): ?><p class="message"><?= h($message) ?></p><?php endif ?>
    <?= $contenu ?>
</main>
</body>
</html>
