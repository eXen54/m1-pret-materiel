<h2>Liste des équipements</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ref</th>
            <th>designationn</th>
            <th>etat</th>
            <th></th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($equipements as $equipement): ?>
            <tr>
                <td>
                    <?= e($equipement['reference']) ?>
                </td>
                <td>
                    <?= e($equipement['designation']) ?>
                </td>
                <td>
                    <span class="badge bg-<?= e(classe_etat($equipement['etat'])) ?>">
                        <?= e($equipement['etat']) ?>
                    </span>
                </td>
                <td>
                    <a href="<?= url('/equipements/' . $equipement['id']) ?>">detail</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>