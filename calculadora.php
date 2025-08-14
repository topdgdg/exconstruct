<?php

class Calculadora {

    public function __construct() {

    }

    public function somar($a, $b) {
        return $a + $b;
    }

    public function subtrair($a, $b) {
        return $a - $b;
    }

    public function multiplicar($a, $b) {
        return $a * $b;
    }

    public function dividir($a, $b) {
        return $a / $b;
    }
}

$cal = new Calculadora();
echo $cal->somar(10, 5);
echo "\n";
echo $cal->subtrair(10, 5);
echo "\n";
echo $cal->multiplicar(10, 5);
echo "\n";
echo $cal->dividir(10, 5);
echo "\n";

