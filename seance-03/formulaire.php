<?php require_once 'inc/db.php';
$pdo = connecter();
$requete = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible'");
$equipements = $requete->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emprunteur = $_POST['emprunteur'];
    $email = $_POST['email'];
    $equipement = $_POST['equipement'];
    $date_debut = $_POST['date-debut'];
    $date_fin = $_POST['date-fin'];
    $remarques = $_POST['remarques'];
    if ($emprunteur != '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $date_fin >= $date_debut) {
        $requete = $pdo->prepare("INSERT INTO prets(equipement_id, emprunteur, email, date_emprunt, date_retour_prevue, remarques)             VALUES (?, ?, ?, ?, ?, ?)");
        $requete->execute([$equipement, $emprunteur, $email, $date_debut, $date_fin, $remarques]);
        $requete = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
        $requete->execute([$equipement]);
        header('Location: liste.php');
        exit;
    }
} ?>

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
            <a href="index.php">Accueil</a>
            <a href="liste.php">liste</a>
            <a href="formulaire.php">Créer</a>
        </nav>

        <h2>Nouveau</h2>

        <form method="POST">
            <div class="mb-3">
                <label for="emprunteur" class="form-label">Nom</label>
                <input type="text" class="form-control" id="emprunteur" name="emprunteur" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">e-mail</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>

            <div class="mb-3">
                <label for="equipement" class="form-label">Equipement</label>
                <select class="form-select" id="equipement" name="equipement" required>
                    <option value="">choisir</option>
                    <?php foreach ($equipements as $eq): ?>
                        <option value="<?= $eq['id'] ?>">
                            <?= htmlspecialchars($eq['reference']) ?> -> <?= htmlspecialchars($eq['designation']) ?>
                        </option>
                        <p>fin vboucle</p>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="date-debut" class="form-label">Date début</label>
                    <input type="date" class="form-control" id="date-debut" name="date-debut" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="date-fin" class="form-label">Date retour</label>
                    <input type="date" class="form-control" id="date-fin" name="date-fin" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="remarques" class="form-label">remarques</label>
                <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
            </div>

            <button type="submit" class="btn">Envoyer</button>
            <a href="liste.php" class="btn">Annuler</a>
        </form>
    </div>

    <footer>
        <p>© 2026 ITUniversity</p>
    </footer>

</body>

</html>