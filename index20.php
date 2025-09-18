<?php
class Livro {
    public $titulo;
    public $autor;

    public function __construct($titulo, $autor) {
        $this->titulo = $titulo;
        $this->autor = $autor;
    }

class Biblioteca {
    public $livros = [];

    public function adicionarLivro($livro) {
        $this->livros[] = $livro;
    }

    public function listarLivros() {
        foreach ($this->livros as $l) {
            echo "Livro: '$l->titulo' - Autor: $l->autor<br>";
        }
    }
}

$b = new Biblioteca();
$b->adicionarLivro(new Livro("O Senhor dos Anéis", "J.R.R. Tolkien"));
$b->adicionarLivro(new Livro("1984", "George Orwell"));
$b->listarLivros();
?>
