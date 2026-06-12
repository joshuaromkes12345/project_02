<?php

session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cool-Fit | Homepagina</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="index.php"><img src="Afbeeldingen/logo.png" alt="Logo" width="100px"></a>
        <h2 id="centreer">            
        <?php 

        if (isset($_SESSION["ingelogd"], $_SESSION["naam"])) {
            echo "welkom " . $_SESSION["naam"];
        }else {
            echo "Welkom...";
        }

        ?></h2>
        <a id="inloggen" href="inlog.php" >Inloggen</a>
    </header>
    <div id="knoppen">
        <a class="knop" href="status.php">Status</a>
        <a class="knop" href="over.php">over ons</a>
        <a class="knop" href="contact.php">Contact</a>
        <a class="knop" href="prijzen.php">Prijzen</a>
    </div>
    <footer>
        <p>&copy; <a href="#jeffreyepstein">2025</a> Cool-Fit. Alle rechten voorbehouden.</p>
    </footer>    
</body>
</html>