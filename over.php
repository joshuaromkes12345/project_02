<?php

session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cool-Fit | Over ons</title>
    <link rel="stylesheet" href="overons.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css", "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css", "https://fontawesome.com/icons/moon?f=classic&s=solid">
</head>
<body>
    <header>
        <a href="index.php"><img src="Afbeeldingen/logo.png" alt="logo Cool-Fit" width="100px"></a>
        <h3>Over ons</h3>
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

    <div class="alles">
        <section id="tekst1">
        <div class="afbeeldingen">
            <img class="boven" src="Afbeeldingen/halters.jpg" alt="Dumbels" width="300px">
            <img src="Afbeeldingen/gym_historie.jpg" alt="gym van vroeger" width="300px">
        </div>

        <div class="tekst">
            <h3>Over ons</h3>
            <p>
                Cool-Fit is een samenwerkingsverband van vijf sportscholen in de regio Gorinchem.<br> Samen zorgen we ervoor dat jij op alle locaties een unieke fitness-ervaring krijgt.<br> Dat doen we met goede toestellen, fantastische trainer en technisch vooruitstrevende oplossingen. 
            </p>
        </div>
        </section>

        <section id="tekst2">
            <div id="tekst">
                <h3>Leefstijl</h3>
                <p>
                    Sporten is een onderdeel van een gezonde leefstijl,<br> maar met alleen sporten ben je er nog niet.<br> Daarom bieden we jou ook de mogelijkheid om naast je beweging ook je eetpatroon, slaap en ontspanning onder handen te nemen.<br> We zijn daarvoor een samenwerking aangegaan met een leefstijlcoach uit onze regio.
                </p>
            </div>  

        <div id="afbeeldingen2">
            <img class="boven" src="Afbeeldingen/gewichtsheffen.jpg" alt="Dumbels" width="300px">
            <img src="Afbeeldingen/gym_nu.jpg" alt="gym van vroeger" width="300px">
        </div>
        </section>
    </div>

    <footer>
        <p>&copy; 2025 Cool-Fit. Alle rechten voorbehouden.</p>
    </footer>   
</body>
</html>