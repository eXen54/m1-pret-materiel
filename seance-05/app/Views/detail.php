<h3>detail</h3>

<table class="table table-bordered">
    <tr>
        <th>ref</th>
        <td><?= e($equipement['reference']) ?></td>
    </tr>
    <tr>
        <th>Désignation</th>
        <td><?= e($equipement['designation']) ?></td>
    </tr>
    <tr>
        <th>etat</th>
        <td><?= e($equipement['etat']) ?></td>
    </tr>
</table>

<h3>Historique </h3>

<?php if (count($prets) > 0): ?>
    <table class="table">
        <thead>
            <tr>
                <th>Emprunteur</th>
                <th>date debut</th>
                <th>date retour</th>
                <th>Statut</th>
                <th></th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($prets as $pret): ?>
                <tr>
                    <td><?= e($pret['emprunteur']) ?></td>
                    <td><?= e($pret['date_emprunt']) ?></td>
                    <td><?= e($pret['date_retour_prevue']) ?></td>
                    <td>
                        <?= $pret['date_retour_effective'] ? 'Terminé' : 'En cours' ?>
                    </td>
                    <td>
                        <?php if (!$pret['date_retour_effective']): ?>
                            <form method="POST" action="<?= url('/prets/' . $pret['id'] . '/retour') ?>">
                                <button type="submit" class="btn btn-sm btn-primary">
                                    Retourner
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (count($prets) === 0): ?>
                <tr>
                    <td colspan="5">0 pret</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>0 pret</p>
<?php endif; ?>

<a href="<?= url('/equipements') ?>">Retour</a>