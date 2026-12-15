<?php if (!empty($erreurs)): ?>
<ul class="erreurs">
    <?php foreach ($erreurs as $erreur): ?>
        <li><?= h($erreur) ?></li>
    <?php endforeach ?>
</ul>
<?php endif ?>

<p class="note">
    Taux et versements minimums sont <strong>historisés par date d'effet</strong> :
    on ajoute une nouvelle valeur datée, on n'écrase jamais l'ancienne. Les salaires
    des jours antérieurs sont donc calculés avec les pourcentages qui étaient en
    vigueur à l'époque et restent inchangés après une modification.
</p>

<h2>Modifier les pourcentages du salaire</h2>

<form method="post" action="<?= url('/parametres/taux') ?>">
    <p>
        <label for="taux_atteint">Pourcentage si versement ≥ minimum (ex : 25)</label>
        <input type="number" id="taux_atteint" name="taux_atteint" min="0" max="100" step="0.01" required
               value="<?= h($valeurs['taux_atteint'] ?? '25') ?>">
    </p>
    <p>
        <label for="taux_non_atteint">Pourcentage si versement &lt; minimum (ex : 8)</label>
        <input type="number" id="taux_non_atteint" name="taux_non_atteint" min="0" max="100" step="0.01" required
               value="<?= h($valeurs['taux_non_atteint'] ?? '8') ?>">
    </p>
    <p>
        <label for="date_effet">Applicable à partir du</label>
        <input type="date" id="date_effet" name="date_effet" required
               value="<?= h($valeurs['date_effet'] ?? '') ?>">
    </p>
    <p><button type="submit">Enregistrer les pourcentages</button></p>
</form>

<h2>Historique des pourcentages</h2>

<table>
    <thead>
        <tr>
            <th>Applicable à partir du</th>
            <th>Si versement ≥ minimum</th>
            <th>Si versement &lt; minimum</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($taux as $ligne): ?>
        <tr>
            <td><?= h(date('d/m/Y', strtotime($ligne['date_effet']))) ?></td>
            <td class="nombre"><?= h(rtrim(rtrim(number_format((float) $ligne['taux_atteint'], 2, ',', ' '), '0'), ',')) ?> %</td>
            <td class="nombre"><?= h(rtrim(rtrim(number_format((float) $ligne['taux_non_atteint'], 2, ',', ' '), '0'), ',')) ?> %</td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>

<h2>Saisir le versement minimum d'une moto</h2>

<form method="post" action="<?= url('/parametres/minimum') ?>">
    <p>
        <label for="moto_id">Moto</label>
        <select id="moto_id" name="moto_id" required>
            <option value="">— choisir —</option>
            <?php foreach ($motos as $moto): ?>
                <option value="<?= (int) $moto['id'] ?>"
                    <?= (string) ($valeurs['moto_id'] ?? '') === (string) $moto['id'] ? 'selected' : '' ?>>
                    <?= h($moto['immatriculation'] . ' — ' . $moto['modele']) ?>
                </option>
            <?php endforeach ?>
        </select>
    </p>
    <p>
        <label for="montant">Versement minimum (Ar)</label>
        <input type="number" id="montant" name="montant" min="0" step="1" required
               value="<?= h($valeurs['montant'] ?? '') ?>">
    </p>
    <p>
        <label for="date_effet_minimum">Applicable à partir du</label>
        <input type="date" id="date_effet_minimum" name="date_effet" required
               value="<?= h($valeurs['date_effet'] ?? '') ?>">
    </p>
    <p><button type="submit">Enregistrer le versement minimum</button></p>
</form>

<h2>Historique des versements minimums</h2>

<table>
    <thead>
        <tr>
            <th>Moto</th>
            <th>Applicable à partir du</th>
            <th>Montant minimum</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($minimums as $ligne): ?>
        <tr>
            <td><?= h($ligne['immatriculation']) ?></td>
            <td><?= h(date('d/m/Y', strtotime($ligne['date_effet']))) ?></td>
            <td class="nombre"><?= h(ar($ligne['montant'])) ?></td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>
