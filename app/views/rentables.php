<p>Pour chaque jour : la tournée (ou les tournées) qui a donné le bénéfice le plus élevé.</p>

<?php if ($lignes === []): ?>
    <p>Aucune tournée enregistrée pour l'instant.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Jour</th>
            <th>Moto</th>
            <th>Livreur</th>
            <th>Heure de début</th>
            <th>Bénéfice</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lignes as $ligne): ?>
        <tr>
            <td><?= h(date('d/m/Y', strtotime($ligne['jour']))) ?></td>
            <td><?= h($ligne['moto']) ?></td>
            <td><?= h($ligne['livreur']) ?></td>
            <td class="nombre"><?= h(substr((string) $ligne['heure_debut'], 0, 5)) ?></td>
            <td class="nombre"><?= h(ar($ligne['benefice'])) ?></td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>
<?php endif ?>
