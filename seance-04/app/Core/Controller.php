<?php

namespace App\Core;

class Controller
{
    protected Request $requete;

    public function __construct(Request $requete)
    {
        $this->requete = $requete;
    }

    protected function vue($gabarit, $donnees = [], $titre = '')
    {
        extract($donnees);

        ob_start();
        require RACINE . '/app/Views/' . $gabarit . '.php';
        $contenu = ob_get_clean();

        $flash = lire_flash();
        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger($chemin)
    {
        header('Location: ' . url($chemin));
        exit;
    }

    public function erreur($code, $message)
    {
        http_response_code($code);
        echo "eto ici";
        $this->vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
        exit;
    }
}
