<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController
{
    public function formulaire()
    {
        echo 'form';
        $this->montrer([], []);
    }

    public function enregistrer()
    {
        $donnees = [];
        foreach (['emprunteur', 'email', 'equipement', 'date-debut', 'date-fin', 'remarques'] as $champ) {
            $donnees[$champ] = trim((string) (Flight::request()->data->$champ ?? ''));
        }

        $erreurs = Pret::valider($donnees);

        if (!empty($erreurs)) {
            $this->montrer($erreurs, $donnees);
            return;
        }

        echo 'eto1';
        Pret::enregistrer($donnees);
        echo 'ao';

        flash('Prêt enregistré');
        Flight::redirect('/equipements/' . $donnees['equipement']);
    }

    public function retour($id)
    {
        $id = (int) $id;
        $pret = Pret::trouver($id);

        if (!$pret) {
            erreur(404, 'introuvabl');
        }

        if ($pret['date_retour_effective'] !== null) {
            erreur(400, 'Cet équipement deja ete retourne.');
        }

        Pret::rendre($id);
        echo 'eto2';

        flash('Retour enregistré');
        Flight::redirect('/equipements');
    }

    public function retards()
    {
        echo "eto retard";

        afficher('retards', [
            'prets' => Pret::enRetard()
        ], 'Prêts en retard');
    }

    private function montrer($erreurs, $donnees)
    {
        afficher('formulaire', [
            'equipements' => Equipement::disponibles(),
            'erreurs' => $erreurs,
            'donnees' => $donnees
        ], 'Nouveau prêt');
    }
}
