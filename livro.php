<?php

class Livro {
    private $titulo;
    private $autor;

    public function __construct($titulo, $autor) {
        $this->titulo = $titulo;
        $this->autor = $autor;
    }

    public function exibirDetalhes() {
        echo "O livro {$this->titulo} ";
        echo "é do autor {$this->autor}";
    }
}

$livro = new Livro("Cujo", "Stephen King");
$livro->exibirDetalhes();