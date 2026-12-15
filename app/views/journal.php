<?php if ($lignes === []): ?>
    <p>Aucune tournée enregistrée pour l'instant.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Jour</th>
            <th>Moto</th>
            <th>Livreur</th>
            <th>Kilomètres effectués</th>
            <th>Montant recette</th>
            <th>Montant carburant</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lignes as $ligne): ?>
        <tr>
            <td><?= h(date('d/m/Y', strtotime($ligne['jour']))) ?></td>
            <td><?= h($ligne['moto']) ?></td>
            <td><?= h($ligne['livreur']) ?></td>
            <td class="nombre"><?= h(number_format((float) $ligne['km_effectues'], 1, ',', ' ')) ?> km</td>
            <td class="nombre"><?= h(ar($ligne['montant_recette'])) ?></td>
            <td class="nombre"><?= h(ar($ligne['montant_carburant'])) ?></td>
        </tr>
        <?php endforeach ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="3">Total général</th>
            <th class="nombre">
                <?= h(number_format((float) array_sum(array_column($lignes, 'km_effectues')), 1, ',', ' ')) ?> km
            </th>
            <th class="nombre"><?= h(ar(array_sum(array_column($lignes, 'montant_recette')))) ?></th>
            <th class="nombre"><?= h(ar(array_sum(array_column($lignes, 'montant_carburant')))) ?></th>
        </tr>
    </tfoot>
</table>
<?php endif ?>
