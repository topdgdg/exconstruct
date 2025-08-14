<?php

class Pedido {
    private $total;

    public function __construct() {
        $this->total = 0;
    }

    public function adicionarItem($preco) {
        $this->total += $preco; 
    }   

    public function getTotal() {
        echo "O total do seu pedido é " . $this->total;
    }
}

$ped = new Pedido();
$ped->adicionarItem(15.50);
$ped->adicionarItem(20);
$ped->adicionarItem(102);
$ped->getTotal();