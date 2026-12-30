<?php

namespace App\Controllers;

use App\Models\Equipement;
use Flight;

class ApiController
{
    public function equipements()
    {
        Flight::json(Equipement::tous());
    }

    public function equipement($id)
    {
        $equipement = ctype_digit($id) ? Equipement::trouver((int) $id) : false;

        if (!$equipement) {
            Flight::json(['erreur' => 'Equipement introuvable.'], 404);
            return;
        }

        Flight::json($equipement);
    }
}
