<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre ?: NOM_APPLICATION) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>
    <div class="container">

        <h1><?= e(NOM_APPLICATION) ?></h1>

        <p>ligne</p>
        <br>
        <hr>
        <nav>
            <a href="<?= url('/') ?>" class="<?= chemin_courant() === '/' ? 'active' : '' ?>">Accueil</a> |
            <a href="<?= url('/equipements') ?>"
                class="<?= str_starts_with(chemin_courant(), '/equipements') ? 'active' : '' ?>">liste</a> |
            <a href="<?= url('/prets/nouveau') ?>"
                class="<?= chemin_courant() === '/prets/nouveau' ? 'active' : '' ?>">Creer</a> |
            <a href="<?= url('/prets/retards') ?>"
                class="<?= chemin_courant() === '/prets/retards' ? 'active' : '' ?>">retards</a>
        </nav>

        <?php if ($flash): ?>
            <div class="alert alert-success mt-3"><?= e($flash) ?></div>
        <?php endif; ?>

        <main>
            <?= $contenu ?>
        </main>

        <footer class="mt-4">
            <p>© 2026 ITUniversity</p>
        </footer>

    </div>
</body>

</html>