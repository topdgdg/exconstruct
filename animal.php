<?php

class Animal {
    public $nome;
    public $especie;

    public function __construct($nome, $especie) {
        $this->nome = $nome;
        $this->especie = $especie;
    }

    public function emitirSom() {
        echo "O animal " . $this->nome . " da especie " . $this->especie . " está fazendo um som estranho";
    }

}

$ani = new Animal("Pato-doméstico", "Anas platyrhynchos domesticus");
$ani->emitirSom();