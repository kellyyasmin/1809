<?php
class Pagamento {
    public function processar() {
        echo "Processando pagamento genérico...<br>";
    }
}

class CartaoCredito extends Pagamento {
    public function processar() {
        echo "Pagamento realizado com Cartão de Crédito.<br>";
    }
}

class Boleto extends Pagamento {
    public function processar() {
        echo "Pagamento realizado com Boleto.<br>";
    }
}

$p1 = new CartaoCredito();
$p2 = new Boleto();

$p1->processar();
$p2->processar();
?>
