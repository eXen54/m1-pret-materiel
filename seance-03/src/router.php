<?php

function repartir(string $methode, string $Chemin, array $routes): void
{
    $chemin_connu = false;

    echo "eto";
    foreach ($routes as [$methode_route, $motif, $action]) {
        echo "1";

        if (preg_match($motif, $Chemin, $trouve) !== 1) {
            continue;
        }

        $chemin_connu = true;

        if ($methode_route !== $methode) {
            continue;
        }

        array_shift($trouve);
        $action(...array_map('intval', $trouve));

        return;
    }

    if ($chemin_connu) {
        erreur(405, 'Tsy ao');
    }

    erreur(404, 'Page non la, 404');
}