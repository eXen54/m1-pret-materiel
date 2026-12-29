<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire()
    {
        $this->afficher([], []);
    }

    public function enregistrer()
    {
        $donnees = [];
        foreach (['emprunteur', 'email', 'equipement', 'date-debut', 'date-fin', 'remarques'] as $champ) {
            $donnees[$champ] = $this->requete->post($champ);
        }

        $erreurs = Pret::valider($donnees);

        if (!empty($erreurs)) {
            $this->afficher($erreurs, $donnees);
            return;
        }

        echo 'eto1';
        Pret::enregistrer($donnees);
        echo 'ao';

        flash('Prêt enregistré');
        $this->rediriger('/equipements/' . $donnees['equipement']);
    }

    public function retour($id)
    {
        $pret = Pret::trouver($id);

        if (!$pret) {
            $this->erreur(404, 'introuvabl');
        }

        if ($pret['date_retour_effective'] !== null) {
            $this->erreur(400, 'Cet équipement deja ete retourne.');
        }

        Pret::rendre($id);

        flash('Retour enregistré');
        $this->rediriger('/equipements');
    }

    public function retards()
    {
        $this->vue('retards', [
            'prets' => Pret::enRetard()
        ], 'Prêts en retard');
    }

    private function afficher($erreurs, $donnees)
    {
        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'erreurs' => $erreurs,
            'donnees' => $donnees
        ], 'Nouveau prêt');
    }
}
