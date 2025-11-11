<?php declare(strict_types=1);
require_once 'Page.php';

session_start();

class Kunde extends page{
    protected function __construct(){
        parent::__construct();
    }

    public function __destruct(){
        parent::__destruct();
    }

    protected function getViewData():array{
        $orderings = [];
        foreach($_SESSION as $ordering_id) {
            $orderings[$ordering_id] = [];
            $req = "SELECT a.`name`, a.picture, a.`price`, oa.`status`
                    FROM `article` a
                    JOIN `ordered_article` oa ON a.article_id=oa.article_id
                    JOIN ordering o ON oa.ordering_id = o.ordering_id
                    WHERE o.ordering_id = $ordering_id";
            $res = $this->_database->query($req);
            if(!$res) throw new Exception("Fehler in Abfrage: ".$this->_database->error);
            else {
                while($recordset = $res->fetch_assoc())
                    $orderings[$ordering_id][] = $recordset;
            }
            $res->free();
        }
        return $orderings;
    }

    protected function generateView():void{
        $data = $this->getViewData();   //NOSONAR ignore unused $data
        $this->generatePageHeader('Kunde');

        if(!$data){
            echo <<< HTML
        <p>Du hast noch keine Bestellung getätigt.</p>
        <div>
            <a href="Bestellung.php">==&gt; Bestellung page</a>
            <a href="Baecker.php">==&gt; Bäcker page</a>
            <a href="Fahrer.php">==&gt; Fahrer page</a>
        </div>\n
HTML;
        } else{
            // var_dump($_SESSION);
            $STATUS = ['BESTELLT', 'IM OFEN', 'FERTIG', 'UNTERWEGS', 'ZUGESTELLT'];
            foreach($data as $ordering_id=>$orders){
                $totalPrice = 0.0;
                echo <<< HTML
        <div>
            <h3>BESTELLNUMMER: #$ordering_id</h3>\n
HTML;
                foreach($orders as $order){
                    $picture = htmlspecialchars($order['picture']);
                    $name = htmlspecialchars($order['name']);
                    $totalPrice += $order['price'];
                    echo <<< HTML
            <div>
                <img
                src="{$picture}"
                alt="{$name}"
                width="150"
                >
                <p>$name - {$order['price']}€</p>
                <p>{$STATUS[ (int)$order['status'] ]}</p>
            </div>\n
HTML;
                }
                echo <<< HTML
            <p>SUMME: {$totalPrice}€</p>
        </div>\n
HTML;
            }
            echo <<< HTML
        <hr>
        <div>
            <a href="Bestellung.php">==&gt; Bestellung page</a>
            <a href="Baecker.php">==&gt; Bäcker page</a>
            <a href="Fahrer.php">==&gt; Fahrer page</a>
        </div>\n
HTML;
        }
        $this->generatePageFooter();
    }

    protected function processReceivedData():void{
        parent::processReceivedData();
    }

    public static function main():void{
        try{
            $page = new Kunde();
            $page->processReceivedData();
            $page->generateView();
        } catch (Exception $e){
            //header("Content-type: text/plain; charset=UTF-8");
            header("Content-type: text/html; charset=UTF-8");
            echo $e->getMessage();
        }
    }
}

Kunde::main();
