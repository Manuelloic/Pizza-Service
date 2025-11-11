<?php declare(strict_types= 1);

$salami = ["name"=>"Salami", "address"=>"16 Birkenweg 7, 2. Stock", "time"=>"2020-04-13 14:58:56", "status"=>2];
$vegetaria = ["name"=>"Vegetaria", "address"=>"17 Schöfferstr. 8b, 1637733", "time"=> "2020-04-13 15:01:49", "status"=>3];
$schiken = ["name"=>"Schinken", "address"=>"Holzhof 18, 3.Stock", "time"=>"2025-05-09 22:51:13", "status"=>2];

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
            <h1>Fahrer</h1>
        </header>
            <form action="https://echo.fbi.h-da.de/">
                <table>
                    <tr>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Ordering Time</th>
                        <th>Status</th>
                        <th>update-status</th>
                    </tr>
                    <tr>
                        <td>{$salami['name']}</td>
                        <td>{$salami['address']}</td>
                        <td>{$salami['time']}</td>
                        <td>{$salami['status']}</td>
                        <td>
                            <input type="radio" name='salami_status' value=0>0
                            <input type="radio" name='salami_status' value=1>1
                            <input type="radio" name='salami_status' value=2 checked disabled>2
                            <input type="radio" name='salami_status' value=3>3
                        </td>
                    </tr>
                    <tr>
                        <td>{$vegetaria['name']}</td>
                        <td>{$vegetaria['address']}</td>
                        <td>{$vegetaria['time']}</td>
                        <td>{$vegetaria['status']}</td>
                        <td>
                            <input type="radio" name='vegetaria_status' value=0>0
                            <input type="radio" name='vegetaria_status' value=1>1
                            <input type="radio" name='vegetaria_status' value=2>2
                            <input type="radio" name='vegetaria_status' value=3 checked disabled>3
                        </td>
                    </tr>
                    <tr>
                        <td>{$schiken['name']}</td>
                        <td>{$schiken['address']}</td>
                        <td>{$schiken['time']}</td>
                        <td>{$schiken['status']}</td>
                        <td>
                            <input type="radio" name='schinken_status' value=0>0
                            <input type="radio" name='schinken_status' value=1>1
                            <input type="radio" name='schinken_status' value=2 checked disabled>2
                            <input type="radio" name='schinken_status' value=3>3
                        </td>
                    </tr>
                </table>
                <button tabindex='1' accesskey="u">update</button>
            </form>
        <hr>
        <footer>&copy;25SS-EWA-Prak-Do2y-8-Ngo_Njepang-Petdang_Pham</footer>
    </body>
</html>
HTML;