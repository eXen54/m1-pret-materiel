<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class AccueilController extends Controller
{
    public function index()
    {
        echo "mety amzau";

        $this->vue('accueil', [
            'decompte' => Equipement::decompte()
        ], 'Accueil');
    }
}
