<?php

class Produto {
    public $nome;
    private $preco;
    

    public function __construct($nome, $preco) {
        $this->nome = $nome;
        $this->preco = $preco;
    }

    public function getPreco() {
        echo "O produto " . $this->nome . " está com o preço de " . $this->preco;
    }

    public function setPreco($valor) {
        $this->preco = $valor;
    }
}

$pro = new Produto("Samsung Z Flip6", 3329);
$pro->setPreco(3329);
$pro->getPreco();