<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste()
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));

        echo "liste";

        afficher('liste', [
            'equipements' => Equipement::tous($recherche)
        ], 'Liste des équipements');
    }

    public function detail($id)
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        echo "detail";

        if (!$equipement) {
            erreur(404, 'Equipement introuvable.');
        }

        afficher('detail', [
            'equipement' => $equipement,
            'prets' => Pret::deEquipement($id)
        ], 'Détail équipement');
    }
}
