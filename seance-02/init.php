<?php

require_once 'inc/db.php';

$sql = file_get_contents('schema.sql');

try {
    echo "test";
    $pdo->exec($sql);
    echo "ao ve";
} catch (PDOException $e) {
    echo $e->getMessage();
}