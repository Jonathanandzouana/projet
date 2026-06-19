# Wakdo - projet de fin de formation

Mon projet pour la certif : une borne tactile de commande pour le fast-food
Wakdo, plus un back-office en PHP (la "table") pour l'equipe cuisine et
comptoir. Conteneurise avec Docker pour la prod.

## Decoupage

3 blocs :

- **`bloc1-frontend/`** : borne client (HTML + CSS + JS vanilla)
- **`bloc2-backend/`** : back-office PHP POO (PDO + bcrypt + sessions)
- **`bloc5-devops/`** : Docker Compose + pipeline GitHub Actions

Chaque bloc a son propre README.

## Identite

- police : **DM Sans**
- palette : terre `#b04a2c`, sienne `#d6976a`, sable `#f1e8d6`, ardoise `#2c2a26`

## Pour tout lancer (Docker)

En local :
```bash
cd bloc5-devops
cp .env.example .env       # mettre des vrais mots de passe
docker compose up -d --build
```

En prod (surcouche) :
```bash
docker compose -f docker-compose.yml -f docker-compose.prod.yml up -d
```

Puis :
- borne : http://localhost/
- back-office table : http://localhost/section/

Au premier `up` la base est creee depuis `bloc2-backend/schema.sql` (3 comptes
seed deja hashes en bcrypt).

## Comptes de demo

Mot de passe commun : `wakdo123`

- `admin` - acces a tout
- `cuisine` - ecran cuisine uniquement
- `comptoir` - ecran comptoir uniquement

## Notes perso (a reprendre)

L'ensemble tourne mais j'ai 2-3 points a reprendre avant l'oral :
- cote API, je veux mieux gerer les en-tetes de requete et les codes de
  reponse (j'ai mis 201 sur la creation mais je voudrais valider c'est
  bien la bonne norme)
- une requete que je veux revoir pour bien sentir si elle est preparee
  comme les autres (point de POO ou je me melange parfois)

Le reste (la borne, Docker, les sessions) me parait propre.
