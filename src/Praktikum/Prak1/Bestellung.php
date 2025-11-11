<?php declare(strict_types= 1);
class Pizza {
    public $name;
    public $src;
    public $preis;
    public function __construct(string $name, string $src, float $preis) {
        $this->name = $name;
        $this->src = $src;
        $this->preis = $preis;
    }
}
    $salami = new Pizza('Salami', './assets/salami.png', 8.57);
    $pilze = new Pizza('Pilze','./assets/pilze.png', 12.5);
    $schinken = new Pizza('Schinken', './assets/schinken.png', 11.99);
    $gesamtPreis = 10;
    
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
                <h1>Bestellung</h1>
            </header>
            <section>
                <h2>Speisekarte</h2>
                <div>
                    <div>
                        <img src="$salami->src" alt="salami" width="200" height="200">
                        <p>$salami->name</p>
                        <p>- {$salami->preis}€ -</p>
                    </div>
                    <div>
                        <img src="$pilze->src" alt="pilze" width="200" height="200">
                        <p>$pilze->name</p>
                        <p>- {$pilze->preis}€ -</p>
                    </div>
                    <div>
                        <img src="$schinken->src" alt="schinken" width="200" height="200">
                        <p>$schinken->name</p>
                        <p>- {$schinken->preis}€ -</p>
                    </div>
                </div>
            </section>
            <section>
                <h2>Warenkorb</h2>
                <div>
                    <form action="https://echo.fbi.h-da.de/" method="POST">
                    <div>
                        <select name="selected_articles[]" id="cart" size="5" multiple tabindex="1">
                        <option value="Salami" selected>Salami</option>
                        <option value="Vegetaria">Vegetaria</option>
                        <option value="Schinken">Schinken</option>
                        </select>
                    </div>
                    <div>{$gesamtPreis}€</div>
                    <div>
                        <input
                        type="text"
                        name="adresse"
                        value=""
                        placeholder="Ihre Adresse"
                        tabindex="2"
                        required
                        />
                    </div>
                    <div>
                        <button type="reset" tabindex="3" accesskey="a l">
                        Alle Löschen
                        </button>
                        <button type="button" tabindex="4" accesskey="w l">
                        Auswahl Löschen
                        </button>
                        <button tabindex="5" accesskey="e">Bestellen</button>
                    </div>
                    </form>
                </div>
            </section>
            <hr>
            <footer>&copy;25SS-EWA-Prak-Do2y-8-Ngo_Njepang-Petdang_Pham</footer>
        </body>
    </html>
HTML;