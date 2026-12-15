# Journal de travail : TD E-commerce FlightPHP

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ                                                   | Valeur                                  |
| ------------------------------------------------------- | --------------------------------------- |
| Promotion / groupe                                      | 19A                                     |
| Date du TD                                              | 15/12/2026                              |
| Dépôt Git (URL)                                         | https://github.com/mitoky/ecommerce.git |
| Branche rendue                                          | `main`                                  |
| Dernier commit rendu (hash)                             |                                         |
| Lien vers le dépôt public ou accès donné à l'enseignant |                                         |

### Membres du groupe

| N°  | Nom              | Prénom       | Numéro d'étudiant | E-mail                           | Identifiant Git (pseudo et e-mail des commits) |
| --- | ---------------- | ------------ | ----------------- | -------------------------------- | ---------------------------------------------- |
| 1   | RAZANAKOLONA     | Kevin Jastel | 5043              | kevinjastel01@gmail.com          | kevinjastel                                    |
| 2   | RANDRIAMIHARISOA | Mitoky       | 4669              | mitokyrandriamiharisoa@gmail.com | mitoky                                         |

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape du sujet. Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche                                                             | Responsable principal     | Aide apportée par                      | Statut  | Commits (hash courts)                                         |
| ----- | ----------------------------------------------------------------- | ------------------------- | -------------------------------------- | ------- | ------------------------------------------------------------- |
| 0     | Installation FlightPHP, layout, header, footer, chemins `/assets` | Kevin Jastel RAZANAKOLONA | Mitoky RANDRIAMIHARISOA                | terminé | 479f897, 298863a, 4acbf0b, 4a38974                            |
| 1     | Table `categorie`, menu issu de la base                           | Mitoky RANDRIAMIHARISOA   | Kevin Jastel RAZANAKOLONA, IA (Claude) | terminé | 7f06222 (menu et pied de page lus dans la base : à committer) |
| 2     | Table `produit`, liste des produits d'une catégorie               | Mitoky RANDRIAMIHARISOA   | Kevin Jastel RAZANAKOLONA, IA (Claude) | terminé | 7f06222                                                       |
| 3     | Fiche produit                                                     |                           |                                        |         |                                                               |
| 4     | Backoffice : ajout et liste                                       |                           |                                        |         |                                                               |
| 5     | Backoffice : modification                                         |                           |                                        |         |                                                               |
| 6     | Backoffice : suppression, photos multiples                        |                           |                                        |         |                                                               |
| 7     | CRUD catégorie, validations                                       |                           |                                        |         |                                                               |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date       | Début | Fin   | Auteur                    | Étape   | Travail réalisé                                                                                                                                                                                                                                                                              | Fichiers touchés                                                                                                                                                                                                                                      | Commit(s)                          | Résultat (OK, partiel, bloqué)         |
| ---------- | ----- | ----- | ------------------------- | ------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------- | -------------------------------------- |
| 15/12/2026 | 15:12 | 15:24 | Mitoky RANDRIAMIHARISOA   | 0       | Dépôt de base : récupération du template Hexashop (`index.html`, `products.html`, `single-product.html`)                                                                                                                                                                                     | `public/index.html`, `public/products.html`, `public/single-product.html`                                                                                                                                                                             | 573ed88, 0c5ac6a, f1c8042          | OK                                     |
| 15/12/2026 | 15:32 | 15:51 | Kevin Jastel RAZANAKOLONA | 0       | Installation de FlightPHP, `public/index.php` (route `/`), `home.php`, copie de `assets/` dans `public/assets/`, création de `partials/header.php`                                                                                                                                           | `public/index.php`, `app/views/home.php`, `public/assets/`, `app/views/partials/header.php`                                                                                                                                                           | 479f897, 298863a, 4acbf0b, 4a38974 | OK                                     |
| 15/12/2026 | 16:02 | 16:02 | Mitoky RANDRIAMIHARISOA   | 1, 2    | Tables `categories` et `produits` avec données de test, modèles `categorie.php` et `produit.php`, vues `produits.php`, `carte_produit.php`, `404.php`, route `/produits?categorie=` avec pagination (cette version contenait aussi les étapes 3 à 7, retirées ensuite)                       | `sql/schema.sql`, `app/models/categorie.php`, `app/models/produit.php`, `app/views/produits.php`, `app/views/partials/carte_produit.php`, `app/views/404.php`                                                                                         | 7f06222                            | OK                                     |
| 15/12/2026 | 16:40 | 16:40 | Kevin Jastel RAZANAKOLONA |         | Suppression du `README.md`                                                                                                                                                                                                                                                                   | `README.md`                                                                                                                                                                                                                                           | 632f522                            | OK                                     |
| 15/12/2026 | 16:40 | 16:40 | Mitoky RANDRIAMIHARISOA   |         | Ajout du fichier `JOURNAL-DE-TRAVAIL.md` vierge                                                                                                                                                                                                                                              | `JOURNAL-DE-TRAVAIL.md`                                                                                                                                                                                                                               | aa80f54                            | OK                                     |
|            |       |       |                           | 0, 1, 2 | Projet ramené aux étapes 0 à 2 : retrait de la fiche produit, du backoffice, du login, de l'upload et de la table `admins`. Menu et pied de page maintenant générés depuis la table `categories`. Cartes produit sans lien vers la fiche. Reconstruction de `data/shop.db`. Journal complété | `public/index.php`, `app/models/*.php`, `app/views/partials/header.php`, `footer.php`, `carte_produit.php`, `sql/schema.sql`, `data/shop.db`, `JOURNAL-DE-TRAVAIL.md` ; supprimés : `app/views/fiche.php`, `app/views/admin/`, `app/models/admin.php` | à committer                        | partiel (non testé dans le navigateur) |


---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :** 15/12/2026
- **Auteur :** Kevin
- **Outil et modèle :** Claude 
- **Étape concernée :** Le structure
- **Objectif visé :** Pour nous aide a bien contruire les fichier et tous

**Prompt envoyé :**

```text
Est ce que tu peux me dire les truc a faire dans cette pdf
```



**Réponse de l'IA (résumé en 2 à 5 lignes) :**
```
L'IA nous donne les structures demandees et les truc qu'on doit copie dans le .zip que Mr nous avais donne
```


**Utilisation de la réponse :** `utilisée telle quelle` (questions de cadrage, pas de code)

- **Modifications faites par l'étudiant et raison :** aucune
- **Vérification :** sans objet
- **Fichier(s) et commit concernés :** aucun
- **Explication personnelle :** (à compléter par l'étudiant)

### Prompt n° 2

- **Date et heure :** 15/12/2026, (16h 20)
- **Auteur :** Kevin
- **Outil et modèle :** Claude Sonnet 
- **Étape concernée :** 2
- **Objectif visé :** Faire réduire le projet et compléter le journal jusqu'à l'étape 2.

**Prompt envoyé :**

```text
La structure du base de donnes
```

**Réponse de l'IA (résumé) :**

> Juste le strucure et les types et touts

**Utilisation de la réponse :** `utilisée telle quelle` (à confirmer après test)

- **Modifications faites par l'étudiant et raison :** (à compléter)
- **Vérification :** code relu ; l'IA n'avait pas PHP et n'a pas pu lancer le site. Test à faire : `composer install`, puis `php -S localhost:8000 -t public`, et vérifier `/`, `/produits`, `/produits?categorie=homme`, `femme`, `enfant`, et une URL inconnue (404)
- **Fichier(s) et commit concernés :** `public/index.php`, `app/models/`, `app/views/`, `sql/schema.sql`, `data/shop.db`, `JOURNAL-DE-TRAVAIL.md` ; commit à faire
- **Explication personnelle :** (à compléter par l'étudiant)

### Récapitulatif des prompts

| N°  | Auteur | Étape   | Utilisation (telle quelle, modifiée, rejetée) | Commit      |
| --- | ------ | ------- | --------------------------------------------- | ----------- |
| 1   | Mitoky | 0, 1, 2 | telle quelle                                  | aucun       |
| 2   | Mitoky | 0, 1, 2 | modifiee                                      | à committer |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| | | | | | | |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| | | | |
| | | | |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ? | | |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | | |
| Pourquoi la suppression d'un produit passe-t-elle par POST et non par un lien simple ? | | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | | |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | oui | À vérifier dans le navigateur |
| 1 | oui | Le menu et le pied de page lisent la table `categories` ; à vérifier dans le navigateur |
| 2 | oui | Liste par catégorie avec pagination (6 par page) ; à vérifier dans le navigateur |
| 3 | non | Hors périmètre, retiré volontairement |
| 4 | non | Hors périmètre, retiré volontairement |
| 5 | non | Hors périmètre, retiré volontairement |
| 6 | non | Hors périmètre, retiré volontairement |
| 7 | non | Hors périmètre, retiré volontairement |

---

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [ ] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [ ] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [ ] Le fichier `sql/schema.sql` crée la base et insère des données de test
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [ ] Chaque prompt IA figure dans la section 4, avec son auteur
- [ ] Les lignes d'exemple ont été supprimées

