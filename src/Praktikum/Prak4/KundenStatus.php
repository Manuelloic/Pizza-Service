<?php declare(strict_types=1);
require_once 'Page.php';

session_start();

class KundenStatus extends Page{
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
            $req = "SELECT a.`name`, a.`price`, oa.ordered_article_id, oa.`status`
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

    protected function generateView(){
        $data = $this->getViewData();
        $serializedData = json_encode($data);

        header('Content-Type: application/json; charset=UTF-8');
        echo $serializedData;
    }

    public static function main(){
        try{
            $page = new KundenStatus();
            $page->processReceivedData();
            $page->generateView();
        } catch (Exception $e){
            //header("Content-type: text/plain; charset=UTF-8");
            header("Content-type: text/html; charset=UTF-8");
            echo $e->getMessage();
        }
    }
}

KundenStatus::main();