<?php declare(strict_types=1);
require_once 'Page.php';

class Home extends page{
    protected function __construct(){
        parent::__construct();
    }

    public function __destruct(){
        parent::__destruct();
    }

    protected function getViewData():array{
        return [];
    }

    protected function generateView():void{
        $data = $this->getViewData();   //NOSONAR ignore unused $data
        $this->generatePageHeader('Übersicht');

        echo <<< HTML
        <ul>
            <li><a href="http://localhost/Praktikum/Prak2/Bestellung.php">Bestellung</a></li>
            <li><a href="http://localhost/Praktikum/Prak2/Kunde.php">Kunde</a></li>
            <li><a href="http://localhost/Praktikum/Prak2/Baecker.php">Bäcker</a></li>
            <li><a href="http://localhost/Praktikum/Prak2/Fahrer.php">Fahrer</a></li>
        </ul>
        HTML;

        $this->generatePageFooter();
    }

    protected function processReceivedData():void{
        parent::processReceivedData();
    }

    public static function main():void{
        try{
            $page = new Home();
            $page->processReceivedData();
            $page->generateView();
        } catch (Exception $e){
            //header("Content-type: text/plain; charset=UTF-8");
            header("Content-type: text/html; charset=UTF-8");
            echo $e->getMessage();
        }
    }
}

Home::main();
