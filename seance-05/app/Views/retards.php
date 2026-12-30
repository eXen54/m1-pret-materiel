<h2>Prêts en retard</h2>

<p>ireo tsy mbola namerina</p>

<?php if (count($prets) > 0): ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ref</th>
                <th>designation</th>
                <th>Emprunteur</th>
                <th>date retour prevue</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($prets as $pret): ?>
                <tr>
                    <td><a href="<?= url('/equipements/' . $pret['equipement_id']) ?>"><?= e($pret['reference']) ?></a></td>
                    <td><?= e($pret['designation']) ?></td>
                    <td><?= e($pret['emprunteur']) ?></td>
                    <td><span style="color: red"><?= e($pret['date_retour_prevue']) ?></span></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>0 retard</p>
<?php endif; ?>
