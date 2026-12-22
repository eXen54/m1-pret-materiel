<?php

require_once 'inc/db.php';


$sql = file_get_contents('schema.sql');
$pdo = connecter();
try {
    echo "zay voa mety";
    $pdo->exec($sql);
} catch (PDOException $e) {
    echo $e->getMessage();
}