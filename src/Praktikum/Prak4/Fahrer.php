<?php declare(strict_types=1);
require_once 'Page.php';

class Fahrer extends page{
    protected function __construct(){
        parent::__construct();
    }

    public function __destruct(){
        parent::__destruct();
    }

    protected function getViewData():array{
        $orders = [];
        $req = "SELECT ordering.`ordering_id` FROM `ordering`";
        $res = $this->_database->query($req);
        if(!$res) throw new Exception("Fehler in Abfrage: ".$this->_database->error);

        while($record = $res->fetch_assoc()){   // loop through all addresses
            $tmp_orders = [];

            $status_query = "SELECT oa.status
                            FROM `ordered_article` oa
                            WHERE oa.ordering_id = {$record['ordering_id']}";

            $order_res = $this->_database->query($status_query);
            if(!$order_res) throw new Exception("Fehler in Abfrage: ".$this->_database->error);
            while($recordset = $order_res->fetch_assoc())   // fetch all orders of each address
                $tmp_orders[] = $recordset;

            $order_res->free();

            for($i=0; $i<count($tmp_orders); $i++){
                if($tmp_orders[$i]['status'] != 2 && $tmp_orders[$i]['status'] != 3) break;
                if($i == count($tmp_orders)-1)  // all order are ready
                {
                    $queryID = $this->_database->real_escape_string($record['ordering_id']);
                    $sql = "SELECT o.`address`, a.`name`, a.picture, a.price, oa.ordered_article_id, oa.status
                            FROM ordered_article oa
                            JOIN article a ON oa.article_id = a.article_id
                            JOIN ordering o ON oa.ordering_id = o.ordering_id
                            WHERE oa.ordering_id = $queryID";
                    $order_res = $this->_database->query($sql);
                    if(!$order_res) throw new Exception("Fehler in Abfrage: ".$this->_database->error);

                    $orders["{$record['ordering_id']}"] = [];
                    while($recordset = $order_res->fetch_assoc()) $orders["{$record['ordering_id']}"][] = $recordset;
                }
            }
        }
        $res->free();
        return $orders;
    }

    private function generate_form($id, $input): void{
        ?>
        <form action="Fahrer.php" method="POST" id="<?=$id?>">
            <input type="hidden" name="orderNumber" value="<?=$id?>">
            <label>
                <input type="radio" value="3" name="status" <?= $input['status']==3 ? 'checked disabled':'' ?> >unterwegs
            </label>
            <label>
                <input type="radio" name="status" value="4" <?= $input['status']==4 ? 'checked disabled':'' ?> >zugestellt
            </label>
            <input type="submit">
        </form>
        <?php
    }

    protected function generateView():void{
        $data = $this->getViewData();   //NOSONAR ignore unused $data
        $this->generatePageHeader('Fahrer', '');

        if(!$data){
            echo "Hier gibt es nichts zum ausliefern.";
        } else{
            foreach($data as $ordering_id => $orders){
                $totalPrice = 0.0;
                echo <<< HTML
                    <div>
                        <h2>BESTELLNUMMER: #$ordering_id</h2>\n
                HTML;
                foreach($orders as $order){
                    $totalPrice += $order['price'];
                    $picture = htmlspecialchars($order['picture']);
                    $name = htmlspecialchars($order['name']);
                    echo <<< HTML
                        <img
                        src="{$picture}"
                        alt="{$name}"
                        width="150"
                        height="150"
                        >
                        <span>$name</span>\n
                    HTML;
                }
                $adr = htmlspecialchars($orders[0]['address']);
                echo <<< HTML
                    <p>Adresse: $adr</p>
                    <p>Gesamtpreis: $totalPrice</p>\n
                HTML;
                $this->generate_form((int)$ordering_id, $orders[0]);
                echo "</div>";
            }
        }
        echo <<< HTML
            <hr>
            <div>
                    <a href="Bestellung.php">==&gt; Bestellung page</a>
                    <a href="Kunde.php">==&gt; Kunde page</a>
                    <a href="Baecker.php">==&gt; Bäcker page</a>
                </div>\n
        HTML;
        $this->generatePageFooter();
    }

    protected function processReceivedData():void{
        parent::processReceivedData();
        if($_SERVER['REQUEST_METHOD']=='POST'){
            if(isset($_POST['orderNumber'], $_POST['status'])){
                $address_id = $_POST['orderNumber'];
                $status = $_POST['status'];

                $req = "UPDATE ordered_article
                        SET `status` = $status
                        WHERE ordering_id = $address_id";
                $res = $this->_database->query($req);
                if(! $res) throw new Exception("Fehler in Abfrage: ".$this->_database->error);
            }
            header('Location: Fahrer.php');
            die;
        }
    }

    public static function main():void{
        try{
            $page = new Fahrer();
            $page->processReceivedData();
            $page->generateView();
        } catch (Exception $e){
            //header("Content-type: text/plain; charset=UTF-8");
            header("Content-type: text/html; charset=UTF-8");
            echo $e->getMessage();
        }
    }
}

Fahrer::main();
