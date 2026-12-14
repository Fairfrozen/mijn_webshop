-- Database voor mijn Anime Shop
-- Importeren: phpMyAdmin (localhost/phpmyadmin, root / root) > tabblad SQL > alles plakken > Starten

CREATE DATABASE IF NOT EXISTS mijn_webshop CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE mijn_webshop;

DROP TABLE IF EXISTS bestellingen;
DROP TABLE IF EXISTS producten;

-- De producten. Extra kolom: categorie (de anime waar het product bij hoort)
CREATE TABLE producten (
  id INT AUTO_INCREMENT PRIMARY KEY,
  naam VARCHAR(100) NOT NULL,
  prijs DECIMAL(6,2) NOT NULL,
  omschrijving TEXT,
  afbeelding VARCHAR(100),
  categorie VARCHAR(50) NOT NULL
);

INSERT INTO producten (naam, prijs, omschrijving, afbeelding, categorie) VALUES
('Soul Funko Pop', 17.99, 'Vinyl figuur van Soul Evans, nummer 78.', 'soul-funko-pop.jpg', 'Soul Eater'),
('Shibusen Schedel Muis', 19.95, 'USB-muis in de vorm van het schedellogo, met oprolbare kabel.', 'shibusen-schedel-muis.jpg', 'Soul Eater'),
('Soul Eater Zon Pin', 7.50, 'Pin van de lachende zon, ongeveer 4 cm.', 'soul-eater-zon-pin.jpg', 'Soul Eater'),
('Death Note Manga Deel 1', 9.99, 'Het eerste deel van de manga, met Light en Ryuk op de cover.', 'death-note-manga-deel-1.jpg', 'Death Note'),
('L Knuffel', 24.95, 'Zachte knuffel van L, ongeveer 25 cm hoog.', 'l-knuffel.jpg', 'Death Note'),
('Manga Ending Poster', 12.50, 'Poster met Ryuk en Light uit het einde van de manga.', 'manga-ending-poster.jpg', 'Death Note'),
('Fullmetal Alchemist Manga Deel 1', 9.99, 'Het eerste deel van de manga over Edward en Alphonse Elric.', 'fma-manga-deel-1.jpg', 'Fullmetal Alchemist'),
('Edward Elric Figuur', 29.95, 'Verzamelfiguur van Edward Elric, ongeveer 18 cm hoog.', 'fma-edward-figuur.jpg', 'Fullmetal Alchemist'),
('Staatsalchemist Zakhorloge', 22.50, 'Zilverkleurig zakhorloge met ketting, zoals de staatsalchemisten dragen.', 'fma-zakhorloge.jpg', 'Fullmetal Alchemist'),
('Ergo Proxy Poster', 12.50, 'Poster op A2-formaat in de donkere stijl van de serie.', 'ergo-proxy-poster.jpg', 'Ergo Proxy'),
('Re-l Mayer Figuur', 34.95, 'Verzamelfiguur van inspecteur Re-l Mayer, ongeveer 20 cm hoog.', 'ergo-proxy-rel-figuur.jpg', 'Ergo Proxy'),
('Pino Knuffel', 19.95, 'Zachte knuffel van Pino in haar konijnenpak, ongeveer 25 cm.', 'ergo-proxy-pino-knuffel.jpg', 'Ergo Proxy');

-- Bonus: hier komen de bestellingen in (INSERT in bedankt.php)
CREATE TABLE bestellingen (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  voornaam VARCHAR(100) NOT NULL,
  achternaam VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  aantal INT NOT NULL,
  totaal DECIMAL(8,2) NOT NULL,
  besteld_op TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES producten(id)
);
