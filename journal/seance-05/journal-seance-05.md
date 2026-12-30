# Journal de la séance 5 : Flight PHP

| | |
| --- | --- |
| **Numéro ETU** | ETU003231 |
| **Nom et prénom** | TSARATSIRY Nekena Juliano Gabri |
| **Date** | 30-12-2026 |
| **Durée réelle** | |
| **Dépôt public** | <https://github.com/eXen54/m1-pret-materiel.git> |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | |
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
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : "composer.lock" garde les versions exacte des bibliotheques. on le met dans git pour que tous le monde a les memes
> "composer install" prend les versions du lock. "composer update" cherche les nouvelles et change le lock

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : c'est Flight qui crée le controleur, moi je donne juste la classe et la methode
> avec "int $id" sa donne une erreur 500 : "Argument #1 ($id) must be of type int, string given". ce qui vient de l'url c'est du texte, donc faut faire "(int) $id"

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse :

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :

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
| `php tests/modeles.php` | 15/15 reussis | oui |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** :
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** :
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| "Argument #1 ($id) must be of type int, string given" dans "Dispatcher.php" ligne 344 | l'id de l'url est du texte | enlever "int" et faire "(int) $id" | pas mettre "int" sur les parametres des routes |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

>

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

>

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

>

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

>

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

>

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

>

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
  2.
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| --- | --- | --- | --- | --- |
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
