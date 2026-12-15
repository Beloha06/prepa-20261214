<form method="get" action="<?= url('/salaires') ?>">
    <p>
        <label for="date">Jour</label>
        <input type="date" id="date" name="date" required value="<?= h($date) ?>">
        <button type="submit">Afficher</button>
    </p>
</form>

<?php if (!$date_valide): ?>
    <p class="erreur">Date invalide : utilisez le format AAAA-MM-JJ.</p>
<?php else: ?>
    <p class="note">
        Règle : le versement d'un livreur est le total des recettes de sa moto
        pour la journée. Salaire = 25 % du versement s'il est supérieur ou égal
        au versement minimum de la moto, 8 % sinon.
        <?php if ($taux !== []): ?>
            Pourcentages en vigueur le <?= h(date('d/m/Y', strtotime($date))) ?>
            : <?= h(rtrim(rtrim(number_format((float) $taux['taux_atteint'], 2, ',', ' '), '0'), ',')) ?> %
            et <?= h(rtrim(rtrim(number_format((float) $taux['taux_non_atteint'], 2, ',', ' '), '0'), ',')) ?> %.
        <?php endif ?>
    </p>

    <?php if ($salaires === []): ?>
        <p>Aucune tournée ce jour-là : pas de salaire à calculer.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Livreur</th>
                <th>Moto</th>
                <th>Versement du jour</th>
                <th>Versement minimum</th>
                <th>Taux appliqué</th>
                <th>Salaire</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($salaires as $ligne): ?>
            <tr>
                <td><?= h($ligne['livreur']) ?></td>
                <td><?= h($ligne['moto']) ?></td>
                <td class="nombre"><?= h(ar($ligne['versement'])) ?></td>
                <td class="nombre"><?= h(ar($ligne['versement_minimum'])) ?></td>
                <td class="nombre"><?= h(rtrim(rtrim(number_format((float) $ligne['taux_applique'], 2, ',', ' '), '0'), ',')) ?> %</td>
                <td class="nombre"><strong><?= h(ar($ligne['salaire'])) ?></strong></td>
            </tr>
            <?php endforeach ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5">Total des salaires du jour</th>
                <th class="nombre"><?= h(ar(array_sum(array_column($salaires, 'salaire')))) ?></th>
            </tr>
        </tfoot>
    </table>
    <?php endif ?>
<?php endif ?>
