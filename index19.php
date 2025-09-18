<?php
class Produto {
    public $nome;
    public $preco;

    public function __construct($nome, $preco) {
        $this->nome = $nome;
        $this->preco = $preco;
    }
}

class Loja {
    public $produtos = [];

    public function adicionarProduto($produto) {
        $this->produtos[] = $produto;
    }

    public function listarProdutos() {
        foreach ($this->produtos as $p) {
            echo "Produto: $p->nome - R$ $p->preco<br>";
        }
    }

$l = new Loja();
$l->adicionarProduto(new Produto("Camisa", 50));
$l->adicionarProduto(new Produto("Calça", 120));
$l->listarProdutos();
?>
