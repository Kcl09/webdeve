<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="fish place" content="width=device-width, initial-scale=1.0">
    <title>fishplace</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- haalt de info op en connect zig met de database  -->
    <?php
    include "include/db.php";
    $id = $_GET['id'] ?? 0;
    $stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    ?>
    <!-- header toegevoegt met behulp van php -->
    <?php include "include/header.php"; ?>


    <!-- bestel invull plekken -->
    <div class="infostyle">
        <form class="formulier" action="bedankpagina.php?id=<?php echo $product['id']; ?>" method="post">
            <!-- de echo zorgt er voor dat het geselecteerde product zijn naam er op staat -->
            <h2>Bestellen: <?php echo $product['naam']; ?></h2>
            <div class="veld">
                <label for="voornaam">voornaam</label>
                <input type="text" id="voornaam" name="voornaam">
            </div>
            <div class="veld">
                <label for="achternaam">achternaam</label>
                <input type="text" id="achternaam" name="achternaam" required>
            </div>
            <div class="veld">
                <label for="email">email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="veld">
                <label for="adres">adres</label>
                <input type="text" id="adres" name="adres" required>
            </div>
            <div class="veld">
                <label for="huisnummer">huisnummer</label>
                <input type="number" id="huisnummer" name="huisnummer" required min="0">
            </div>
            <div class="veld">
                <label for="aantal">aantal </label>
                <input type="number" id="aantal" name="aantal" required min="1" max="100">
            </div>
            <div class="veld vinkje">
                <input type="checkbox" id="voorwaarden" name="voorwaarden" required>
                <label for="voorwaarden">Ik ga akkoord met de voorwaarden</label>
            </div>
            <div>
                <!-- stuurt de id via de form naar de bedankpagina -->
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            </div>
            <input type="submit" value="Bestelling plaatsen" class="knop">
    </div>

    <!-- de footer toegevoegt met behulp van php -->
    <?php include "include/footer.php"; ?>
</body>

</html>