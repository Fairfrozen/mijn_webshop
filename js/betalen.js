// Deze code laat de winkelwagen zien op betalen.php
// De functies haalWagen, bewaarWagen en toonAantal staan in winkelwagen.js

let lijst = document.getElementById("wagen-lijst");
let totaalTekst = document.getElementById("totaal");

// Maak van 9.99 de tekst "€ 9,99"
function prijsTekst(bedrag) {
    return "€ " + bedrag.toFixed(2).replace(".", ",");
}

// Zet alle producten uit de winkelwagen op de pagina
function toonWagen() {
    let wagen = haalWagen();
    let totaal = 0;
    lijst.innerHTML = "";

    for (let i = 0; i < wagen.length; i++) {
        let product = wagen[i];
        lijst.innerHTML += "<li>" + product.naam + " - " + prijsTekst(product.prijs) +
            " <button onclick='verwijder(" + i + ")'>Verwijder</button></li>";
        totaal = totaal + product.prijs;
    }

    if (wagen.length == 0) {
        lijst.innerHTML = "<li>Je winkelwagen is leeg.</li>";
    }

    totaalTekst.textContent = prijsTekst(totaal);
    toonAantal();
}

// Haal één product uit de winkelwagen
function verwijder(nummer) {
    let wagen = haalWagen();
    wagen.splice(nummer, 1);
    bewaarWagen(wagen);
    toonWagen();
}

// Maak de hele winkelwagen leeg
function leegmaken() {
    bewaarWagen([]);
    toonWagen();
}

// Laat de winkelwagen zien als de pagina opent
toonWagen();
