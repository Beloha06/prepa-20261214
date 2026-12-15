<p>Bienvenue dans l'application de la <strong>coopérative de livraison à moto d'Antananarivo</strong>.</p>

<p>Le menu en haut donne accès à toutes les pages :</p>

<table>
    <thead>
        <tr>
            <th>Partie du sujet</th>
            <th>Page</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Saisie des tournées (contrôles : fin &gt; début, pas de changement de moto, moto non en panne)</td>
            <td><a href="<?= url('/tournee/nouvelle') ?>">Saisie d'une tournée</a></td>
        </tr>
        <tr>
            <td>4.1 Liste par jour des motos, du livreur, des km, de la recette et du carburant</td>
            <td><a href="<?= url('/journal') ?>">Journal des tournées</a></td>
        </tr>
        <tr>
            <td>4.2 Total du bénéfice par moto</td>
            <td><a href="<?= url('/benefice/moto') ?>">Bénéfice par moto</a></td>
        </tr>
        <tr>
            <td>4.3 Total du bénéfice par jour</td>
            <td><a href="<?= url('/benefice/jour') ?>">Bénéfice par jour</a></td>
        </tr>
        <tr>
            <td>4.4 Tournées les plus rentables par jour</td>
            <td><a href="<?= url('/rentables') ?>">Tournées rentables</a></td>
        </tr>
        <tr>
            <td>5. Saisie d'une panne, historique</td>
            <td><a href="<?= url('/pannes') ?>">Pannes</a></td>
        </tr>
        <tr>
            <td>5.1 Motos disponibles à une date donnée</td>
            <td><a href="<?= url('/pannes/disponibles') ?>">Motos disponibles</a></td>
        </tr>
        <tr>
            <td>5.2 Taux de pannes par mois et par moto (base 25 jours)</td>
            <td><a href="<?= url('/pannes/taux') ?>">Taux de pannes</a></td>
        </tr>
        <tr>
            <td>6.1 Salaire journalier de chaque livreur</td>
            <td><a href="<?= url('/salaires') ?>">Salaires</a></td>
        </tr>
        <tr>
            <td>6. Modification des pourcentages et du versement minimum (historisés)</td>
            <td><a href="<?= url('/parametres') ?>">Paramètres</a></td>
        </tr>
    </tbody>
</table>
