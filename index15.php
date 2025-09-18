<?php
class Ingresso {
    public $preco;
    public function __construct($preco) {
        $this->preco = $preco;
    }
}

class IngressoVIP extends Ingresso {
    public function exibirPreco() {
        echo "Ingresso VIP - Preço: R$ ".($this->preco + 50)."<br>";
    }
}

class IngressoNormal extends Ingresso {
    public function exibirPreco() {
        echo "Ingresso Normal - Preço: R$ ".$this->preco."<br>";
    }

$v = new IngressoVIP(100);
$n = new IngressoNormal(100);

$v->exibirPreco();
$n->exibirPreco();
?>
