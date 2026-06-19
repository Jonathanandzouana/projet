# Bloc 1 - Borne client

L'interface tactile pour les clients. HTML + CSS + JS vanilla, avec
**SweetAlert2** pour les feedbacks visuels (via CDN). Catalogue dans `data/`.

## Parcours

1. accueil : sur place ou a emporter
2. ecran principal : rubriques en haut, grille au centre, plateau en bas
3. si "menus" : fenetre de composition (burger + accompagnement + boisson +
   sauce facultative, option grande taille +0,50 €)
4. sinon : ajout direct au plateau
5. plateau modifiable
6. validation : saisie d'un numero (1 a 999)
7. ticket : numero, mode, detail, total, attente

## Organisation

```
bloc1-frontend/
├─ index.html      tous les ecrans + meta OG + favicon SVG
├─ css/style.css   le style (palette terre/sienne/sable/ardoise, DM Sans)
├─ js/app.js       toute la logique
└─ data/
   ├─ categories.json
   ├─ produits.json
   ├─ favicon.svg
   └─ images/      les visuels
```

## Lien avec le bloc 2

La borne envoie un POST JSON sur `/tuyau/ronde.php` (l'API publique du bloc 2).
Si l'API n'est pas joignable (test sans bdd) le ticket s'affiche quand meme.

## Lancer en local (sans bloc 2)

```bash
python -m http.server 8080
```

Puis : http://localhost:8080/
