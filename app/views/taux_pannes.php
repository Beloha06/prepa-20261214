<p>
    Taux de pannes = jours de panne dans le mois ÷ 25 jours de travail × 100.
    Les mois affichés sont ceux où la coopérative a des tournées.
</p>

<?php if ($lignes === []): ?>
    <p>Aucune donnée à afficher.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Mois</th>
            <th>Moto</th>
            <th>Jours de panne</th>
            <th>Taux de pannes</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lignes as $ligne): ?>
        <tr>
            <td><?= h(date('m/Y', strtotime($ligne['mois']))) ?></td>
            <td><?= h($ligne['moto']) ?></td>
            <td class="nombre"><?= (int) $ligne['jours_panne'] ?> / 25</td>
            <td class="nombre">
                <?= h(number_format((float) $ligne['taux_pourcentage'], 1, ',', ' ')) ?> %
            </td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>

<p class="note">
    Exemple vérifié à la main : la moto 3, en panne du 20/11 au 05/12,
    compte 11 jours en novembre (11 ÷ 25 = 44 %) et 5 jours en
    décembre (5 ÷ 25 = 20 %) : la panne est bien répartie sur les deux mois.
</p>
<?php endif ?>
