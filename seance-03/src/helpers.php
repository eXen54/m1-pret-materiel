<?php

function e($valeur)
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function url($chemin)
{
    return $chemin;
}

function classe_etat($etat)
{
    if ($etat === 'Disponible') {
        return 'mety';
    }

    if ($etat === 'Prêté') {
        return 'x';
    }

    return 'danger';
}

function vue($gabarit, $donnees = [], $titre = '')
{
    extract($donnees);

    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();

    require RACINE . '/templates/layout.php';
}

function rediriger($chemin)
{
    header('Location: ' . url($chemin));
    exit;
}

function erreur($code, $message)
{
    http_response_code($code);
    echo "erreur ici";
    vue('erreur', ['message' => $message], 'Erreur');
    exit;
}