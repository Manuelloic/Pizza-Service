<?php declare(strict_types=1);
require_once 'Page.php';

class Baecker extends page{
    protected function __construct(){
        parent::__construct();
    }

    public function __destruct(){
        parent::__destruct();
    }

    protected function getViewData():array{
        $orders = [];
        $address_query = "SELECT ordering_id FROM ordering";
        $address_res = $this->_database->query($address_query);
        if(!$address_res) throw new Exception("Fehler in Abfrage: ".$this->_database->error);

        while($address_record = $address_res->fetch_assoc()){
            $orders_query ="SELECT a.name, a.picture, oa.status, oa.ordered_article_id
                            FROM ordered_article oa
                            JOIN article a ON oa.article_id = a.article_id
                            WHERE oa.ordering_id = {$address_record['ordering_id']}
                            AND oa.status < 3";
            $orders_res = $this->_database->query($orders_query);
            if(!$orders_res) throw new Exception("Fehler in Abfrage: ".$this->_database->error);

            $tmp = [];
            while($order_record = $orders_res->fetch_assoc()){
                $tmp[] = $order_record;
            }
            if(count($tmp) != 0){
                $orders["{$address_record['ordering_id']}"] = $tmp;
            }
            $orders_res->free();
        }
        $address_res->free();
        return $orders;
    }

    protected function generateView():void{
        $data = $this->getViewData();   //NOSONAR ignore unused $data
        $this->generatePageHeader('Bäcker');

        if(!$data){
            echo "Hier gibt es nichts zum backen.";
        } else{
            foreach($data as $ordering_id => $orders){
                echo <<< HTML
        <section>
            <h3>BESTELLNUMMER: $ordering_id</h3>\n
HTML;
                foreach($orders as $order){
?>
            <form action="Baecker.php" method="POST" id="<?=$ordering_id?>">
                <img src="<?=htmlspecialchars($order['picture'])?>" alt="ERROR">
                <p><?=htmlspecialchars($order['name'])?></p>
                <div>
                    <input type="hidden" name="ordered_article_id" value="<?=$order['ordered_article_id']?>">
                    <input type="radio" value="0" name="status" <?= $order['status']==0 ? 'checked disabled':'' ?> >Bestellt
                    <input type="radio" value="1" name="status" <?= $order['status']==1 ? 'checked disabled':'' ?> >Im Ofen
                    <input type="radio" value="2" name="status" <?= $order['status']==2 ? 'checked disabled':'' ?> >Fertig
                    <input type="submit">
                </div>
            </form>
<?php
                }
                echo <<< HTML
        </section>\n
HTML;
            }
        }
        echo <<< HTML
        <hr>
        <div>
            <a href="Bestellung.php">==&gt; Bestellung Seite</a>
            <a href="Kunde.php">==&gt; Kunde Seite</a>
            <a href="Fahrer.php">==&gt; Fahrer Seite</a>
        </div>\n
HTML;
        $this->generatePageFooter();
    }

    protected function processReceivedData():void{
        parent::processReceivedData();
        if($_SERVER['REQUEST_METHOD']=='POST'){
            if(isset($_POST['ordered_article_id'], $_POST['status'])){
                $order_id = $_POST['ordered_article_id'];
                $status = $_POST['status'];
                $req = "UPDATE ordered_article
                        SET `status` = $status
                        WHERE ordered_article_id = $order_id";
                $res = $this->_database->query($req);
                if(! $res) throw new Exception("Fehler in Abfrage: ".$this->_database->error);
            }
            header('Location: Baecker.php');
            die;
        }
    }

    public static function main():void{
        try{
            $page = new Baecker();
            $page->processReceivedData();
            $page->generateView();
        } catch (Exception $e){
            //header("Content-type: text/plain; charset=UTF-8");
            header("Content-type: text/html; charset=UTF-8");
            echo $e->getMessage();
        }
    }
}

Baecker::main();
