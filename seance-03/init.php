<?php

require_once __DIR__ . '/src/config.php';
require_once __DIR__ . '/src/db.php';


$sql = file_get_contents(__DIR__ . '/schema.sql');
$pdo = connecter();
try {
    echo "zay voa mety";
    $pdo->exec($sql);
} catch (PDOException $e) {
    echo $e->getMessage();
}