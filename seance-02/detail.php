<?php
require_once 'inc/db.php';

$pdo = connecter();

$id = $_GET['id'];

$requete = $pdo->prepare("SELECT * FROM equipements WHERE id = ?");
$requete->execute([$id]);
$equipement = $requete->fetch();

$requete = $pdo->prepare("SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_emprunt DESC");
$requete->execute([$id]);
$prets = $requete->fetchAll();

function e($valeur)
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

if (!$equipement) {
    echo "Equipement introuvable.";
    exit;
}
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

        <nav>
            <a href="index.php">Accueil</a> |
            <a href="liste.php">liste</a> |
            <a href="formulaire.php">Créer</a>
        </nav>

        <h2>Détail de l'équipement</h2>
        <p><a href="liste.php">Retour à la liste</a></p>

        <h3>Informations</h3>
        <p><strong>Référence :</strong>
        <p>test: </p>
        <?= e($equipement['reference']) ?>
        </p>
        <p><strong>Désignation :</strong>
            <?= e($equipement['designation']) ?>
        </p>
        <p><strong>Etat :</strong>
            <?= e($equipement['etat']) ?>
        </p>

        <h3>Historique</h3>

        <table class="table">
            <thead>
                <tr>
                    <th>Emprunteur</th>
                    <th>Date de début</th>
                    <th>Date de retour</th>
                    <th>Statut</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($prets as $pret): ?>
                    <tr>
                        <td>
                            <?= e($pret['emprunteur']) ?>
                        </td>
                        <td>
                            <?= e($pret['date_emprunt']) ?>
                        </td>
                        <td>
                            <?= e($pret['date_retour_prevue']) ?>
                        </td>
                        <td>
                            <?= $pret['date_retour_effective'] ? 'Terminé' : 'En cours' ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (count($prets) === 0): ?>
                    <tr>
                        <td colspan="4">tsissy</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

</body>

<footer>
    <p>© 2026 ITUniversity</p>
</footer>

</html>