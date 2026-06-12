<?php

session_start();

$login = "login";

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Cool-Fit | InlogPagina</title>
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css", "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css", "https://fontawesome.com/icons/moon?f=classic&s=solid">
</head>
<body>
    <header>
        <a href="index.php"><img src="Afbeeldingen/logo.png" alt="logo Cool-Fit" width="100px"></a>
        <h3>Inlogpagina</h3>
        <div class="dropdown">
            <button class="dropbtn">Navigatie <i class="fa-solid fa-bars"></i></button>
            <div class="dropdown-content">
                <a href=status.php>Status</a>
                <a href=over.php>Over ons</a>
                <a href=contact.php>Contact</a>
                <a href=prijzen.php>Prijzen</a>
            </div>
        </div>

    </header>
    
    <form action="" method="post" id="boven">
        <label for="naam">Gebruikersnaam:</label>
        <input type="text" id="naam" name="naam" required>
        <label for="wachtword">Wachtwoord: </label>
        <input type="password" id="naam"  name="wachtwoord" required>
        <input id ="invoer" type="submit" value="Submit"> 


    <?php
    if (!isset ($_SESSION["ingelogd"])) {

        if (isset($_POST["naam"], $_POST["wachtwoord"])) {
            if ($_POST["naam"] == "admin" && $_POST["wachtwoord"] == "welkom01") {
                $_SESSION["ingelogd"] = true;
                $_SESSION["naam"] = $_POST["naam"];
                $_SESSION["admin"] = true;
                header("Location: index.php");
                exit;
            } elseif ($_POST["naam"] == "gebruiker" && $_POST["wachtwoord"] == "welkom01") {
                $_SESSION["ingelogd"] = true;
                $_SESSION["naam"] = $_POST["naam"];
                header("Location: index.php");
                exit;
            }
            else {
                echo "<p style='color: red;'>onjuist probeer opnieuw </p>";
            }
        } else {
            echo "<h5 id={$login}> Login! </h5>";
        }
    }
?>
    </form>

    <footer>
        <p>&copy; 2025 Cool-Fit. Alle rechten voorbehouden.</p>
    </footer>    
</body>
</html>

