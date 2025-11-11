<?php declare(strict_types= 1);

$salami = ["name" =>"Salami", "price"=>"8.57€", "address"=>"16 Birkenweg 7, 2. Stock"];
$vegetaria = ["name"=> "Vegetaria","price"=> "12.5€","address"=> "17 Schöfferstr. 8b, 1637733"];
$schiken = ["name"=> "Schinken","price"=> "11.99€","address"=> "Donnersbergring 39, 2. Stock"];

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
            <h1>Kunde</h1>
        </header>
        <table>
            <caption>Ihre Bestellung:</caption>
            <tr>
                <th>Pizza</th>
                <th>Price</th>
                <th>Address</th>
            </tr>
            <tr>
                <td>{$salami['name']}</td>
                <td>{$salami['price']}</td>
                <td>{$salami['address']}</td>
            </tr>
            <tr>
                <td>{$vegetaria['name']}</td>
                <td>{$vegetaria['price']}</td>
                <td>{$vegetaria['address']}</td>
            </tr>
            <tr>
                <td>{$schiken['name']}</td>
                <td>{$schiken['price']}</td>
                <td>{$schiken['address']}</td>
            </tr>
        </table>
        <hr>
        <footer>&copy;25SS-EWA-Prak-Do2y-8-Ngo_Njepang-Petdang_Pham</footer>
    </body>
</html>
HTML;