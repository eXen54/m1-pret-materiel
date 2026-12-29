<p>Equipement qu nous possedont</p>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>etat</th>
            <th>nb</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($equipements as $equipement): ?>
            <tr>
                <td><?= e($equipement['etat']) ?></td>
                <td><?= e($equipement['total']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>