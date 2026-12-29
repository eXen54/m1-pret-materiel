<?php

namespace App\Core;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function repartir(Request $requete): void
    {
        $chemin_connu = false;

        echo "eto";
        foreach ($this->routes as [$methode_route, $motif, $action]) {
            echo "1";

            if (preg_match($motif, $requete->chemin(), $trouve) !== 1) {
                continue;
            }

            $chemin_connu = true;

            if ($methode_route !== $requete->methode()) {
                continue;
            }

            array_shift($trouve);

            [$classe, $methode] = $action;
            $controleur = new $classe($requete);
            $controleur->$methode(...array_map('intval', $trouve));

            return;
        }

        $controleur = new Controller($requete);

        if ($chemin_connu) {
            $controleur->erreur(405, 'Tsy ao');
        }

        $controleur->erreur(404, 'Page non la, 404');
    }
}
