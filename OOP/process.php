<?php
Class xuly{
    public $name;
    public $age;
    public function __construct($name, $age){
        $this->name = $name;
        $this->age = $age;
    }
    public function showInfo(): void {
        echo "<div>";
        echo "<p> Tên: {$this->name} </p>";
        echo "<p> Tuổi: {$this->age} </p>";
        echo "</div>";
    }
}
?>