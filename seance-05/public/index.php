<?php

session_start();

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

Flight::set('flight.views.path', RACINE . '/app/Views');

Flight::map('notFound', function () {
    erreur(404, 'Page non la, 404');
});

require RACINE . '/config/routes.php';

Flight::start();
