<?php declare(strict_types= 1);

$salami = ["name"=>"Salami", "time"=>"2020-04-13 14:58:56", "status"=>1];
$vegetaria = ["name"=>"Vegetaria", "time"=> "2020-04-13 15:01:49", "status"=>0];
$schiken = ["name"=>"Schinken", "time"=>"2025-05-09 22:51:13", "status"=>2];
$spinat = ["name"=> "Spinat-Hühnchen", "time"=> "2025-04-25 13:02:45", "status"=> 3];

echo <<< HTML
<!DOCTYPE html>
<html lang="de">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Pizzaservice</title>
    </head>
    <body>
        <header>
            <h1>Bäcker</h1>
        </header>
        <table>
            <tr>
                <th>Name</th>
                <th>Ordering Time</th>
                <th>Status</th>
            </tr>
            <tr>
                <td>{$salami['name']}</td>
                <td>{$salami['time']}</td>
                <td>{$salami['status']}</td>
            </tr>
            <tr>
                <td>{$vegetaria['name']}</td>
                <td>{$vegetaria['time']}</td>
                <td>{$vegetaria['status']}</td>
            </tr>
            <tr>
                <td>{$schiken['name']}</td>
                <td>{$schiken['time']}</td>
                <td>{$schiken['status']}</td>
            </tr>
            <tr>
                <td>{$spinat['name']}</td>
                <td>{$spinat['time']}</td>
                <td>{$spinat['status']}</td>
            </tr>
        </table>
        <hr>
        <footer>&copy;25SS-EWA-Prak-Do2y-8-Ngo_Njepang-Petdang_Pham</footer>
    </body>
</html>
HTML;