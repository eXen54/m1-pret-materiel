<?php require_once 'inc/db.php';
echo "mety amzay ve";
$pdo = connecter();
$requete = $pdo->query('SELECT * FROM equipements ORDER BY reference');
$equipements = $requete->fetchAll();
function e($valeur)
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
} ?>

<!DOCTYPE html>

<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="liste.php">Gestion Prêts</a>
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link active" href="liste.php">equipements /</a></li>
                <li class="nav-item"><a class="nav-link" href="formulaire.php">nouveau</a></li>
            </ul>
        </div>
    </nav>

    <main class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">equipement</h1>
            <a href="formulaire.php" class="btn btn-primary">(+) Nouveau prêt</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Références</th>
                        <th>Désignation</th>
                        <th>Etat</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($equipements as $eq): ?>
                        <tr>
                            <td><code><?= e($eq['reference']) ?></code></td>
                            <td><?= e($eq['designation']) ?></td>
                            <td>
                                <?php if ($eq['etat'] === 'Disponible'): ?>
                                    <span class="badge bg-success">Disponible</span>
                                <?php elseif ($eq['etat'] === 'Prêté'): ?>
                                    <span class="badge bg-warning">En prêt</span>
                                <?php else: ?>
                                    <span class="badge bg-danger"><?= e($eq['etat']) ?></span>
                                <?php endif; ?>
                                <?php echo "fin"; ?>

                            </td>
                            <td class="text-end">
                                <a href="detail.php?id=<?= (int) $eq['id'] ?>"
                                    class="btn btn-sm btn-outline-primary">Voir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (count($equipements) === 0): ?>
                        <tr>
                            <td colspan="4" class="text-center">Plus d'equipement</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

<footer>
    <p>© 2026 ITUniversity</p>
</footer>

</html>