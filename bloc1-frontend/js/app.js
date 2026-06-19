// Borne Wakdo - pilotage de l'ecran client
// Jonathan

const ROUTE_RONDE = '/tuyau/ronde.php';

let rubriques = [];
let carte = {};
let rubriqueCourante = 'menus';
let plateau = [];
let modeService = '';
let menuEnCompose = null;
let selection = { accompagnement: null, boisson: null, sauce: null };

document.addEventListener('DOMContentLoaded', () => {
    chargerRubriques();
    chargerCarte();
    poserVeille();
});

// Petit utilitaire de message : on essaie SweetAlert,
// sinon on retombe sur l'avis HTML déjà présent dans la modale.
function signaler(texte, genre) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            text: texte,
            icon: genre === 'souci' ? 'warning' : 'success',
            confirmButtonColor: '#3f7d5c',
            timer: 2400,
            showConfirmButton: false,
            toast: true,
            position: 'top'
        });
    } else {
        const avis = document.getElementById('avisNumero');
        if (avis) { avis.textContent = texte; avis.hidden = false; }
    }
}

// Validation en direct du champ numéro : on regarde à chaque touche
// et au flou pour donner un retour sans attendre l'envoi.
function poserVeille() {
    const champ = document.getElementById('champNumero');
    const avis = document.getElementById('avisNumero');
    if (!champ || !avis) return;

    const inspecter = () => {
        const valeur = parseInt(champ.value, 10);
        const ok = Number.isInteger(valeur) && valeur >= 1 && valeur <= 999;
        if (champ.value === '') {
            avis.hidden = true;
            champ.classList.remove('saisie-fausse');
            return ok;
        }
        if (!ok) {
            avis.hidden = false;
            avis.textContent = 'Indiquez un numéro compris entre 1 et 999.';
            champ.classList.add('saisie-fausse');
        } else {
            avis.hidden = true;
            champ.classList.remove('saisie-fausse');
        }
        return ok;
    };

    champ.addEventListener('input', inspecter);
    champ.addEventListener('blur', inspecter);
}

function chargerRubriques() {
    fetch('data/categories.json')
        .then(reponse => reponse.json())
        .then(donnees => { rubriques = donnees; })
        .catch(() => { rubriques = []; });
}

function chargerCarte() {
    fetch('data/produits.json')
        .then(reponse => reponse.json())
        .then(donnees => { carte = donnees; })
        .catch(() => { carte = {}; });
}

window.demarrer = function (mode) {
    modeService = mode;
    document.getElementById('seuil').hidden = true;
    document.getElementById('entete').hidden = false;
    document.getElementById('rubriques').hidden = false;
    document.getElementById('rayon').hidden = false;
    document.getElementById('enteteMode').textContent = mode === 'sur_place' ? '🍽️ Sur place' : '🥡 À emporter';
    dessinerRubriques();
    dessinerRayon('menus');
};

function dessinerRubriques() {
    const nav = document.getElementById('rubriques');
    nav.innerHTML = '';
    rubriques.forEach(rub => {
        const bouton = document.createElement('button');
        bouton.className = rub.title === rubriqueCourante ? 'rubrique active' : 'rubrique';
        bouton.innerHTML = `<img src="data/images${rub.image}" alt="" onerror="this.style.display='none'"><span>${capitale(rub.title)}</span>`;
        bouton.addEventListener('click', () => dessinerRayon(rub.title));
        nav.appendChild(bouton);
    });
}

function dessinerRayon(cle) {
    rubriqueCourante = cle;
    dessinerRubriques();
    document.getElementById('rayonTitre').textContent = capitale(cle);
    const grille = document.getElementById('grille');
    grille.innerHTML = '';
    const liste = carte[cle] || [];
    liste.forEach(prod => grille.appendChild(fabriquerCarte(prod, cle)));
}

function fabriquerCarte(prod, cle) {
    const carteEl = document.createElement('article');
    carteEl.className = 'carte';
    carteEl.innerHTML = `
        <div class="carte-vignette">
            <img src="data/images${prod.image}" alt="${prod.nom}" onerror="this.style.opacity='0'">
        </div>
        <div class="carte-bas">
            <p class="carte-nom">${prod.nom}</p>
            <p class="carte-prix">${prod.prix.toFixed(2)} €</p>
        </div>`;
    const action = document.createElement('button');
    action.className = 'carte-action';
    if (cle === 'menus') {
        action.textContent = 'Composer';
        action.addEventListener('click', () => ouvrirCompose(prod));
    } else {
        action.textContent = 'Ajouter';
        action.addEventListener('click', () => ajouterSimple(prod));
    }
    carteEl.querySelector('.carte-bas').appendChild(action);
    return carteEl;
}

function ajouterSimple(prod) {
    plateau.push({ libelle: prod.nom, prix: prod.prix, quantite: 1 });
    rafraichirPlateau();
    ouvrirPlateau();
}

function ouvrirCompose(menu) {
    menuEnCompose = menu;
    selection = { accompagnement: null, boisson: null, sauce: null };
    document.getElementById('composeTitre').textContent = menu.nom;
    const corps = document.getElementById('composeCorps');
    corps.innerHTML = '';
    corps.appendChild(groupeCompose('accompagnement', 'Accompagnement', carte.frites || []));
    corps.appendChild(groupeCompose('boisson', 'Boisson', carte.boissons || []));
    corps.appendChild(groupeCompose('sauce', 'Sauce', carte.sauces || []));
    document.getElementById('voileCompose').hidden = false;
}

function groupeCompose(type, titre, liste) {
    const bloc = document.createElement('div');
    bloc.className = 'compose-groupe';
    bloc.innerHTML = `<h3>${titre}</h3>`;
    liste.forEach(p => {
        const choix = document.createElement('span');
        choix.className = 'compose-choix';
        const supplement = grandeTaille(p.nom) ? ' (+0,50 €)' : '';
        choix.textContent = `${p.nom}${supplement}`;
        choix.addEventListener('click', () => {
            bloc.querySelectorAll('.compose-choix').forEach(c => c.classList.remove('retenu'));
            choix.classList.add('retenu');
            selection[type] = p;
        });
        bloc.appendChild(choix);
    });
    return bloc;
}

// Une grande taille d'accompagnement ajoute 0,50 € au menu.
function grandeTaille(nom) {
    return /grande/i.test(nom);
}

window.validerCompose = function () {
    if (!selection.accompagnement || !selection.boisson) {
        alert('Sélectionnez au moins un accompagnement et une boisson.');
        return;
    }
    let prix = menuEnCompose.prix;
    if (grandeTaille(selection.accompagnement.nom)) prix += 0.50;
    if (selection.sauce) prix += selection.sauce.prix;
    const morceaux = [selection.accompagnement.nom, selection.boisson.nom];
    if (selection.sauce) morceaux.push(selection.sauce.nom);
    const libelle = `${menuEnCompose.nom} (${morceaux.join(', ')})`;
    plateau.push({ libelle: libelle, prix: prix, quantite: 1 });
    rafraichirPlateau();
    fermerCompose();
    ouvrirPlateau();
};

window.fermerCompose = function () { document.getElementById('voileCompose').hidden = true; };

function rafraichirPlateau() {
    const liste = document.getElementById('panneauListe');
    liste.innerHTML = '';
    plateau.forEach((ligne, index) => {
        const li = document.createElement('li');
        li.innerHTML = `<span>${ligne.libelle}</span>
            <span>${(ligne.prix * ligne.quantite).toFixed(2)} €
            <button class="ligne-retrait" onclick="retirerLigne(${index})">×</button></span>`;
        liste.appendChild(li);
    });
    document.getElementById('panneauTotal').textContent = totalPlateau().toFixed(2);
    document.getElementById('compteur').textContent = plateau.length;
}

window.retirerLigne = function (index) { plateau.splice(index, 1); rafraichirPlateau(); };

function totalPlateau() {
    return plateau.reduce((somme, ligne) => somme + ligne.prix * ligne.quantite, 0);
}

window.ouvrirPlateau = function () { document.getElementById('voilePlateau').hidden = false; };
window.fermerPlateau = function () { document.getElementById('voilePlateau').hidden = true; };

window.ouvrirControle = function () {
    if (plateau.length === 0) { alert('Votre plateau est vide.'); return; }
    document.getElementById('voilePlateau').hidden = true;
    document.getElementById('voileControle').hidden = false;
};
window.fermerControle = function () { document.getElementById('voileControle').hidden = true; };

window.transmettreCommande = function () {
    const champ = document.getElementById('champNumero');
    const numero = parseInt(champ.value, 10);
    if (!Number.isInteger(numero) || numero < 1 || numero > 999) {
        document.getElementById('avisNumero').hidden = false;
        signaler('Indiquez un numéro compris entre 1 et 999.', 'souci');
        champ.focus();
        return;
    }
    document.getElementById('avisNumero').hidden = true;

    const total = totalPlateau();
    const charge = {
        appel: numero,
        voie: modeService === 'emporter' ? 'emporter' : 'sur_place',
        somme: total,
        lignes: plateau.map(l => ({ nom: l.libelle, cout: l.prix, quantite: l.quantite }))
    };

    fetch(ROUTE_RONDE, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(charge)
    })
    .then(reponse => {
        if (!reponse.ok) throw new Error('reponse ' + reponse.status);
        return reponse.json();
    })
    .then(() => {
        signaler('Commande transmise.', 'bien');
        afficherTicket(numero, total);
    })
    .catch(() => {
        signaler('Pas de réseau, le ticket reste affiché.', 'souci');
        afficherTicket(numero, total);
    });
};

function afficherTicket(numero, total) {
    document.getElementById('voileControle').hidden = true;
    document.getElementById('ticketNumero').textContent = numero;
    document.getElementById('ticketMode').textContent = modeService === 'sur_place' ? '🍽️ Sur place' : '🥡 À emporter';
    const liste = document.getElementById('ticketLignes');
    liste.innerHTML = '';
    plateau.forEach(ligne => {
        const li = document.createElement('li');
        li.textContent = `${ligne.libelle} × ${ligne.quantite}`;
        liste.appendChild(li);
    });
    document.getElementById('ticketTotal').textContent = `Total : ${total.toFixed(2)} €`;
    const attente = Math.floor(Math.random() * 11) + 5;
    document.getElementById('ticketAttente').textContent = `Temps d'attente estimé : ${attente} min`;
    document.getElementById('voileTicket').hidden = false;
}

window.repartir = function () {
    plateau = [];
    modeService = '';
    rafraichirPlateau();
    document.getElementById('voileTicket').hidden = true;
    document.getElementById('voilePlateau').hidden = true;
    document.getElementById('entete').hidden = true;
    document.getElementById('rubriques').hidden = true;
    document.getElementById('rayon').hidden = true;
    document.getElementById('seuil').hidden = false;
};

function capitale(mot) { return mot.charAt(0).toUpperCase() + mot.slice(1); }
