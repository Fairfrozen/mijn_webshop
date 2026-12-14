    </main> <!-- einde main -->

    <!-- Footer: staat maar één keer in mijn code -->
    <footer></footer>

    <!-- De winkelwagen werkt op elke pagina -->
    <script src="js/winkelwagen.js"></script>
    <?php if (isset($extraScript)) { ?>
    <script src="<?php echo $extraScript; ?>"></script>
    <?php } ?>
</body>
</html>
