<?php
class Produto {
    public $nome;
    public $preco;

    public function aplicarDesconto($percentual) {
        $this->preco -= $this->preco * ($percentual / 100);
    }
}

$p = new Produto();
$p->nome = "Notebook";
$p->preco = 3000;
$p->aplicarDesconto(10);

echo "Produto: $p->nome - Preço com desconto: R$ $p->preco";
?>
