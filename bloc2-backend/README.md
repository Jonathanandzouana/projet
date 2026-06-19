# Bloc 2 - Back-office Wakdo (la "table")

Le serveur PHP qui gere :
- l'API JSON consommee par la borne (`/tuyau/carte.php` et `/tuyau/ronde.php`)
- les ecrans staff `/section/*` (cuisine + comptoir)

PHP 8 + PDO MySQL + bcrypt + sessions. POO avec une classe abstraite mere
`Charpente` et 3 entites concretes.

## Architecture du dossier

```
bloc2-backend/
├─ schema.sql          la base : 4 tables + 9 recettes seed + 3 comptes seed
├─ .env.example
├─ charpente/          les classes du modele
│  ├─ Cable.php        singleton PDO + helper req()
│  ├─ Charpente.php    classe mere abstraite (parcourir/reperer/evincer)
│  ├─ Recette.php      un produit de la carte
│  ├─ Ronde.php        une commande client + cycle de pas
│  └─ Servant.php      un compte staff + bcrypt
├─ tuyau/              API JSON publique
│  ├─ carte.php        GET : renvoie la carte
│  └─ ronde.php        POST : enregistre une ronde
├─ vitrine/            pages HTML staff
│  ├─ connexion.php
│  ├─ deconnexion.php
│  ├─ bord.php
│  ├─ cuisine.php
│  └─ comptoir.php
└─ media/
   └─ style-table.css  style des ecrans staff
```

## Le modele

`Charpente` est une classe mere abstraite qui factorise les 2 lectures qu'on
retrouve partout (`parcourir()` et `reperer($id)`) + `evincer()` pour le delete.
La methode `couler()` (le save) reste a chaque enfant parce que les colonnes
changent a chaque fois.

Les 3 entites :
- `Recette` : un produit de la carte + `parFamille()`
- `Ronde` : une commande client + `pourCuisine()` / `pourComptoir()` /
  `suivant($vers)` / `ajouterLigne()`
- `Servant` : un compte staff + `entrer($alias, $mdp)` (avec hash auto au
  `couler()` si le secret est en clair)

## Cycle d'une ronde

```
placee  ->  piano  ->  quai  ->  envoyee
   ^         ^          ^         ^
   |         |          |         |
 borne   cuisine     cuisine   comptoir
          clique      clique    clique
```

Quand la ronde passe a `envoyee` on stamp `bouclee_le = NOW()` dans la meme
requete (le piano c'est la ligne du chef en cuisine, le quai c'est le passe
qui attend qu'on serve).

## Securite

- mots de passe en bcrypt (10 rounds, hash auto au couler() si en clair)
- prepared statements partout (placeholders `?` PDO)
- session avec cookies `httpOnly + sameSite=Lax`
- `session_regenerate_id(true)` apres connexion (anti session fixation)
- controle de poste a chaque ecran (admin / cuisine / comptoir)
- separation routes publiques (`/tuyau/`) et privees (`/section/`)
- creation d'une ronde en transaction (sinon en cas de plantage on aurait
  une ronde vide en base)

## Routes

### API publique
- `GET  /tuyau/carte.php` (option `?famille=burgers`)
- `POST /tuyau/ronde.php` (body JSON `{appel, voie, somme, lignes:[...]}`)

### Ecrans staff (avec session, sur `/section/` en prod)
- `GET  /section/connexion.php` / POST du formulaire
- `GET  /section/deconnexion.php`
- `GET  /section/bord.php`
- `GET  /section/cuisine.php` + POST pour avancer
- `GET  /section/comptoir.php` + POST pour envoyer

## Lancer en local (sans Docker)

```bash
mysql -u root -p < schema.sql
cp .env.example .env       # remplir
php -S localhost:8000 -t .
```

Puis : http://localhost:8000/vitrine/connexion.php

## Comptes de demo

| Alias    | Mot de passe | Poste    |
| -------- | ------------ | -------- |
| admin    | wakdo123     | admin    |
| cuisine  | wakdo123     | cuisine  |
| comptoir | wakdo123     | comptoir |

## A finir si j'ai le temps

- 1 ou 2 tests PHPUnit sur Servant::entrer + Ronde::suivant
- CSRF token sur les forms POST des ecrans
- mieux gerer les codes HTTP renvoyes par l'API
