<?php

class ContaBancaria {
    private $titular;
    private $saldo;

    public function __construct($titular, $saldo) {
        $this->titular = $titular;
        $this->saldo = $saldo;
    }

    public function depositar($valor) {
        $this->saldo += $valor;
    }

    public function sacar($valor) {
        echo $this->titular;
        echo " O seu saldo original é " . $this->saldo;
        $this->saldo -= $valor; 
    }

    public function getSaldo() {
        echo " Seu saldo atual é " . $this->saldo;
    } 
}

$conta = new ContaBancaria("João Lanzarin" , 2000);
$conta->depositar(500);
$conta->sacar(1000);
$conta->getSaldo();