<?php

namespace App\Core;

class Request
{
    public function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    public function chemin(): string
    {
        return chemin_courant();
    }

    public function get($cle): string
    {
        return trim($_GET[$cle] ?? '');
    }

    public function post($cle): string
    {
        return trim($_POST[$cle] ?? '');
    }
}
