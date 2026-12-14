<?php
include "includes/db.php";

// Het id uit de link: detail.php?id=2 geeft 2
$id = $_GET['id'] ?? 0;

// Haal het product met dit id uit de database (veilig met prepare en ?)
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

$titel = $product ? $product['naam'] . " - Anime Shop" : "Product niet gevonden - Anime Shop";
?>
<?php include "includes/header.php"; ?>

<?php if ($product) { ?>
        <!-- Het product: afbeelding en tekst naast elkaar -->
        <div class="detail">
            <img src="images/<?php echo $product['afbeelding']; ?>" alt="<?php echo htmlspecialchars($product['naam']); ?>">

            <div class="detail-tekst">
                <p class="categorie"><?php echo htmlspecialchars($product['categorie']); ?></p>
                <h2><?php echo htmlspecialchars($product['naam']); ?></h2>
                <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
                <p><?php echo htmlspecialchars($product['omschrijving']); ?></p>

                <div class="knoppen">
                    <a href="bestellen.php?id=<?php echo $product['id']; ?>" class="knop">Bestellen</a>
                    <button class="knop koop-knop" data-naam="<?php echo htmlspecialchars($product['naam']); ?>" data-prijs="<?php echo $product['prijs']; ?>">In winkelwagen</button>
                </div>
                <p><a href="index.php">&larr; Terug naar het overzicht</a></p>
            </div>
        </div>
<?php } else { ?>
        <!-- Nette melding bij een onbekend id -->
        <div class="blok">
            <h2>Dit product bestaat niet</h2>
            <p>We kunnen het product dat je zoekt niet vinden. Misschien is de link verkeerd.</p>
            <p><a href="index.php" class="knop">Terug naar het overzicht</a></p>
        </div>
<?php } ?>

<?php include "includes/footer.php"; ?>
