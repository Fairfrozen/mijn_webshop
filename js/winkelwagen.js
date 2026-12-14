// De winkelwagen wordt bewaard in localStorage.
// Zo blijft hij staan als je naar een andere pagina gaat.

// Haal de winkelwagen op (een lijst met producten)
function haalWagen() {
    let wagen = localStorage.getItem("wagen");
    if (wagen == null) {
        return [];
    }
    return JSON.parse(wagen);
}

// Sla de winkelwagen op
function bewaarWagen(wagen) {
    localStorage.setItem("wagen", JSON.stringify(wagen));
}

// Zet in het menu hoeveel producten er in de winkelwagen zitten
function toonAantal() {
    document.getElementById("aantal").textContent = haalWagen().length;
}

// Elke knop "In winkelwagen" doet iets als je erop klikt
let knoppen = document.querySelectorAll(".koop-knop");
for (let knop of knoppen) {
    knop.addEventListener("click", function () {
        let wagen = haalWagen();

        // Voeg het product toe, de naam en prijs staan in de knop zelf
        wagen.push({ naam: knop.dataset.naam, prijs: Number(knop.dataset.prijs) });

        bewaarWagen(wagen);
        toonAantal();
        knop.textContent = "Toegevoegd!";
    });
}

// Meteen het aantal in het menu goed zetten
toonAantal();
