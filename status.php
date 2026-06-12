<?php 

session_start();

if (!isset($_SESSION["ingelogd"])) {
    header("Location: inlog.php");
    exit;
}

$status = require "status_data.php";

// if (!isset($_SESSION["status"])) {
//     $_SESSION["status"] = [
//         "groen" => [
//             "loopband_1",
//             "loopband_2",
//             "loopband_3",
//             "smith_machine",
//             "Spinner",
//             "CrossTrainer",
//             "RoeiSimulator_1",
//             "RoeiSimulator_2",
//             "loopband_4",
//             "loopband_5"
//         ],
//         "geel" => [

//         ],
//         "rood" => [

//         ]
//     ];
// }

if (isset($_POST["toevoegen"], $_POST["nieuw"])) {
    $nieuw = trim($_POST["nieuw"]);

    $alleMachines = array_merge(
        $status["groen"],
        $status["geel"],
        $status["rood"]
    );

    if ($nieuw !== "" && !in_array($nieuw, $alleMachines)) {
        $status["groen"][] = $nieuw;

        file_put_contents(
            "status_data.php",
            "<?php\nreturn " . var_export($status, true) . ";"
        );
    }
}


if (isset ($_POST["machine"], $_POST["van"], $_POST["naar"])) {

    $machine = $_POST["machine"];
    $van = $_POST["van"];
    $naar = $_POST["naar"];

    if ($van !== $naar) {

        $status[$van] = array_diff($status[$van], [$machine]);

        if (!in_array($machine, $status[$naar])) {
            $status[$naar][] = $machine;
        }

        foreach ($status as $kleur => $machines) {
            sort($status[$kleur]);
        }

        file_put_contents(
            "status_data.php",
            "<?php\nreturn " . var_export($status, true) . ";"
        );
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cool-Fit | Status</title>
    <link rel="stylesheet" href="status.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css", "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css", "https://fontawesome.com/icons/moon?f=classic&s=solid">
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

        ?>
        </h2>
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
    
    <section class="kleuren">

        <div id="groen">
            <h4>vrij</h4>
            <?php

            foreach ($status["groen"] as $groen) {
                echo $groen . "<br>";
            }
            
            ?>
            
            </div>

            <div id="geel">
                <h4>bezet</h4>
                <?php

                foreach ($status["geel"] as $geel) {
                    echo $geel . "<br>";
                }

                ?>
            </div>

            <div id="rood">
                <h4>buiten gebruik</h4>
                <?php

                foreach ($status["rood"] as $rood) {
                    echo $rood . "<br>";
                }
            ?>

        </div>

    </section>
    
    <?php if (isset($_SESSION["admin"])):?>
        <div id="knopjes">

            <form method="post">

            <label for="machine_select">Kies een machine:</label>
            <select name="machine" id="machine_select" required>
            <?php

            $alleMachines = array_merge(
                $status["groen"],
                $status["geel"],
                $status["rood"]
            );

            foreach ($alleMachines as $machine) {
                echo "<option value='{$machine}'>{$machine}</option>";
            }
            ?>
            </select>

            <label for="van">Van:</label>
            <select name="van" id="van" required>
                <option value="groen">groen</option>
                <option value="geel">geel</option>
                <option value="rood">rood</option>
            </select>

            <label for="naar">Naar:</label>
            <select name="naar" id="naar" required>
                <option value="groen">groen</option>
                <option value="geel">geel</option>
                <option value="rood">rood</option>
            </select>

            <input type="submit" value="Verplaats">
            </form>
        
            <form method="post">
                <label for="nieuw">Nieuwe machine toevoegen: </label>
                <input id="nieuw" name="nieuw" type="text" placeholder="Kees_Smit_machine" required>

                <input type="submit" name="toevoegen" value="toevoegen">
            </form>
            <?php endif; ?> 

    </div>
    <footer>
        <p>&copy; 2025 Cool-Fit. Alle rechten voorbehouden.</p>
    </footer>   
</body>
</html>