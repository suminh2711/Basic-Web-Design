<?php
class person{
    protected string $name;
    protected int $age;

    public function __construct(string $name, int $age){
        $this->name = $name;
        $this->age = $age;			
    }
    public function showInfo(): void {					
        echo "<p>Tên: " . $this->name . "</p>";			
        echo "<p>Tuổi: " . $this->age . "</p>";					
    }
}

?>
