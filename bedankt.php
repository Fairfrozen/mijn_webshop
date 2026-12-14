<?php
include "includes/db.php";

// Gegevens uit het formulier. htmlspecialchars zorgt dat ingevulde HTML niet wordt uitgevoerd.
$voornaam   = htmlspecialchars($_POST['voornaam'] ?? '');
$achternaam = htmlspecialchars($_POST['achternaam'] ?? '');
$email      = htmlspecialchars($_POST['email'] ?? '');
$aantal     = (int) ($_POST['aantal'] ?? 1);   // (int): altijd een getal
if ($aantal < 1) {
    $aantal = 1;
}

// Zoek het bestelde product op met het verborgen veld product_id
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$_POST['product_id'] ?? 0]);
$product = $stmt->fetch();

if ($product) {
    // Totaal = aantal × prijs
    $totaal = $aantal * $product['prijs'];

    // Bonus: de bestelling opslaan in de tabel bestellingen
    $opslaan = $pdo->prepare("INSERT INTO bestellingen (product_id, voornaam, achternaam, email, aantal, totaal) VALUES (?, ?, ?, ?, ?, ?)");
    $opslaan->execute([$product['id'], $_POST['voornaam'] ?? '', $_POST['achternaam'] ?? '', $_POST['email'] ?? '', $aantal, $totaal]);
}

$titel = "Bedankt - Anime Shop";
?>
<?php include "includes/header.php"; ?>

<?php if ($product) { ?>
        <div class="blok">
            <h2>Bedankt, <?php echo $voornaam; ?>!</h2>
            <p>Je bestelling van de <strong><?php echo htmlspecialchars($product['naam']); ?></strong> is ontvangen.</p>
            <p>
                Aantal: <?php echo $aantal; ?><br>
                Prijs per stuk: &euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?><br>
                <strong>Totaal: &euro; <?php echo number_format($totaal, 2, ',', '.'); ?></strong>
            </p>
            <p>We sturen een bevestiging naar <?php echo $email; ?>.</p>
            <p><a href="index.php" class="knop">Verder winkelen</a></p>
        </div>
<?php } else { ?>
        <div class="blok">
            <h2>Er ging iets mis</h2>
            <p>We weten niet welk product je wilde bestellen. Bestel via de pagina van een product.</p>
            <p><a href="index.php" class="knop">Terug naar het overzicht</a></p>
        </div>
<?php } ?>

<?php include "includes/footer.php"; ?>
