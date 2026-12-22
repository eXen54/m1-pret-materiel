<?php
require_once 'inc/db.php';

$pdo = connecter();

$requete = $pdo->query("
    SELECT etat, COUNT(*) AS total
    FROM equipements
    GROUP BY etat
");

$equipements = $requete->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <h1>Gestion pret</h1>

        <nav>
            <a href="index.php">Accueil</a> |
            <a href="liste.php">liste</a> |
            <a href="formulaire.php">Créer</a>
        </nav>

        <h2 class="mt-4">Tableau de bord</h2>

        <div class="row mt-3">
            <?php foreach ($equipements as $eq): ?>
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($eq['etat']) ?></h5>
                            <p class="card-text">
                                Nombre : <?= $eq['total'] ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</body>

<footer>
    <p>© 2026 ITUniversity</p>
</footer>

</html>