<?php
class Xe{
    public $mau;
    public $tocdo;
    public function chay():void{
        echo "Xe đang chạy với tốc độ" .$this->tocdo. "km/h";}
    }
$xe1 = new Xe();
$xe1->mau = "đỏ";
$xe1->tocdo = 100;
echo"Xe có màu: ".$xe1->mau." và tốc độ: ".$xe1->tocdo."km/h";

?>
