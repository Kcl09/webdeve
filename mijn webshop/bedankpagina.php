<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="fish place" content="width=device-width, initial-scale=1.0">
    <title>fishplace</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
    // connect de database met de website
    include "include/db.php";
    // haalt gegevens uit de formulier
    $voornaam = htmlspecialchars($_POST['voornaam'] ?? '');
    $aantal = (int) ($_POST['aantal'] ?? 1);

    //zoekt het bestelde product op
    $stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
    $stmt->execute([$_POST['product_id'] ?? 0]);
    $product = $stmt->fetch();
    ?>
    <!-- doet het aantal en prijs bij elkaar voor het totaal -->
    <?php $totaal = $aantal * $product['prijs'] ?>

    <!-- de header via toegevoegt met behulp van php-->
    <?php include "include/header.php"; ?>
    <div class="infostyle">
        <!-- zoekt de naam ,aantal en totaal op uit het formulier en laat het op de website zien -->
        <h2>Bedankt, <?php echo $voornaam; ?>!</h2>
        <p>Je bestelling van de <strong><?php echo $product['naam']; ?></strong> is ontvangen.</p>
        <p>Aantal: <?php echo ($aantal); ?><br>
            Totaal: &euro; <?php echo number_format($totaal, 2, ',', '.'); ?>
        </p>
    </div>
    <!-- de header toegevoegt met behulp van php -->
    <?php include "include/footer.php"; ?>

</body>

</html>