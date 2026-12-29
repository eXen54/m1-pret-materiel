<?php

function action_accueil()
{
    $pdo = connecter();

    echo "mety amzau";
    $requete = $pdo->query("
        SELECT etat, COUNT(*) AS total
        FROM equipements
        GROUP BY etat
    ");

    $equipements = $requete->fetchAll();
    echo "lsite:" . $equipements;

    vue('accueil', [
        'equipements' => $equipements
    ], 'Accueil');
}

function action_liste()
{
    $pdo = connecter();

    $requete = $pdo->query("
        SELECT *
        FROM equipements
        ORDER BY reference
    ");

    $equipements = $requete->fetchAll();

    vue('liste', [
        'equipements' => $equipements
    ], 'Liste des équipements');
}

function action_detail($id)
{
    $pdo = connecter();

    $requete = $pdo->prepare("
    SELECT *
    FROM equipements
    WHERE id = ?
    ");

    $requete->execute([$id]);
    $equipement = $requete->fetch();
    echo "detail";

    if (!$equipement) {
        erreur(404, 'Equipement introuvable.');
    }

    $requete = $pdo->prepare("
        SELECT *
        FROM prets
        WHERE equipement_id = ?
        ORDER BY date_emprunt DESC
    ");

    $requete->execute([$id]);
    $prets = $requete->fetchAll();

    vue('detail', [
        'equipement' => $equipement,
        'prets' => $prets
    ], 'Détail équipement');
}
function action_formulaire()
{
    $pdo = connecter();

    $requete = $pdo->query("
        SELECT *
        FROM equipements
        WHERE etat = 'Disponible'
        ORDER BY reference
    ");

    $equipements = $requete->fetchAll();

    vue('formulaire', [
        'equipements' => $equipements,
        'erreurs' => [],
        'donnees' => []
    ], 'Nouveau prêt');
}
function action_enregistrer()
{
    $pdo = connecter();

    $donnees = [
        'emprunteur' => trim($_POST['emprunteur'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'equipement' => $_POST['equipement'] ?? '',
        'date-debut' => $_POST['date-debut'] ?? '',
        'date-fin' => $_POST['date-fin'] ?? '',
        'remarques' => trim($_POST['remarques'] ?? '')
    ];

    $erreurs = [];

    if ($donnees['emprunteur'] === '') {
        $erreurs[] = 'nom vide.';
    }

    if (!filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'mail faux';
    }

    if ($donnees['equipement'] === '') {
        $erreurs[] = 'equipement vide';
    }

    if ($donnees['date-debut'] === '' || $donnees['date-fin'] === '') {
        $erreurs[] = 'Les dates sont obligatoires';
    } elseif ($donnees['date-fin'] < $donnees['date-debut']) {
        $erreurs[] = 'La date de fin doit être après la date de début';
    }

    $requete = $pdo->prepare("
        SELECT id FROM equipements
        WHERE id = ? AND etat = 'Disponible'
    ");
    $requete->execute([$donnees['equipement']]);

    if (!$requete->fetch()) {
        $erreurs[] = 'pas disponible, erruer';
    }

    if (!empty($erreurs)) {
        $requete = $pdo->query("
            SELECT *
            FROM equipements
            WHERE etat = 'Disponible'
            ORDER BY reference
        ");

        vue('formulaire', [
            'equipements' => $requete->fetchAll(),
            'erreurs' => $erreurs,
            'donnees' => $donnees
        ], 'Nouveau prêt');

        return;
    }

    $requete = $pdo->prepare("
        INSERT INTO prets
    (emprunteur, email, equipement_id, date_emprunt, date_retour_prevue, remarques)
VALUES (?, ?, ?, ?, ?, ?)
    ");

    $requete->execute([
        $donnees['emprunteur'],
        $donnees['email'],
        $donnees['equipement'],
        $donnees['date-debut'],
        $donnees['date-fin'],
        $donnees['remarques']
    ]);
    echo 'eto1';
    $requete = $pdo->prepare("
        UPDATE equipements
        SET etat = 'Prêté'
        WHERE id = ?
    ");
    echo 'eto2';

    $requete->execute([$donnees['equipement']]);
    echo 'ao';

    flash('Prêt enregistré');
    rediriger('/equipements/' . $donnees['equipement']);
}

function action_retour($id)
{
    #tsy template tsony
    $pdo = connecter();

    $requete = $pdo->prepare("
        SELECT equipement_id, date_retour_effective
        FROM prets
        WHERE id = ?
    ");

    $requete->execute([$id]);
    $pret = $requete->fetch();

    if (!$pret) {
        erreur(404, 'introuvabl');
    }

    if ($pret['date_retour_effective'] !== null) {
        erreur(400, 'Cet équipement deja ete retourne.');
    }

    $pdo->beginTransaction();

    $requete = $pdo->prepare("
        UPDATE prets
        SET date_retour_effective = ?
        WHERE id = ?
    ");
    $requete->execute([date('Y-m-d'), $id]);

    $requete = $pdo->prepare("
        UPDATE equipements
        SET etat = 'Disponible'
        WHERE id = ?
    ");
    $requete->execute([$pret['equipement_id']]);

    $pdo->commit();

    flash('Retour enregistré');
    rediriger('/equipements');
}