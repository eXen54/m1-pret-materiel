# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
| --- | --- |
| **Numéro ETU** | ETU003231 |
| **Nom et prénom** | TSARATSIRY Nekena Juliano Gabri |
| **Date** | 22-12-2026 |
| **Durée réelle** | |
| **Dépôt public** | <https://github.com/eXen54/m1-pret-materiel.git> |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Ubuntu 26.04, PHP 8.5.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| --- | --- | --- | --- | --- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | x | ☐ |
| Connexion et requêtes avec PDO | ☐ | x | ☐ | ☐ |
| Requêtes préparées | ☐ | x | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | x | ☐ |
| Échappement et failles XSS | x | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| --- | --- | --- | --- | --- |
| 18:48 | 1 | schema.sql, db.php, init.php | $pdo n'existait pas | bonne liaisons de fichier |
| 19:07 | 2 | liste.php | ; oublié, table introuvable | reinteration |
| 19:15 | 3 | formulaire.php enregistre un prêt | pas trop | rien |
| 19:20 | 4 | detail.php et l'historique | syntaxe php | fix des syntaxes |
| | 5 | | | |
| | 6 | | | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : relancer init ajoute des equipements. ERRMODE_EXCEPTION fait que le script s'arrete avec un message d'erreur. car init le recrée

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : <?= ... ?> est le raccourci de <?php echo ... ?>. (int) force un nombre et id dans notre cas l'est

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : rien, non

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : non réalisé

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : non, non

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
| --- | --- | --- |
| Formulaire vide | Le navigateur empêche grace aux champs obligatoire | oui |
| E-mail invalide | Le navigateur refuse l'e-mail au format non conforme | oui |
| Retour antérieur à la sortie | Le formulaire n'enregistre pas | oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Le prêt est ajouté dans la base de données et l'état de l'équipement passe à « Prêté » | oui |
| Actualisation (F5) après enregistrement | ne renvoie pas | oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Le formulaire ne propose normalement que les équipements disponibles | oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $requete = $pdo->query("SELECT * FROM equipements WHERE reference = '$reference'");
- **Recherche normale** (valeur saisie et résultat) :Valeur saisie : VP-001
Résultat : l'équipement correspondant à cette référence est affiché.
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
requete obtenue :

SELECT * FROM equipements WHERE reference = '' OR '1'='1'

resultat attendu : tous les équipements sont la, car la condition '1'='1' est toujours vraie.

explication : la concaténation permet à la valeur saisie d'être interprétée comme une partie de la requête SQL. Un utilisateur peut donc modifier la condition de recherche.

- **Correction appliquée** (copiez la ligne de code) : $requete = $pdo->prepare("SELECT * FROM equipements WHERE reference = ?");
$requete->execute([$reference]);
- **Résultat après correction** : La valeur saisie est considérer comme une simple donnée et la recherche ne retourne aucun equipment correspondant à cette chaine

### Expérience B : faille XSS

- **Ligne de code sans échappement** : <td><?= $pret['emprunteur'] ?></td>
- **Valeur enregistrée** : <script>alert('Test XSS')</script>
- **Comportement observé dans la page** : Sans protection, le navigateur interprète la balise <script> et affiche une fenêtre d'alerte car elle nest pas différencier
- **Explication** :Les données enregistrées sont affichées directement dans la page htlm. Le navigateur interprète celle la comme le contenu du code html ou js

- **Correction appliquée et résultat** : <td><?= htmlspecialchars($pret['emprunteur'], ENT_QUOTES, 'UTF-8') ?></td>

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : requete sql et premiere connexion
- **Essai seul avant le prompt** (durée, résultat) : 30min, je ne savais plus comment utliser le pdo
- **Prompt envoyé** : donne moi un exemple de connexion entre db, init et index
- **Réponse retenue** (résumé) : il m'as donnée le bon exemple, qui etais simple enfaite
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : tuto youtube et lecture du code
- **Apprentissage** (une phrase, avec vos mots) : la syntaxe et l'utilisation change de language en language et projet par projet, il est normal que je cherche de l'aide

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| initialisation de la premiere connexion | je me souvenais plus de comment utilsier pdo et certaines syntaxes | demande ia apres 30 min | apprendre avant de coder a froid |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

>

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

>

**3. Rôle de `htmlspecialchars`, et faille évitée**

>

**4. Pourquoi rediriger après un POST réussi ?**

>

**5. Différence entre `include` et `require`**

>

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

>

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| --- | --- | --- | --- | --- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
