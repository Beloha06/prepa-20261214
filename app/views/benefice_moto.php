<p>Bénéfice = montant recette − montant carburant.</p>

<?php if ($lignes === []): ?>
    <p>Aucune tournée enregistrée pour l'instant.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Immatriculation</th>
            <th>Modèle</th>
            <th>Nombre de tournées</th>
            <th>Total bénéfice</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lignes as $ligne): ?>
        <tr>
            <td><?= h($ligne['immatriculation']) ?></td>
            <td><?= h($ligne['modele']) ?></td>
            <td class="nombre"><?= (int) $ligne['nb_tournees'] ?></td>
            <td class="nombre"><?= h(ar($ligne['total_benefice'])) ?></td>
        </tr>
        <?php endforeach ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="3">Total général</th>
            <th class="nombre"><?= h(ar(array_sum(array_column($lignes, 'total_benefice')))) ?></th>
        </tr>
    </tfoot>
</table>
<?php endif ?>
