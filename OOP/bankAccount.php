<?php
class BankAccount{
    private float $balance = 0;
    public function deposit(float $amount): void{
        if ($amount >= 0) {
            throw new Exception("Số tiền gửi phải là số dương.");            
        }
        $this->balance += $amount;
    }
    public function getBalance (): float{
        return $this->balance;
    }
}
?>
