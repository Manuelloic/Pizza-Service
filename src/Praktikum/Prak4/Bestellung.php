<?php declare(strict_types=1);
require_once 'Page.php';

session_start();

class Bestellung extends page{
    protected function __construct(){
        parent::__construct();
    }

    public function __destruct(){
        parent::__destruct();
    }

    protected function getViewData():array{
        $articles = [];
        $req = 'SELECT * FROM article';
        $res = $this->_database->query($req);
        if(! $res){ throw new Exception("Fehler in Abfrage: ".$this->_database->error); }
        while($record = $res->fetch_assoc()){
            $articles[] = $record;
        }

        $res->free();
        return $articles;
    }

    protected function generateView():void{
        $data = $this->getViewData();   //NOSONAR ignore unused $data
        $this->generatePageHeader('Bestellung');

        echo <<< HTML
            <section>
                <h2>Speisekarte</h2>
                <div>\n
        HTML;
        $gesamtPreis = 0.0;

        foreach($data as $article){
            $gesamtPreis += (float)$article['price'];
            $bild = htmlspecialchars($article['picture']);
            $name = htmlspecialchars($article['name']);
            echo <<< HTML
                        <div>
                            <img src="{$bild}" alt="{$name}" width="150" height="150">
                            <p>$name</p>
                            <p>- {$article['price']}€ -</p>
                        </div>\n
            HTML;
        }

        echo <<< HTML
                </div>
            </section>
            <section>
                <h2>Warenkorb</h2>
                <form action='Bestellung.php' method='POST'>
                    <select name="article_id[]" id="article" size="5" multiple tabindex="1">\n
        HTML;
        foreach($data as $article){
            echo "\t\t\t\t<option value=\"{$article["article_id"]}\" selected>".htmlspecialchars($article['name'])."</option>\n";
        }
        echo <<< HTML
                    </select>
                    <span>{$gesamtPreis}€</span>
                    <input type="text" name='address' tabindex='2' value="" placeholder='Ihre Adresse' required>
                    <div>
                        <input type="reset">
                        <input type="button" value="Auswahl Löschen">
                        <input type="submit">
                    </div>
                </form>
            </section>
            <hr>
            <div>
                <p>
                    <a href="Kunde.php">==&gt; Kunde page</a>
                    <a href="Baecker.php">==&gt; Bäcker page</a>
                    <a href="Fahrer.php">==&gt; Fahrer page</a>
                </p>
                <form action="Bestellung.php" method="POST" >
                    <input type="submit" name="cls" value="clear-session">
                </form>
            </div>
        HTML;
        var_dump($_SESSION);

        $this->generatePageFooter();
    }

    protected function processReceivedData():void{
        parent::processReceivedData();

        if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cls']) && $_POST['cls'] == 'clear-session'){
            session_unset();
            header('Location: Bestellung.php');
            die;
        }

        if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['address']) && isset($_POST['article_id'])) {
            $address = $_POST['address'];
            $article_ids = $_POST['article_id'];

            $address = $this->_database->real_escape_string($address);
            $req = "INSERT INTO `ordering` (`address`) VALUES ('$address')";
            $res = $this->_database->query($req);
            if(!$res) throw new Exception("Fehler in Abfrage: ".$this->_database->error);
            else{
                $new_ordering_id = (int)$this->_database->insert_id;
                $count = count($_SESSION);
                $_SESSION["order_$count"] = $new_ordering_id;

                foreach($article_ids as $id){
                    $id_int = (int)$id;
                    $req = "INSERT INTO ordered_article (ordering_id, article_id) VALUES ($new_ordering_id, $id_int)";
                    $res = $this->_database->query($req);
                    if(!$res) throw new Exception("Fehler in Abfrage: ".$this->_database->error);
                }
                header('Location: Kunde.php');
                die;
            }
        }
    }

    public static function main():void{
        try{
            $page = new Bestellung();
            $page->processReceivedData();
            $page->generateView();
        } catch (Exception $e){
            //header("Content-type: text/plain; charset=UTF-8");
            header("Content-type: text/html; charset=UTF-8");
            echo $e->getMessage();
        }
    }
}

Bestellung::main();
