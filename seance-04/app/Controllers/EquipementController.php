<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste()
    {
        $this->vue('liste', [
            'equipements' => Equipement::tous()
        ], 'Liste des équipements');
    }

    public function detail($id)
    {
        $equipement = Equipement::trouver($id);
        echo "detail";

        if (!$equipement) {
            $this->erreur(404, 'Equipement introuvable.');
        }

        $this->vue('detail', [
            'equipement' => $equipement,
            'prets' => Pret::deEquipement($id)
        ], 'Détail équipement');
    }
}
