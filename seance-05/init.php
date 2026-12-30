<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/config/config.php';

use App\Core\Database;

$sql = file_get_contents(RACINE . '/schema.sql');
try {
    echo "zay voa mety";
    Database::connexion()->exec($sql);
} catch (PDOException $e) {
    echo $e->getMessage();
}
