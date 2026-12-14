<?php
include "includes/db.php";

// Gekozen categorie uit de link, bijvoorbeeld index.php?categorie=Death+Note
$categorie = $_GET['categorie'] ?? '';

// Haal de producten uit de database: alles, of alleen die ene categorie
if ($categorie != '') {
    $stmt = $pdo->prepare("SELECT * FROM producten WHERE categorie = ? ORDER BY id");
    $stmt->execute([$categorie]);
    $producten = $stmt->fetchAll();
} else {
    $producten = $pdo->query("SELECT * FROM producten ORDER BY categorie, id")->fetchAll();
}

// Alle categorieën voor de filterknoppen
$categorieen = $pdo->query("SELECT DISTINCT categorie FROM producten ORDER BY categorie")->fetchAll();

// Een gif als intro bij sommige categorieën
$gifs = [
    "Soul Eater" => ["images/maka-soul.gif", "images/blackstar.gif"],
    "Death Note" => ["images/loser.gif"],
];

$titel = $categorie != '' ? $categorie . " - Anime Shop" : "Anime Shop";
?>
<?php include "includes/header.php"; ?>

<?php if (isset($gifs[$categorie])) { ?>
    <!-- Gif als intro, verdwijnt na een klik -->
    <div class="gif-intro" id="gif-intro">
        <img src="<?php echo $gifs[$categorie][array_rand($gifs[$categorie])]; ?>" alt="<?php echo htmlspecialchars($categorie); ?> gif">
        <p>Klik om verder te gaan</p>
    </div>
<?php } ?>

        <h2><?php echo $categorie != '' ? htmlspecialchars($categorie) : "Alle producten"; ?></h2>

        <!-- Filter op categorie -->
        <div class="filter">
            <a href="index.php" class="filter-knop <?php if ($categorie == '') echo 'actief'; ?>">Alles</a>
            <?php foreach ($categorieen as $rij) { ?>
                <a href="index.php?categorie=<?php echo urlencode($rij['categorie']); ?>"
                   class="filter-knop <?php if ($categorie == $rij['categorie']) echo 'actief'; ?>">
                    <?php echo htmlspecialchars($rij['categorie']); ?>
                </a>
            <?php } ?>
        </div>

        <?php if (count($producten) == 0) { ?>
            <p>Er zijn geen producten in deze categorie.</p>
        <?php } ?>

        <!-- Eén kaart, herhaald voor elk product uit de database -->
        <div class="producten">
            <?php foreach ($producten as $product) { ?>
            <div class="kaart">
                <img src="images/<?php echo $product['afbeelding']; ?>" alt="<?php echo htmlspecialchars($product['naam']); ?>">
                <p class="categorie"><?php echo htmlspecialchars($product['categorie']); ?></p>
                <h3><?php echo htmlspecialchars($product['naam']); ?></h3>
                <p><?php echo htmlspecialchars($product['omschrijving']); ?></p>
                <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
                <div class="knoppen">
                    <a href="detail.php?id=<?php echo $product['id']; ?>" class="knop">Bekijk</a>
                    <button class="knop koop-knop" data-naam="<?php echo htmlspecialchars($product['naam']); ?>" data-prijs="<?php echo $product['prijs']; ?>">In winkelwagen</button>
                </div>
            </div>
            <?php } ?>
        </div>

<?php if (isset($gifs[$categorie])) { ?>
    <script>
        // Pagina niet laten scrollen zolang de gif er staat; klik = weg
        const intro = document.getElementById("gif-intro");
        document.body.style.overflow = "hidden";
        intro.addEventListener("click", function () {
            intro.remove();
            document.body.style.overflow = "";
        });
    </script>
<?php } ?>

<?php include "includes/footer.php"; ?>
