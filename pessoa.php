<?php

class Pessoa {
    public $nome;
    public $idade;

    public function __construct($nome, $idade) {
        $this->nome = $nome;
        $this->idade = $idade;
    }

    public function dizerOla() {
        echo "Ola meu nome é " . $this->nome . " e tenho " . $this->idade;
    }
}

$pes = new Pessoa("Augusto", 22);
$pes->dizerOla();