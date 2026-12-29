<?php

session_start();

require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/router.php';
require_once __DIR__ . '/../src/actions.php';

$routes = require RACINE . '/src/routes.php';

$methode = $_SERVER['REQUEST_METHOD'];
$chemin = chemin_courant();

repartir($methode, $chemin, $routes);