<?php
include "includes/db.php";

// Welk product wordt besteld? Zelfde code als in detail.php
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

$titel = "Bestellen - Anime Shop";
?>
<?php include "includes/header.php"; ?>

<?php if ($product) { ?>
        <h2>Bestellen: <?php echo htmlspecialchars($product['naam']); ?></h2>

        <!-- Het product dat je bestelt -->
        <div class="besteld-product">
            <img src="images/<?php echo $product['afbeelding']; ?>" alt="<?php echo htmlspecialchars($product['naam']); ?>">
            <div>
                <strong><?php echo htmlspecialchars($product['naam']); ?></strong><br>
                <span class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?> per stuk</span>
            </div>
        </div>

        <!-- Het bestelformulier: stuurt met post naar de bedankpagina -->
        <form action="bedankt.php" method="post" class="formulier blok">
            <!-- Onzichtbaar veld: stuurt mee welk product besteld wordt -->
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

            <div class="veld">
                <label for="voornaam">Voornaam</label>
                <input type="text" id="voornaam" name="voornaam" placeholder="Bijvoorbeeld: Light" required>
            </div>

            <div class="veld">
                <label for="achternaam">Achternaam</label>
                <input type="text" id="achternaam" name="achternaam" placeholder="Bijvoorbeeld: Yagami" required>
            </div>

            <div class="veld">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="kira@voorbeeld.nl" required>
            </div>

            <div class="veld">
                <label for="aantal">Aantal</label>
                <input type="number" id="aantal" name="aantal" min="1" max="10" value="1" required>
            </div>

            <button type="submit" class="knop">Bestelling plaatsen</button>
        </form>
<?php } else { ?>
        <div class="blok">
            <h2>Dit product bestaat niet</h2>
            <p>Kies eerst een product in de winkel.</p>
            <p><a href="index.php" class="knop">Terug naar het overzicht</a></p>
        </div>
<?php } ?>

<?php include "includes/footer.php"; ?>
