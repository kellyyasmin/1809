<?php
class Livro {
    public $titulo;
    public $autor;

    public function __construct($titulo, $autor) {
        $this->titulo = $titulo;
        $this->autor = $autor;
    }

    public function exibir() {
        echo "Livro: '$this->titulo' - Autor: $this->autor<br>";
    }
}

$l = new Livro("Dom Casmurro", "Machado de Assis");
$l->exibir();
?>
