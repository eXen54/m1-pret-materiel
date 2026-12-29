<?php

namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = ''): array
    {
        if ($recherche === '') {
            return Database::connexion()->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
        }

        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference');
        $stmt->execute([':recherche' => '%' . $recherche . '%']);
        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $requete = Database::connexion()->query("
            SELECT *
            FROM equipements
            WHERE etat = 'Disponible'
            ORDER BY reference
        ");

        return $requete->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare("SELECT id FROM equipements WHERE id = :id AND etat = 'Disponible'");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() !== false;
    }

    public static function decompte(): array
    {
        $requete = Database::connexion()->query('SELECT etat, COUNT(*) AS total FROM equipements GROUP BY etat');

        $decompte = [];
        foreach ($requete->fetchAll() as $ligne) {
            $decompte[$ligne['etat']] = $ligne['total'];
        }

        return $decompte;
    }
}
