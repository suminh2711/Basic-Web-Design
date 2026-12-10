<?php
class Student{
    public function __construct(
        public String $id,
        public String $name,
        public int $age   
    ) {
        if ($age<0) {
            throw new Exception("Age must be a positive number");
        }
    }   
    }
$student1 = new Student("SV001", "Nguyen Van A", 20);
echo"Sinh vien co ma : " .$student1->id." va ten: ".$student1->name." va tuoi: ".$student1->age;

?>
