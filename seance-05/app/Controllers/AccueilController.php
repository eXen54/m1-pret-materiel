<?php

namespace App\Controllers;

use App\Models\Equipement;

class AccueilController
{
    public function index()
    {
        echo "mety amzau";

        afficher('accueil', [
            'decompte' => Equipement::decompte()
        ], 'Accueil');
    }
}
