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
        $data = [];
        $req = "SELECT o.`ordering_time`, o.`address`, a.`name`, oa.`status`, oa.ordered_article_id
                FROM `article` a, `ordering` o, `ordered_article` oa
                WHERE a.article_id=oa.article_id AND o.ordering_id=oa.ordering_id
                HAVING `status`<3
                ORDER BY `ordering_time`, `address`";
        $res = $this->_database->query($req);
        if(!$req) throw new Exception("Fehler in Abfrage: ".$this->_database->error);
        while($record = $res->fetch_assoc()){
            $data[] = $record;
        }

        $res->free();
        return $data;
    }

    private function generateStatusField($dt){
        for($i=0;$i<3;$i++){
            ?>
            <!-- <input type="radio" name="<?=$dt['ordered_article_id']?>" value="<?=$i?>" <?=$i<=$dt['status'] ? 'disabled':''?> <?=$i==$dt['status'] ? 'checked':''?> ><?=$i?> -->
            <input type="radio" name="<?=$dt['ordered_article_id']?>" value="<?=$i?>" <?=$i==$dt['status'] ? 'disabled checked':''?> ><?=$i?>
            <?php
        }
    }

    private function generateRow($dt){
?>
            <tr>
                <td><?= $dt['ordering_time'] ?></td>
                <td><?= $dt['address'] ?></td>
                <td><?= $dt['name'] ?></td>
                <td>
                    <?php $this->generateStatusField($dt); ?>
                </td>
            </tr>
<?php
    }
    protected function generateView():void{
        $data = $this->getViewData();   //NOSONAR ignore unused $data
        $this->generatePageHeader('Bäcker');

        if(!$data){
            echo "Hier gibt es nichts zum backen.";
        } else{
            ?>
            <form action="Baecker.php" method="POST">
                <table>
                    <tr>
                        <th>Ordering_time</th>
                        <th>Article</th>
                        <th>Address</th>
                        <th>Status</th>
                    </tr>
                    <?php foreach($data as $row) $this->generateRow($row); ?>
                </table>
                <input type="reset" value="Alle Löschen">
                <input type="submit" value="Apply change">
            </form>
        <?php
        }
        $this->generatePageFooter();
    }

    protected function processReceivedData():void{
        parent::processReceivedData();
        if($_SERVER['REQUEST_METHOD']=='POST'){
            foreach($_POST as $key=>$value){
                $req = "UPDATE ordered_article
                        SET `status` = $value
                        WHERE ordered_article_id = $key";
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
