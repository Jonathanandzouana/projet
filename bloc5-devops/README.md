# Bloc 5 - DevOps

Mise en prod du projet : tout conteneurise avec Docker Compose + un pipeline
CI sur GitHub Actions.

## Schema

```
            navigateur client
                  |
                  v  :80
          +----------------+
          |  proxy (nginx) |  reverse proxy + borne (bloc 1)
          +-------+--------+
                  |
                  v  :9000 (fastcgi)
          +----------------+
          |  back (PHP-FPM)|  back-office table + API (bloc 2)
          +-------+--------+
                  |
                  v  :3306
          +----------------+
          | bdd (MySQL 8)  |  volume table_data
          +----------------+
```

Reseau Docker dedie : `table_net`. Un seul port expose sur l'hote (80).

## Les routes nginx

- `/`           -> borne (statique)
- `/tuyau/*`    -> back PHP-FPM (API JSON publique)
- `/section/*`  -> back PHP-FPM (rewrite vers `vitrine/`, ecrans staff)

## Securite

- conteneurs en user non-root :
  - back PHP-FPM : `servant` (uid 4100)
  - proxy nginx : `servant` (uid 4101)
- secrets via `.env` (jamais commit, `.gitignore` racine + `.env.example`)
- entetes nginx : X-Frame-Options SAMEORIGIN, X-Content-Type-Options nosniff,
  Referrer-Policy, `server_tokens off`
- healthcheck MySQL + `depends_on: condition: service_healthy`
- la bdd n'est pas exposee sur l'hote

## Compose dev vs compose prod

J'ai fait un `docker-compose.prod.yml` en surcouche du compose de base, a
utiliser en prod derriere un reverse proxy amont (type Caddy + letsencrypt) :

```bash
docker compose -f docker-compose.yml -f docker-compose.prod.yml up -d
```

Differences en prod : pas de port 80 expose directement, `restart: always`
plus agressif, et le `schema.sql` n'est plus monte (la base est censee
deja exister).

## Pipeline CI (`.github/workflows/ci.yml`)

3 jobs (themes resto) :

1. **verifier** : `php -l` sur tout le bloc 2 + verifie `index.html`,
   monte un MySQL en service, charge le schema, verifie les tables et
   compte les 3 comptes seed
2. **cuire** : `docker compose build` des 2 images
3. **servir** : sur tag `v*`, enregistre le SHA dans un artifact (le vrai
   job ssh est en commentaire en attendant un serveur de prod)

## Lancer en local

```bash
cp .env.example .env       # mettre des mdp reels
docker compose up -d --build
docker compose logs -f back
```

Puis :
- borne : http://localhost/
- table : http://localhost/section/

## Variables d'env attendues

| Variable  | Exemple        |
| --------- | -------------- |
| DB_ROOT   | un_root_solide |
| DB_BASE   | wakdo_table    |
| DB_USER   | wakdo          |
| DB_PASSE  | mdp_user       |

## A finir

- vrai job de deploy SSH
- un job rollback
- HTTPS sur la prod (Caddy + letsencrypt)
