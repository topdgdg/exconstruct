<?php

class Circulo {
    public $raio;

    public function __construct($raio) {
        $this->raio = $raio;
    }

    public function calcularArea() {
        return round($this->raio * $this->raio * M_PI);
    }

    public function calcularCircunferencia() {
        return round($this->raio * M_PI * 2);
    }
}

$cir = new Circulo(5);
echo $cir->calcularArea();
echo "\n";
echo $cir->calcularCircunferencia();