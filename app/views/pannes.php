<?php if (!empty($erreurs)): ?>
<ul class="erreurs">
    <?php foreach ($erreurs as $erreur): ?>
        <li><?= h($erreur) ?></li>
    <?php endforeach ?>
</ul>
<?php endif ?>

<h2>Saisir une période de panne</h2>

<form method="post" action="<?= url('/panne') ?>">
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
        <label for="debut">Date de début</label>
        <input type="date" id="debut" name="debut" required
               value="<?= h($valeurs['debut'] ?? '') ?>">
    </p>

    <p>
        <label for="fin">Date de fin (laisser vide si la panne est en cours)</label>
        <input type="date" id="fin" name="fin"
               value="<?= h($valeurs['fin'] ?? '') ?>">
    </p>

    <p>
        <label for="motif">Motif</label>
        <input type="text" id="motif" name="motif" maxlength="200"
               value="<?= h($valeurs['motif'] ?? '') ?>">
    </p>

    <p><button type="submit">Enregistrer la panne</button></p>
</form>

<h2>Pannes déjà enregistrées</h2>

<?php if ($pannes === []): ?>
    <p>Aucune panne enregistrée.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Moto</th>
            <th>Du</th>
            <th>Au</th>
            <th>Motif</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($pannes as $panne): ?>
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
