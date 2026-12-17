# Journal de travail : TD E-commerce FlightPHP, partie 1 (site public)

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL-partie1.md`. La partie 2 aura son propre journal. Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**. Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1\. Identification

| Champ | Valeur |
| :---- | :---- |
| Promotion / groupe | DSP6 |
| Date du TD | 17/12/2026 |
| Dépôt Git (URL) | https://github.com/rabemananjaratanjonomena-blip/ecommerce-20261217.git |
| Branche rendue | `main` |
| Dernier commit rendu (hash) |  |
| Lien vers le dépôt public ou accès donné à l'enseignant | https://github.com/rabemananjaratanjonomena-blip/ecommerce-20261217.git |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
| :---- | :---- | :---- | :---- | :---- | :---- |
| 1 | RABEMANANJARA | Tanjonomena | 5045 | rabemanananjaratanjonomena@gmail.com | rabemananjaratanjonomena-blip |
| 2 | Razafimbelo | Ryan | 4678 | razafimbeloryan@gmail.com | Jypoi921 |

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2\. Répartition des tâches

Une ligne par étape de la partie 1 (étapes 0 à 3). Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
| :---- | :---- | :---- | :---- | :---- | :---- |
| 0 | Installation FlightPHP, layout, header, footer, extraction du CSS (`style.css`), chemins `/assets/images` | E2 | Claude | terminé | structure du dossier, layout, layout 2 |
| 1 | Table `categorie`, menu, bande, vignettes et footer issus de la base | E1 | Claude | terminé | " etape 1 Table categorie, menu, bande, vignettes et footer issus de la base" |
| 2 | Table `produit`, page `/produits` et filtre par catégorie, nouveautés de l'accueil | E2 |  | en cours |  |
| 3 | Fiche produit dynamique (prix, quantité et total), produits similaires |  E1|  Claude| fini |  |


---

## 3\. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
| :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- |
| 17/12/2026 | 9:30 | 10:30 | Ryan RAZAFIMBELO | 0 | Mise en place de FlightPHP, découpage des pages du template en vues, extraction du CSS | `public/assets/css/style.css`, `app/views/layout.php`, `app/views/home.php`, `app/views/produit.php`, `app/views/fiche.php`, `app/views/partials/header.php`, `app/views/partials/footer.php`, | `structure du dossier`, `layout`, `layout 2` | OK |
|  17/12/2026 | 10:00 | 10:55 | Rabemananjara Tanjonomena | 1 | Création de `categorie`, fonction `liste_categories()`, menu et vignettes de l'accueil en boucle | `sql/schema.sql`, `app/models/categorie.php`, `app/views/partials/header.php`, `app/views/home.php` | etape 1 Table categorie, menu, bande, vignettes et footer issus de la base" | OK |
|  17/12/2026 | 11:00 |  | Rabemananjara Tanjonomena | 3 | Fiche produit dynamique (prix, quantité et total), produits similaires| Etape 3 | OK |
|  |  |  |  |  |  |  |  |  |
|  |  |  |  |  |  |  |  |  |

---

## 4\. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :** 17/12/2026 9:50
- **Auteur :** Ryan RAZAFIMBELO  
- **Outil et modèle :** Claude Sonnet  
- **Étape concernée :**  0
- **Objectif visé :** acclereration de la creation de la structure

**Prompt envoyé :**

```
etape 0, petit a petit
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> il a commencé par me donner la liste des taches à faire.

**Utilisation de la réponse :** `utilisée après modification`

- **Modifications faites par l'étudiant et raison :** il y a eu des conflits sur l'ecriture des codes. Claude n'avait pas le contexte excate de l'exercice. 
- **Vérification :** comment la réponse a été testée (exécution, comparaison avec la page correspondante de `template/version-A` dans le navigateur, lecture du code)  
- **Fichier(s) et commit concernés :**  `structure du dossier`
- **Explication personnelle :** expliquer en 2 phrases le fonctionnement du code obtenu, avec les mots de l'étudiant
- **Explication personnelle :** liaison et creation du fonctinement de la page d'accueil avec la page des produits pour le transformer en framework.

### Prompt n° 2

- **Date et heure :** 17/12/2026, 10h30
- **Auteur :** Rabemananjara Tanjonomena ETU5045
- **Outil et modèle :** Claude (Anthropic), Claude Sonnet 5.5
- **Étape concernée :** Étape 1 : table catégorie
- **Objectif visé :** vérifier l'écriture du chemin d'une image dans la base

**Prompt envoyé :**

```
le chemin des photos c'est comme sa /home/rabemananjara/Documents/JavaScript/eval/ecommerce-20261217/ecommerce/public/assets/images/kid-01.jpg

est ce que je le colle comme sa dans la bases ?
```

**Réponse de l'IA (résumé) :**

> La base ne doit contenir que le nom du fichier (kid-01.jpg). La vue ajoute /assets/images/ devant, et le serveur est lancé avec php -S localhost:8000 -t public pour que public/ soit la racine du site.

**Utilisation de la réponse :**

- **Modifications faites par l'étudiant et raison :** aucune
- **Vérification :** test avec le chemin complet /home/.../kid-01.jpg : la photo ne s'affiche pas
- **Fichier(s) et commit concernés :** sql/schema.sql, data/shop.db ; commit [identifiant]
- **Explication personnelle :** j'ai cru qu'il fallait mettre le chemin complet de mon ordinateur. Or le navigateur cherche les images à partir du dossier public/, donc ce chemin ne marche pas.

### Prompt n° 3

- **Date et heure :** 17/12/2026, 11h46
- **Auteur :** Rabemananjara Tanjonomena ETU5045
- **Outil et modèle :** Claude (Anthropic), Claude Sonnet 5.5
- **Étape concernée :** Étape 3 : fiche produit
- **Objectif visé :** comprendre pourquoi la fiche produit ne s'affiche pas

**Prompt envoyé :**

```
sa redirige vers une page mais quand je vais dans produits et je clique sur un produuit sa me fais sa en url[Thu Dec 17 11:46:04 2026] 127.0.0.1:47020 [500]: GET /produit/4

mais rien n'est affiché pourquoi?
```

**Réponse de l'IA (résumé) :**

> L'erreur 500 signifie que PHP a planté. Il faut afficher les erreurs dans index.php (display_errors, flight.handle_errors), puis vérifier que fiche.php n'est pas vide et regarder les colonnes de la table produit.

**Utilisation de la réponse :**

- **Modifications faites par l'étudiant et raison :** je me suis souvenus que mon collègue as fait une  bases produit.sq.l
- **Vérification :** la fiche s'affiche ensuite avec le nom et le prix, mais sans les images. 
- **Fichier(s) et commit concernés :** public/index.php, app/views/fiche.php ; commit [identifiant]
- **Explication personnelle :** 

### Prompt n° 3

- **Date et heure :** 17/12/2026 11:03 
- **Auteur :**  Ryan RZAFIMBELO
- **Outil et modèle :**  Claude Sonet
- **Étape concernée :**  2
- **Objectif visé :** amelioration visuel des categories, et affichage des produits

**Prompt envoyé :**

```
passons directement a l'etape 2, notifies moi si l'etape 1 et 2 sont independantes puisque je ne m'occupe pas de l'etape 1
```

**Réponse de l'IA (résumé) :**

> il m'a d'abord demandé si j'ai deja creer la table pour le produit, puis nous avons continué question par question.

**Utilisation de la réponse :**

- **Modifications faites par l'étudiant et raison :**  dans  les fonctions il m'a donne des colonnes en trop. je lui ai montré la creation de la table.
- **Vérification :** il a pu m'aider sur les fonctions de maniere correcte. 
- **Fichier(s) et commit concernés :**  produits.php, produit.php, , produit.sql, home.php, index.php, style.css; `etape 2 fait`
- **Explication personnelle :** nous avons cree les fonctions necessaires pour que la page produit marche.(`tous_les_produits()`, `produits_par_categorie()`, `nom_categorie()`, `derniers_produits()` )

### Prompt n° 4

- **Date et heure :** 17/12/2026, 11h46
- **Auteur :** Rabemananjara Tanjonomena ETU5045
- **Outil et modèle :** Claude (Anthropic), Claude Sonnet 5.5
- **Étape concernée :** Étape 3 : fiche produit
- **Objectif visé :** comprendre pourquoi la fiche produit ne s'affiche pas

**Prompt envoyé :**

```
sa redirige vers une page mais quand je vais dans produits et je clique sur un produuit sa me fais sa en url[Thu Dec 17 11:46:04 2026] 127.0.0.1:47020 [500]: GET /produit/4

mais rien n'est affiché pourquoi?
```

**Réponse de l'IA (résumé) :**

> L'erreur 500 signifie que PHP a planté. Il faut afficher les erreurs dans index.php (display_errors, flight.handle_errors), puis vérifier que fiche.php n'est pas vide et regarder les colonnes de la table produit.

**Utilisation de la réponse :**

- **Modifications faites par l'étudiant et raison :** je me suis souvenus que mon collègue as fait une  bases produit.sq.l
- **Vérification :** la fiche s'affiche ensuite avec le nom et le prix, mais sans les images. 
- **Fichier(s) et commit concernés :** public/index.php, app/views/fiche.php ; commit [identifiant]
- **Explication personnelle :**

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
| :---- | :---- | :---- | :---- | :---- |
| 1 | E2 | 0 | modifiée | structure du dossier |
| 2 | E1 | 1 | telle quelle |  |
| 3| E1 | 3 | rejetée | affichage page produit unique |
| 3 | E2 | 2 | modifiée | etape 2 fait |
| 4 | E1 | 3 | rejetée | affichage page produit unique |

---

## 5\. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
| :---- | :---- | :---- | :---- | :---- | :---- | :---- |
| 17/12/2026 | E2 | 0 | PS D:\vs\S3\web\TD-partie-1\dev\ecommerce-20261217\ecommerce> git push origin main To https://github.com/rabemananjaratanjonomena-blip/ecommerce-20261217.git ! [rejected]main -> main (fetch first) error: failed to push some refs to 'https://github.com/rabemananjaratanjonomena blip/ecommerce-20261217.git' hint: Updates were rejected because the remote contains work that you do not hint: have locally. This is usually caused by another repository pushing to hint: the same ref. If you want to integrate the remote changes, use hint: 'git pull' before pushing again. hint: See the 'Note about fast-forwards' in 'git push --help' for details. | conflit git pull et git push |  git rebase --continue, git -c core.editor=true rebase --continue | Gemini |

---

## 6\. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```
git shortlog -sne --all
```

&nbsp;

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
| :---- | :---- | :---- | :---- |
|  E1|  |  |  |
|  |  |  |  |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
| :---- | :---- | :---- |
| Pourquoi les chemins `assets/images/...` du template ont-ils été remplacés par `/assets/images/...` ? | Sans /, le chemin part de l'adresse de la page : sur /produit/3, le navigateur chercherait /produit/assets/images/..., qui n'existe pas. Avec /, il part toujours de la racine du site (public/). | c'est une  question de racine, si il n'y a pas de racine le chemin n'est pas relatif  |
| Pourquoi les styles écrits en ligne dans les pages du template ont-ils été regroupés dans `style.css` avec des variables CSS ? | Pour ne pas répéter les mêmes styles dans chaque vue, et rendre le code plus lisible. Avec les variables, on change une couleur à un seul endroit. | comme ca il n'est pas obligé d'ecrire une nouvelle fois tous les styles si on veut creer de nouvelles pages. c'est une question d'opptimisation.|
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | La valeur est envoyée séparément du SQL : elle ne peut pas être interprétée comme une commande. Cela protège contre l'injection SQL. | Avec la concaténation, une saisie comme 1 OR 1=1 modifie la requête et permet une injection SQ |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | La fiche produit : la page plantait (erreur 500), puis les images ne s'affichaient pas, car la base de mon collègue utilisait la colonne photo avec le chemin assets/images/..., alors que mon code attendait image avec le nom seul. | la creation des views, c'etait compliqué de le relier aux models, de plus ecrire cette partie m'a fait perdre du temps |

---

## 7\. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
| :---- | :---- | :---- |
| 0 | oui |  |
| 1 | oui |  |
| 2 | oui |  |
| 3 | oui |  |

---

## 8\. Liste de contrôle avant rendu

- [x] Le dépôt est accessible à l'enseignant (public ou accès accordé)  
- [x] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1\)  
- [x] Tous les membres ont des commits à leur nom  
- [ ] Les messages de commit suivent le format `[etape-N] description courte`  
- [x] Le fichier `sql/schema.sql` crée la base et insère des données de test (catégories et produits)  
- [x] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`  
- [x] Les pages d'accueil, de liste et de fiche sont fidèles à `index.html`, `products.html` et `single-product.html` (couleurs, polices, images)  
- [ ] Les chemins des images et des feuilles CSS commencent par `/`et les styles sont dans `public/assets/css/`  
- [] Les sections 2, 3, 4 et 6 sont remplies  
- [x] Chaque prompt IA figure dans la section 4, avec son auteur  
- [x] Les lignes d'exemple ont été supprimées