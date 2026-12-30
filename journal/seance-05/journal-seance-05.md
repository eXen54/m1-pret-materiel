# Journal de la séance 5 : Flight PHP

| | |
| --- | --- |
| **Numéro ETU** | ETU003231 |
| **Nom et prénom** | TSARATSIRY Nekena Juliano Gabri |
| **Date** | 30-12-2026 |
| **Durée réelle** | 2 heures |
| **Dépôt public** | <https://github.com/eXen54/m1-pret-materiel.git> |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | commit finale |
| **Système et version de Composer et PHP** | Ubuntu 26.04, Composer 2.11.4, PHP 8.5.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| --- | --- | --- | --- | --- |
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | x |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | x |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | x |
| Lire le code source d'une bibliothèque | ☐ | ☐ | x | ☐ |
| Comparer code maison et framework | ☐ | ☐ | x | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.

1. le routage avec les regex
2. la lecture de la requete ("Request")
3. le rendu des vues avec "ob_start" et le layout

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| --- | --- | --- | --- | --- |
| | 1 | composer installé, copie en "seance-05/", "composer require flightphp/core", "autoload.php" enlevé | composer etait pas installé | l'installer |
| | 2 | nouveau "index.php" et les routes avec "Flight::route", "?q=" sur la liste | "int $id" sa fait une erreur 500 | enlever "int" et mettre "(int) $id" |
| | 3 | controleurs sans heritage, "afficher()" et "erreur()" dans "helpers.php", "Router" "Request" et "Controller" supprimés | | |
| | 4 | tableau de comparaison seance 4 / seance 5 | | |
| | 5 | lecture de "Route.php", "Router.php" et "Engine.php", "curl -i" sur le 405 et la redirection | | |
| | 6 | defi A : "ApiController", routes "/api/equipements" et "/api/equipements/@id" | "Flight::json" envoie pas tout de suite, un "echo" casserait le JSON | pas de "echo" dans "ApiController" |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : "composer.lock" garde les versions exacte des bibliotheques. on le met dans git pour que tous le monde a les memes
> "composer install" prend les versions du lock. "composer update" cherche les nouvelles et chage le lock

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : c'est Flight qui crée le controleur, moi je donne juste la classe et la methode
> avec "int $id" sa donne une erreur 500 : "Argument #1 ($id) must be of type int, string given". ce qui vient de l'url c'est du texte, donc faut faire "(int) $id"

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse : Flight fait les routes, la lecture de la requete, le rendu, le 405 et la redirection. il reste a ma charge les modeles, la validation, les vues, les regles (14 jours) et les pages d'erreur

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : mon routeur affichait ma page sur un 405, Flight affiche un texte avec "Allow". la redirection est 303 au lieu de 302. en plus Flight fait pas la difference entre majuscule et minuscule dans l'url.
> avec le code on voit exactement la valeur par defaut et a quelle ligne sa se decide

### Tableau de comparaison (partie 4)

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
| --- | --- | --- | --- |
| Lecture de la méthode et du chemin | "Request::methode()" et "chemin()" | "Flight::request()" | 8 |
| Correspondance des routes | "Router::repartir()" avec "preg_match" | "Flight::route" | 30 |
| Paramètres d'URL | "array_shift" et "intval" | "@id:[0-9]+" et "(int) $id" | 2 |
| Lecture de GET et POST | "Request::get()" et "post()" | "request()->query" et "->data" | 8 |
| Rendu des vues | "Controller::vue()" avec "ob_start" | "Flight::render" dans "afficher()" | 5 |
| Réponses 404 et 405 | fin du routeur | "Flight::map('notFound')", 405 automatique | 6 |
| Redirection | "rediriger()" avec "header" | "Flight::redirect" | 5 |
| Chargement des classes | "autoload.php" | Composer PSR-4 | 13 |

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
| --- | --- | --- |
| `GET /` | 200 | oui |
| `GET /equipements/2` | 200 la fiche | oui |
| `GET /equipements/abc` | 404 la route veut des chiffres | oui |
| `GET /equipements/999` | 404 « Equipement introuvable » | oui |
| `POST /prets/nouveau` avec des données invalides | 200 le formulaire avec les erreurs | oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303 vers la fiche (302 à la seance 4) | oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405 mais c'est un texte de Flight, pas ma page | oui meme code |
| `GET /api/equipements` | 200 la liste en JSON | oui |
| `GET /api/equipements/999` | 404 en JSON | oui |
| `php tests/modeles.php` | 15/15 reussis | oui |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : "vendor/flightphp/core/flight/net/Route.php" lignes 151 à 162, ca devient "(?P<id>[0-9]+)", puis "preg_match" ligne 167
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405. "Router.php" ligne 286 garde la route qui a la bonne url mais pas la bonne methode, "Engine.php" ligne 701 verifie et appelle "_methodNotFound" (ligne 912)
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 303, "Engine.php" ligne 928 "int $code = 303". a la seance 4 c'etait 302

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : mise en place et parties 1 à 3
- **Essai seul avant le prompt (durée, résultat)** : aucun
- **Prompt envoyé** : "explique moi le sujet
- **Réponse retenue (résumé)** : *explication du sujet en résumé
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : relecture du tp
- **Apprentissage (une phrase, avec vos mots)** : composer est encore un notion nouvelle et ancienne a la fois, c'est difficile d'appréhender le sujet sans

### Échange n° 2

- **Partie / niveau** : petites corrections
- **Essai seul avant le prompt (durée, résultat)** : j'ai regardé le code pendant 2 minutes, sans trouver
- **Prompt envoyé** : "explique comment utiliser Flight avec Composer et comment déclarer une route"
- **Réponse retenue (résumé)** : - installation de Flight avec Composer et création de routes pour afficher les différentes pages.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : "curl" sur les routes
- **Apprentissage (une phrase, avec vos mots)** :j'ai compris que Composer installe les bibliothèques et que Flight permet de gérer les routes plus facilement

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| "Argument #1 ($id) must be of type int, string given" dans "Dispatcher.php" ligne 344 | l'id de l'url est du texte | enlever "int" et faire "(int) $id" | pas mettre "int" sur les parametres des routes |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A l'API JSON
- **Démarche suivie** : "ApiController" avec "Flight::json" sur "Equipement::tous()" et "trouver()". un id inconnu ou pas un nombre donne 404 avec {"erreur": "Equipement introuvable."}
- **Résultat** (captures dans `journal/seance-05/captures/`) : "api-liste.png" et "api-404.png"
- **Limites constatées** : pas de mot de passe sur l'API, pas de pagination, les accents sortent en "\u00ea", et une adresse "/api/..." inconnue repond la page HTML

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

>je l'utilise pour instaler et gerer les dependances PHP sans devoir les ajouter manuellement

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

>pour garder les memes versions des dependances sur chaque machine. vendor est regenerer avecle " composer install "

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

>avec le chemin et la methode HTTP, qui sont associer a une fonction du controleur via Flight::route() ou Flight::get()

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

>

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

>la connexion a la base de donnees et les requetes SQL. la logique metier reste aussi a notre charge

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

>avantage : rapide a mettre en place et assez simple pour les petits projets.
inconvenien: moins de fonctionnalites integres, docn plus de choses a developper soi meme

---

## 9. Bilan

- **Une notion maintenant claire** : lm fonctionnement de Composer et la gestion des dependances
- **Une notion encore floue** : la difference entre un micro-framework et un framework complet
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : environ 40%
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. "docker --version" : Docker version 29.8.1
  2. "docker run hello-world" : "Hello from Docker!"
  3. pas de probleme, Ubuntu 26.04
- **Question à poser en début de séance 6** :comment utiliser Docker avec notre projet php et qeul sont les avantages par rapport a une installation clasique ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| --- | --- | --- | --- | --- |
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | x |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | x |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | x |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | x |
| Comparer code maison et framework | ☐ | ☐ | ☐ | x |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [x] Tag `seance-05` créé et poussé
