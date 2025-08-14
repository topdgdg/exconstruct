<?php

class Usuario {
    public $nome;
    public $email;

    public function __construct($nome, $email) {
        $this->nome = $nome;
        $this->email = $email;
    }

    public function exibirInformacoes() {
        echo "O usuario " . $this->nome . " tem como email " . $this->email; 
    }
}

$usu = new Usuario("JL" , "joao.lanza@yahoo.respostas.mm");
$usu->exibirInformacoes();