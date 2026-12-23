<?php

require_once __DIR__ . '/config.php';

function connecter()
{
    static $pdo = null;

    echo "teste";
    if ($pdo === null) {
        $pdo = new PDO('sqlite:' . DB_FILE);

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }
    echo "retour";
    return $pdo;
}