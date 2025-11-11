<?php declare(strict_types=1);
require_once 'Page.php';

class Kunde extends page{
    protected function __construct(){
        parent::__construct();
    }

    public function __destruct(){
        parent::__destruct();
    }

    protected function getViewData():array{
        $orderings = [];
        $req = "SELECT a.`name`, a.`price`, o.ordering_time, oa.`status`
                FROM `article` a, `ordering` o, `ordered_article` oa
                WHERE a.article_id=oa.article_id AND o.ordering_id=oa.ordering_id
                ORDER BY ordering_time";
        $res = $this->_database->query($req);
        if(!$res) throw new Exception("Fehler in Abfrage: ".$this->_database->error);

        while($record = $res->fetch_assoc()){
            $orderings[] = $record;
        }

        $res->free();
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
            $STATUS = ['BESTELLT', 'IM OFEN', 'FERTIG', 'UNTERWEGS', 'ZUGESTELLT'];
            echo <<< HTML
                <table>
                    <tr>
                        <th>Article</th>
                        <th>Price</th>
                        <th>ordering_time</th>
                        <th>Status</th>
                    </tr>\n
            HTML;

            foreach($data as $order){
                echo <<< HTML
                        <tr>
                            <td>{$order['name']}</td>
                            <td>{$order['price']}€</td>
                            <td>{$order['ordering_time']}</td>
                            <td>{$STATUS[ (int)$order['status'] ]}</td>
                        </tr>\n
                HTML;
            }
            echo "</table>\n";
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
