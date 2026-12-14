<?php
// De winkelwagen. JavaScript zet de producten op de pagina (js/betalen.js)
$titel = "Winkelwagen - Anime Shop";
$extraScript = "js/betalen.js";
?>
<?php include "includes/header.php"; ?>

        <h2>Winkelwagen</h2>

        <div class="blok">
            <!-- Hier zet JavaScript de producten neer -->
            <ul id="wagen-lijst"></ul>

            <p class="totaal">Totaal: <span id="totaal">&euro; 0,00</span></p>

            <button class="knop" onclick="leegmaken()">Winkelwagen leegmaken</button>
        </div>

        <p>Wil je bestellen? Klik bij een product op <strong>Bekijk</strong> en daarna op <strong>Bestellen</strong>.</p>

<?php include "includes/footer.php"; ?>
