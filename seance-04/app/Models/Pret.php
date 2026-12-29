<?php

namespace App\Models;

use App\Core\Database;

class Pret
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_emprunt DESC');
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    public static function enRetard(string $jour = ''): array
    {
        if ($jour === '') {
            $jour = date('Y-m-d');
        }

        $stmt = Database::connexion()->prepare('
            SELECT prets.*, equipements.reference, equipements.designation
            FROM prets
            JOIN equipements ON equipements.id = prets.equipement_id
            WHERE date_retour_effective IS NULL AND date_retour_prevue < :jour
            ORDER BY date_retour_prevue
        ');
        $stmt->execute([':jour' => $jour]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = 'nom vide.';
        }

        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'mail faux';
        }

        if ($valeurs['equipement'] === '') {
            $erreurs[] = 'equipement vide';
        }

        if ($valeurs['date-debut'] === '' || $valeurs['date-fin'] === '') {
            $erreurs[] = 'Les dates sont obligatoires';
        } elseif ($valeurs['date-fin'] < $valeurs['date-debut']) {
            $erreurs[] = 'La date de fin doit être après la date de début';
        } elseif ((strtotime($valeurs['date-fin']) - strtotime($valeurs['date-debut'])) / 86400 > 14) {
            $erreurs[] = 'pas plus de 14 jours';
        }

        if (!Equipement::estDisponible((int) $valeurs['equipement'])) {
            $erreurs[] = 'pas disponible, erruer';
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('
            INSERT INTO prets
            (emprunteur, email, equipement_id, date_emprunt, date_retour_prevue, remarques)
            VALUES (?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([
            $valeurs['emprunteur'],
            $valeurs['email'],
            $valeurs['equipement'],
            $valeurs['date-debut'],
            $valeurs['date-fin'],
            $valeurs['remarques']
        ]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
        $stmt->execute([$valeurs['equipement']]);

        $pdo->commit();
    }

    public static function rendre(int $id): void
    {
        $pret = self::trouver($id);

        $pdo = Database::connexion();
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
        $stmt->execute([date('Y-m-d'), $id]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
        $stmt->execute([$pret['equipement_id']]);

        $pdo->commit();
    }
}
