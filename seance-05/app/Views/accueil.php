<p>Equipement qu nous possedont</p>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>etat</th>
            <th>nb</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($decompte as $etat => $total): ?>
            <tr>
                <td><?= e($etat) ?></td>
                <td><?= e($total) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>