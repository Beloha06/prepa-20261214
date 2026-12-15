<form method="get" action="<?= url('/pannes/disponibles') ?>">
    <p>
        <label for="date">Date</label>
        <input type="date" id="date" name="date" required value="<?= h($date) ?>">
        <button type="submit">Rechercher</button>
    </p>
</form>

<?php if (!$date_valide): ?>
    <p class="erreur">Date invalide : utilisez le format AAAA-MM-JJ.</p>
<?php else: ?>
    <h2>Motos disponibles le <?= h(date('d/m/Y', strtotime($date))) ?></h2>

    <?php if ($disponibles === []): ?>
        <p>Aucune moto disponible ce jour-là.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Immatriculation</th>
                <th>Modèle</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($disponibles as $moto): ?>
            <tr>
                <td><?= h($moto['immatriculation']) ?></td>
                <td><?= h($moto['modele']) ?></td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
    <?php endif ?>

    <h2>Motos en panne ce jour-là</h2>

    <?php if ($en_panne === []): ?>
        <p>Aucune moto en panne ce jour-là.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Immatriculation</th>
                <th>Panne du</th>
                <th>Au</th>
                <th>Motif</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($en_panne as $panne): ?>
            <tr>
                <td><?= h($panne['immatriculation']) ?></td>
                <td><?= h(date('d/m/Y', strtotime($panne['date_debut']))) ?></td>
                <td><?= $panne['date_fin'] ? h(date('d/m/Y', strtotime($panne['date_fin']))) : 'en cours' ?></td>
                <td><?= h($panne['motif']) ?></td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
    <?php endif ?>
<?php endif ?>
