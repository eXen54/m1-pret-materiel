<?php

function connecter() {
    echo "on est la 1";
    $pdo = new PDO('sqlite:' . __DIR__ . '/../data/pret.sqlite');

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    echo "ao ";
    return $pdo;
}