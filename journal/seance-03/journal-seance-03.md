# Journal de la séance 3 : point d'entrée unique et routage

| | |
| --- | --- |
| **Numéro ETU** | ETU003231 |
| **Nom et prénom** | TSARATSIRY Nekena Juliano Gabri |
| **Date** | 23-12-2026 |
| **Durée réelle** | 3 jours |
| **Dépôt public** | <https://github.com/eXen54/m1-pret-materiel.git> |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | commit fin |
| **Système et version de PHP** | Ubuntu 26.04, PHP 8.5.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| --- | --- | --- | --- | --- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | x |
| Écrire une expression régulière simple | ☐ | ☐ | x | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | x | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | x | ☐ |
| Notions de sécurité d'un serveur web | ☐ | x | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1. La navigation repete dans chaque page
2. PHP, HTML et SQL étaient mélangés dans les mêmes fichiers
3. htmlspecialchars es partout qui a ete un de mes grand defat

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| --- | --- | --- | --- | --- |
| | 1 | structutrre de base | "/equipements/" ne donnait pas la meme chose que "/equipements" | "rtrim($chemin, '/')" sauf pour "/" |
| | 2 | table des routes avec "([0-9]+)", routeur "repartir()" avec "preg_match"; branchement dans "index.php" | comprendre "..." et "array_shift" | ajouter des "echo" pour mieux suivre |
| | 3 | migration des pages en actions + gabarits, "vue()" avec "extract" / "ob_start" | un gabarit ne doit pas lire la base | toutes les requêtes passent dans les actions c'etais un vraie pronleme |
| | 4 | tests avec "curl" | port occupé | Changer de port |
| | 5 | copie de la base dans "public/", téléchargement de "/pret.sqlite" | | |
| | 6 | defi B : message flash par session | le message doit survivre a uneredirection | "$_SESSION" + "unset" apres lecture |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : sans rtrim, /equipements/ ne correspond pas a la route et affiche une erreur 404. avec rtrim, le slash a la fin est enlever, donc les deux adresses affiche la meme liste
> public/ est utiliser comme racine pour que le navigateur accede seulement aux fichiers public. si on utilise seance-03/, on peut acceder a la base de donnée ou aux fichiers internes comme src/db.php

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : ... permet de separer les elements d'un tableau pour les envoyer comme arguments a une fonction. par exemple $action(...[3]) revient a faire $action(3).
> 404 sa veut dire que l'adresse existe pas. 405 l'adresse existe mais c'est pas la bonne methode genre un GET sur "/prets/3/retour". comme sa on sait c'est quoi qui cloche
> avec "intval" dans le routeur les actions recoit direct un entier. pas besoin de le refaire a chaque fois

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : un seul "public/index.php". le reste ("src/", "templates/", "data/") est dehors sa repond 404
> avant chaque page avait la connexion l'entete avec bootstrap le menu le pied de page et "htmlspecialchars". maintenant c'est ecrit une seul fois dans "db.php" "layout.php" et "e()"

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : tout ce qui est dans public on peut le telecharger. donc la config les mots de passe et la base faut les mettre dehors. dans "public/" il y a juste "index.php" et le css

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
| --- | --- | --- |
| "GET /" | 200 la page d'accueil s'affiche | oui |
| "GET /equipements/" | 200 la liste grace au "rtrim" | oui |
| "GET /equipements/3?q=x" | 200 la fiche du 3. le "?q=x" est ignorer par "parse_url" | oui |
| "GET /equipements/999" | 404 « Equipement introuvable » | oui |
| "GET /equipements/abc" | 404 aucune route marche avec "abc" | oui |
| "POST /equipements" | 405 sa existe qu'en GET | oui |
| "GET /prets/3/retour" | 405 la route est que en POST | oui |
| "POST /prets/3/retour" (prêt déjà rendu) | la 1ere fois 302 la 2eme 400 « deja ete retourne » | oui la requete est bonne mais le pret est deja rendu |
| "GET /index.php" | 404 "index.php" tourne bien mais "/index.php" est dans aucune route | oui pas de page en ".php" |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour "/pret.sqlite" avec la base dans "public/"** : "<http://localhost:8000/pret.sqlite>" → 200 le navigateur le telecharge. on peut tous lire dedans les noms et les mails aussi
- **Codes obtenus pour "/src/db.php", "/templates/layout.php", "/data/pret.sqlite" avec la base remise dans "data/"** : 404 pour les trois et "/pret.sqlite" aussi. le serveur les voit pas c'est le routeur qui repond
- **Explication du risque** : le serveur donne tel quel les fichiers qui est dans la racine. une base ou un mot de passe dans "public/" peut etre voler juste avec l'adresse
- **Règle d'architecture retenue** : on expose que "public/" avec "index.php" et le css dedans. tous le reste reste dehors

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : tous les parties voir ou j'en suis
- **Essai seul avant le prompt (durée, résultat)** : j'ai fait les parties 1 a 3 seul l'appli marchais
- **Prompt envoyé** : " je suis en train de faire la séance 3, que me reste-t-il à faire "
- **Réponse retenue (résumé)** : la liste de ce qui manque. les "DROP TABLE" apres les "CREATE" "init.php" qui utilise encore "inc/" le "XXX" dans "erreur.php" et les test avec "curl"
- **Réponse rejetée ou modifiée, avec la raison** : je garde mes "echo"
- **Vérification effectuée (documentation, test, relecture du code)** : j'ai relu les fichiers et tester avec "curl"
- **Apprentissage (une phrase, avec vos mots)** : l'ordre compte dans un fichier sql. un "DROP" apres un "CREATE" efface se qu'on vient de faire

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| --- | --- | --- | --- |
| "PHP Warning: Array to string conversion in src/actions.php on line 15" | "echo 'lsite:' . $equipements;" on colle un tableau avec du texte | laisser pour l'instant c'est mon "echo" | mettre "print_r" ou "var_dump" |
| "php init.php" : les "INSERT" échouaient (table inexistante) | les "DROP TABLE" etais apres les "CREATE TABLE" | "DROP" mis en haut de "schema.sql" | toujours effacer avant de creer |
| "Failed to listen on localhost:8765 (reason: Address already in use)" | un autre serveur avais deja le port les test allais chez lui | prendre un autre port | regarder qu'on teste bien son serveur |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B le message de confirmation
- **Démarche suivie** : "session_start()" au debut de "public/index.php". "flash($message)" met le message dans la session avant "rediriger()" apres un pret ou un retour. "lire_flash()" le lit puis fait "unset" donc on le voit une fois. c'est "vue()" qui le donne au layout
- **Résultat** (captures dans "journal/seance-03/captures/") : apres un pret sa redirige vers la fiche avec le message. apres un retour pareil sur la liste. on recharge et il est plus la
- **Limites constatées** : un seul message a la fois le 2eme ecrase le 1er. pas de type erreur ou succes. et si la page d'apres plante le message est perdu dedans

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> c'est un seul fichier "index.php" qui recoit toute les demandes. avant le menu et la connexion etais recopier partout

**2. Pourquoi "public/" est-il le seul dossier exposé par le serveur ?**

> pour que les gens puisse pas prendre la base ou le code

**3. Que contient "$_SERVER['REQUEST_URI']" et comment isole-t-on le chemin ?**

> sa contient le chemin et les parametres genre "/equipements/3?q=x". avec "parse_url" on garde juste le chemin

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 la page existe pas. 405 elle existe mais mauvaise methode

**5. Quel est le rôle de "ob_start()" et "ob_get_clean()" dans la fonction "vue()" ?**

> "ob_start()" garde l'affichage de cote au lieu de l'envoyer. "ob_get_clean()" le recupere dans "$contenu" et vide. apres le layout l'affiche au bon endroit

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> les fonctions sont toute globales. et le sql est melanger dans les actions

---

## 9. Bilan

- **Une notion maintenant claire** : le routeur je comprend comment une adresse arrive a une fonction
- **Une notion encore floue** : les regex sa reste un peu dur
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : "src/router.php" "$action(...array_map('intval', $trouve));"
- **Part du travail assistée par l'IA** (estimation en %) : environ 50%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. les actions sont des fonctions globales rien les range ensemble
  2. le sql est au milieu des actions. la requete des equipements dispo est ecrit 2 fois
  3. la verification du formulaire est melanger avec l'enregistrement
- **Question à poser en début de séance 4** : comment on separe le sql des actions ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| --- | --- | --- | --- | --- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | x |
| Écrire une expression régulière simple | ☐ | ☐ | x | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | x | ☐ |
| Utiliser les fonctions de mise en tampon ("ob_start") | ☐ | ☐ | x | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | x | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] "php init.php" recrée la base et "php -S localhost:8000 -t public" démarre l'application
- [x] Aucun fichier PHP hors de "public/index.php" n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans "journal/seance-03/" du dépôt public
- [x] Captures dans "journal/seance-03/captures/"
- [x] Sources placées dans "seance-03/", commits poussés
- [x] Tag "seance-03" créé et poussé
