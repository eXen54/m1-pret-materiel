<h2>Nouveau prêt</h2>

<?php if (!empty($erreurs)): ?>
    <div class="alert alert-danger">
        <?php foreach ($erreurs as $erreur): ?>
            <p><?= e($erreur) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="<?= url('/prets/nouveau') ?>">

    <div class="mb-3">
        <label>emprunteur</label>
        <input type="text" name="emprunteur" class="form-control" value="<?= e($donnees['emprunteur'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label>e-mail</label>
        <input type="email" name="email" class="form-control" value="<?= e($donnees['email'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label>Equipement</label>
        <select name="equipement" class="form-control">
            <option value="">Choisir un équipement</option>

            <?php foreach ($equipements as $equipement): ?>
                <option value="<?= e($equipement['id']) ?>" <?= (string) $equipement['id'] === (string) ($donnees['equipement'] ?? '') ? 'selected' : '' ?>>
                    <?= e($equipement['reference']) ?> - <?= e($equipement['designation']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Date debut</label>
        <input type="date" name="date-debut" class="form-control" value="<?= e($donnees['date-debut'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label>Date fin</label>
        <input type="date" name="date-fin" class="form-control" value="<?= e($donnees['date-fin'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label>Remarques</label>
        <textarea name="remarques" class="form-control"><?= e($donnees['remarques'] ?? '') ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">save</button>
</form>