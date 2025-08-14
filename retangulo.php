<?php

class Retangulo {
    public $largura;
    public $altura;

    public function __construct($largura, $altura) {
        $this->largura = $largura;
        $this->altura = $altura;
    }

    public function calcularArea() {
        return $this->largura * $this->altura;
    }

    public function calcularPerimetro() {
        return $this->largura + $this->altura;
    }
}

$reta = new Retangulo(10, 5);
echo $reta->calcularArea();
echo "\n";
echo $reta->calcularPerimetro();