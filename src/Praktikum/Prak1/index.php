<?php declare(strict_types=1);

echo <<< HTML
<!DOCTYPE html>
<html lang="de">  
    <head>
        <meta charset="UTF-8" />
        <!-- für später: CSS include -->
        <!-- <link rel="stylesheet" href="XXX.css"/> -->
        <!-- für später: JavaScript include -->
        <!-- <script src="XXX.js"></script> -->
        <title>Pizza-Service</title>
    </head>
    <body>
        <header>
            <h1>Übersicht</h1>
        </header>\n
        <ul>
            <li><a href="http://localhost/Praktikum/Prak1/Bestellung.php">Bestellung</a></li>
            <li><a href="http://localhost/Praktikum/Prak1/Kunde.php">Kunde</a></li>
            <li><a href="http://localhost/Praktikum/Prak1/Baecker.php">Bäcker</a></li>
            <li><a href="http://localhost/Praktikum/Prak1/Fahrer.php">Fahrer</a></li>
        </ul>
        <hr>
        <footer>
            <p>&copy;25SS-EWA-Prak-Do2y-8-Ngo_Njepang-Petdang_Pham</p>
        </footer>
    </body>
</html>
HTML;