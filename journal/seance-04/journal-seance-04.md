# Journal de la séance 4 : MVC fait maison

| | |
| --- | --- |
| **Numéro ETU** | ETU003231 |
| **Nom et prénom** | TSARATSIRY Nekena Juliano Gabri |
| **Date** | 29-12-2026 |
| **Durée réelle** | 2 heures |
| **Dépôt public** | <https://github.com/eXen54/m1-pret-materiel.git> |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | seance 4 tests et defi B. |
| **Système et version de PHP** | Ubuntu 26.04, PHP 8.5.4 |

---

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| --- | --- | --- | --- | --- |
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | x |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | x | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | x | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | x | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | x | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

Les trois :

1. les actions globales sont rangées dans des classes de controleurs
2. le sql passe dans les modeles. la requete des equipements dispo est ecrite une seul fois dans "dispnibles()"
3. la verification du formulaire va dans "Pret::valider()", separé de "enregistrer()"

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| --- | --- | --- | --- | --- |
| | 1 | copie de "seance-03/" en "seance-04/", "Database", modeles "Equipement" et "Pret" | | |
| | 2 | "autoload.php", "config/", nouveau "index.php"+ | "schema.sql" et "data/" doivent suivre, "data/" est vide dans git | un fichier "data/.gitkeep" |
| | 3 | "Request", "Controller", "Router", 3 controleurs, vues dans "app/Views/", suppression de "src/" et "templates/" | "decompte()" renvoie etat => nombre, l'accueil attendait "etat" et "total" | changer la boucle dans "accueil.php" |
| | 4 | "tests/modeles.php" avec 15 verifications sur une base temporaire | "config.php" redefinissait "DB_FILE" | "defined('DB_FILE') \|\| define(...)" |
| | 5 | regle des 14 jours dans "Pret::valider()", les 3 "grep" | | |
| | 6 | defi B : "Pret::enRetard()", route "/prets/retards", vue "retards.php", lien dans le menu | les données de base ont des prets pas rendus sur des equipements "Disponible" | pas changé, noté dans les limites |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : "static" sa veut dire qu'on appelle la methode sur la classe, "Equipement::trouver(3)", sans faire "new"
> la connexion est gardée en statique pour l'ouvrir une fois et la reutiliser partout pendant la requete
> "self::" c'est pour ce qui est statique, ce qui appartient a la classe. "$this->" c'est pour l'objet en cours, genre "$this->requete" dans les controleurs

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle la fonction quand on utilise une classe qui es pas encore chargée. si le nom du fichier correspond pas, "is_file" est faux, rien est chargé et PHP dit "Class not found"

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : "erreur()" est publique parce que le routeur l'appelle de dehors pour le 404 et le 405. en protected il pourrais pas.
> avec la validation dans le modele regles sont a un seul endroit, le controleur reste court et on peut les tester sans navigateur

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : les controleurs, le routeur, "Request" et les vues. ils ont besoin d'une vraie requete ("$_SERVER", "$_POST", la session) et "rediriger()" et "erreur()" font "header()" puis "exit" qui arrete le script de test. pour sa il faut le navigateur ou "curl"

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : un seul fichier, "app/Models/Pret.php". dans la seance 2 c'est aussi un seul, "formulaire.php", mai la condition est melangée avec le SQL et le HTML, il y a pas de message d'erruer et on peut pas la tester sans le navigateur

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
| --- | --- | --- |
| Nombre de vérifications écrites et nombre réussies | 15 ecrites, 15 reussies, code de sortie 0 | oui |
| grep -rn "Database" app/Controllers app/Views | rien | oui |
| grep -rnE "echo | <html | <div" app/Models | rien | oui |
| grep -rnE "\$_GET | \$_POST" app/Models app/Views | rien | oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | memes codes que la seance 3, et 400 sur un 2eme retour | oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : 14 jours acceptés, 15 refusés avec "pas plus de 14 jours". un seul fichier, "app/Models/Pret.php" (le test en plus dans "tests/modeles.php")
- **Même modification dans la séance 2 : fichiers concernés** : "seance-02/formulaire.php", dans le grand "if" avant le "INSERT"
- **Conclusion sur la séparation des responsabilités** : le nombre de fichiers est pareil, mais ici on sait direct ou chercher la regle, le controleur et la vue changent pas et on peut la tester

---

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| aucun message d'erreur PHP pendant les tests | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B les prets en retard
- **Démarche suivie** : "Pret::enRetard()" prend les prets sans "date_retour_effective" et avec "date_retour_prevue" avant aujourd'hui, avec un "JOIN" pour la ref et la designation. "PretController::retards()" appelle la vue "retards.php". route "/prets/retards" et lien dans le menu. la date peut etre passée en parametre pour les tests
- **Résultat** (captures dans `journal/seance-04/captures/`) : la page liste 3 prets en retard, capture "retards.png"
- **Limites constatées** : un pret a rendre aujourd'hui est pas en retard. la date vient du fuseau de PHP. dans "schema.sql" les prets de "VP-001" et "RP-003" sont pas rendus mais l'equipement est "Disponible"

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

>-le modele gere les données et les traitements liés a l'application
-la vue affiche les informations a l'utilisateur
-je comprends que le controleur recoit les demandes et fait le lien entre le -modele et la vue

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

>-le modele ne doit pas dependre de la vue ni du controleur
-je dois passer par le controleur pour faire le lien entre les données et leur affichage

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

>-le chargeur automatique permet de charger une classe sans faire un require manuellement a chaque fois
-je peux associer une classe a un fichier en utilisant son nom et son chemin

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

>-je peux verifier les traitements et les resultats directement sans devoir passer par les pages web
-tests plus rapide et plus facile pour trouver les erreurs

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> - une methode static peut etre appelée directement avec le nom de la classe sans creer un objet, genre "Equipement::trouver($id)" dans "EquipementController"
-une methode d'instance a besoin d'un objet pour etre utilisée, genre "$this->requete->post($champ)" dans "PretController", avec l'objet "Request" créé dans "index.php"

**6. Deux limites de ce MVC fait maison**

>-je trouve que la structure reste assez simple et manque de certaines fonctionnalités qu'on trouve dans les frameworks
-beaucoup de choses doivent etre gerer manuellement comme le routage et le chargement des classes

---

## 9. Bilan

- **Une notion maintenant claire** : le fonctionnement du routage et le lien entre les urls et les actions du controleur
- **Une notion encore floue** : je ne maitrise pas encore tres bien le fonctionnement du chargeur automatique
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :             self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
- **Part du travail assistée par l'IA** (estimation en %) : 10%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. le routage avec les regex
  2. la lecture de la requete ("Request")
  3. le rendu des vues avec "ob_start" et le layout
- **Question à poser en début de séance 5** : si on prend des bibliotheques avec Composer pour le routage, la requete et les vues, qu'est ce qu'on garde de notre code ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| --- | --- | --- | --- | --- |
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | x |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☐ | x |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | x |
| Écrire un test automatisé simple | ☐ | ☐ | ☐ | x |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☐ | x |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
