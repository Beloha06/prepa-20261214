<?php if (!empty($erreurs)): ?>
<ul class="erreurs">
    <?php foreach ($erreurs as $erreur): ?>
        <li><?= h($erreur) ?></li>
    <?php endforeach ?>
</ul>
<?php endif ?>

<form method="post" action="<?= url('/tournee') ?>">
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
        <label for="livreur_id">Livreur</label>
        <select id="livreur_id" name="livreur_id" required>
            <option value="">— choisir —</option>
            <?php foreach ($livreurs as $livreur): ?>
                <option value="<?= (int) $livreur['id'] ?>"
                    <?= (string) ($valeurs['livreur_id'] ?? '') === (string) $livreur['id'] ? 'selected' : '' ?>>
                    <?= h($livreur['nom']) ?>
                </option>
            <?php endforeach ?>
        </select>
    </p>

    <p>
        <label for="trajet_id">Trajet (dépôt → zone, distance connue à l'avance)</label>
        <select id="trajet_id" name="trajet_id" required>
            <option value="">— choisir —</option>
            <?php foreach ($trajets as $trajet): ?>
                <option value="<?= (int) $trajet['id'] ?>"
                    <?= (string) ($valeurs['trajet_id'] ?? '') === (string) $trajet['id'] ? 'selected' : '' ?>>
                    <?= h($trajet['depot'] . ' → ' . $trajet['zone'] . ' (' . number_format((float) $trajet['distance_km'], 1, ',', ' ') . ' km)') ?>
                </option>
            <?php endforeach ?>
        </select>
    </p>

    <p>
        <label for="debut">Date et heure de début</label>
        <input type="datetime-local" id="debut" name="debut" required
               value="<?= h(str_replace(' ', 'T', (string) ($valeurs['debut'] ?? ''))) ?>">
    </p>

    <p>
        <label for="fin">Date et heure de fin</label>
        <input type="datetime-local" id="fin" name="fin" required
               value="<?= h(str_replace(' ', 'T', (string) ($valeurs['fin'] ?? ''))) ?>">
    </p>

    <p>
        <label for="recette">Montant de la recette (Ar)</label>
        <input type="number" id="recette" name="recette" min="0" step="1" required
               value="<?= h($valeurs['recette'] ?? '') ?>">
    </p>

    <p>
        <label for="carburant">Montant du carburant (Ar)</label>
        <input type="number" id="carburant" name="carburant" min="0" step="1" required
               value="<?= h($valeurs['carburant'] ?? '') ?>">
    </p>

    <p><button type="submit">Enregistrer la tournée</button></p>
</form>
