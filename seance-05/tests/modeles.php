<?php

define('DB_FILE', tempnam(sys_get_temp_dir(), 'pret'));

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

$echecs = 0;
$total = 0;

function verifier(bool $condition, string $message)
{
    global $echecs, $total;

    $total++;

    if ($condition) {
        echo "OK    " . $message . "\n";
    } else {
        echo "ÉCHEC " . $message . "\n";
        $echecs++;
    }
}

$donnees = [
    'emprunteur' => 'Rakoto',
    'email' => 'rakoto@gmail.com',
    'equipement' => '3',
    'date-debut' => '2027-01-01',
    'date-fin' => '2027-01-05',
    'remarques' => ''
];

verifier(count(Equipement::tous()) === 4, 'tous sans recherche');
verifier(count(Equipement::tous('Camera')) === 1, 'tous avec recherche');
verifier(Equipement::trouver(1)['reference'] === 'VP-001', 'trouver existant');
verifier(Equipement::trouver(999) === false, 'trouver inexistant');
verifier(count(Equipement::disponibles()) === 2, 'disponibles');
verifier(Equipement::decompte()['Disponible'] == 2, 'decompte');

verifier(Pret::valider($donnees) === [], 'valider cas valide');
verifier(in_array('mail faux', Pret::valider(['email' => 'rakoto'] + $donnees)), 'valider email invalide');
verifier(in_array('pas disponible, erruer', Pret::valider(['equipement' => '2'] + $donnees)), 'valider deja prete');
verifier(Pret::valider(['date-fin' => '2027-01-15'] + $donnees) === [], 'valider 14 jours');
verifier(in_array('pas plus de 14 jours', Pret::valider(['date-fin' => '2027-01-16'] + $donnees)), 'valider 15 jours');

Pret::enregistrer($donnees);
verifier(Equipement::trouver(3)['etat'] === 'Prêté', 'enregistrer change etat');

$pret = Pret::deEquipement(3)[0];
Pret::rendre($pret['id']);
verifier(Equipement::trouver(3)['etat'] === 'Disponible', 'rendre remet Disponible');

verifier(count(Pret::enRetard('2026-12-10')) === 1, 'enRetard au 10 decembre');
verifier(count(Pret::enRetard('2026-12-01')) === 0, 'enRetard aucun');

echo "\n" . ($total - $echecs) . "/" . $total . " reussis\n";

unlink(DB_FILE);
exit($echecs > 0 ? 1 : 0);
