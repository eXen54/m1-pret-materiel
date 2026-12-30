<?php

function e($valeur)
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

function chemin_courant(): string
{
    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function url($chemin)
{
    return $chemin;
}

function classe_etat($etat)
{
    if ($etat === 'Disponible') {
        return 'success';
    }

    if ($etat === 'Prêté') {
        return 'warning';
    }

    return 'danger';
}

function flash($message)
{
    $_SESSION['flash'] = $message;
}

function lire_flash()
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

function afficher($gabarit, $donnees = [], $titre = '')
{
    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', [
        'titre' => $titre,
        'flash' => lire_flash()
    ]);
}

function erreur($code, $message)
{
    http_response_code($code);
    echo "erreur ici";
    afficher('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    exit;
}
