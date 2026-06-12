<?php

session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cool-Fit | Prijzen</title>
    <link rel="stylesheet" href="prijzen.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css", "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css", "https://fontawesome.com/icons/moon?f=classic&s=solid">
</head>
<body>
    <header>
        <a href="index.php"><img src="Afbeeldingen/logo.png" alt="Logo" width="100px"></a>
        <h2 id="centreer">Prijzen</h2>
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
    
        <div class="tekst" id="tekst1">
            <h3>Prijzen:</h3>
            <p>Bij ons sport je op basis van één van deze drie abonnements-modellen:</p>
            <ul>
                <li>Pay-as-you-go: je betaalt voor elke les dat je komt €2,-</li>
                <li>Core: je betaalt €20,- per maand en mag daarvoor drie keer per week komen sporten</li>
                <li>All-in: je betaal €30,- per maand. Daarvoor mag je onbeperkt sporten en krijg je één keer per maand gratis begeleiding van één van onze personal trainers.</li>
            </ul>
        </div>

        <div class="afbeeldingen">
            <img src="Afbeeldingen/gym_nu.jpg" alt="Dumbels" width="230px">
            <img src="Afbeeldingen/gewichtsheffen.jpg" alt="gym van vroeger" width="230px">
        </div>

        <div class="tekst" id="tekst2">
            <h3>Trainingen</h3>
            <p>Fitness: we hebben een groot assortiment aan trainingsfaciliteiten geschikt voor het trainen van je hele lichaam.<br> Hardlopen: Hardlopen doe je bij ons in de fitnesszaal op één van onze hoogwaardige loopbanden of tijdens één van onze groepslessen buiten. Verken de regio samen te voet! <br>Gewichtheffen: Een speciaal onderdeel van ons aanbod is de training voor gewichtheffen. Onder begeleiding van een professionele gewichtheffer en coach verken je je eigen grenzen en probeert die steeds hoger te leggen. <br>Crossfit: Op onze buitenlocatie langs de Linge bieden we crossfit lessen aan waarbij je in de gezonde buitenlucht in één training werkt aan je kracht en uithoudingsvermogen.</p>
        </div>

    <footer>
        <p>&copy; 2025 Cool-Fit. Alle rechten voorbehouden.</p>
    </footer>   
</body>
</html>