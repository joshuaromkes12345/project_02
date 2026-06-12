<?php

session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cool-Fit | Contact</title>
    <link rel="stylesheet" href="contact.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css", "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css", "https://fontawesome.com/icons/moon?f=classic&s=solid">
</head>
<body>
    <header>
        <a href="index.php"><img src="Afbeeldingen/logo.png" alt="Logo" width="100px"></a>
        <h2 id="centreer">Contact</h2>
        <div class="dropdown">
            <button class="dropbtn">Navigatie <i class="fa-solid fa-bars"></i></button>
            <div class="dropdown-content">
                <a href=status.php>Status</a>
                <a href=over.php>Over ons</a>
                <a href=contact.php>Contact</a>
                <a href=prijzen.php>Prijzen</a>
            </div>
        </div>
        <a id="inloggen" href="inlog.php" >Inloggen</a>
    </header>
    <div id="info">
        <a class="contact" id="mail" href="mailto:55207@hoornbeeck.nl" >55207@hoornbeeck.nl</a>
        <p class="contact">+31 6 38049396</p>
        <p class="contact">Vooronder 46 8322 AK Urk</p>
    </div>

    <footer>
        <p>&copy; 2025 Cool-Fit. Alle rechten voorbehouden.</p>
    </footer>  

</body>
</html>