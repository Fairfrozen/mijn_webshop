<?php
// Titel van de pagina: een pagina kan $titel zelf invullen vóór de include
$titel = $titel ?? "Anime Shop";
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titel); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Header met menu: staat maar één keer in mijn code -->
    <header>
        <h1>Anime Shop</h1>
        <p>Merch van Soul Eater, Death Note, Fullmetal Alchemist en Ergo Proxy</p>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php?categorie=Soul+Eater">Soul Eater</a></li>
                <li><a href="index.php?categorie=Death+Note">Death Note</a></li>
                <li><a href="index.php?categorie=Fullmetal+Alchemist">Fullmetal Alchemist</a></li>
                <li><a href="index.php?categorie=Ergo+Proxy">Ergo Proxy</a></li>
                <li><a href="betalen.php">Winkelwagen (<span id="aantal">0</span>)</a></li>
            </ul>
        </nav>
    </header>

    <main>
