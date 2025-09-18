<?php
class ContaBancaria {
    public $saldo = 0;

    public function depositar($valor) {
        $this->saldo += $valor;
    }

    public function sacar($valor) {
        if($valor <= $this->saldo){
            $this->saldo -= $valor;
        } else {
            echo "Saldo insuficiente!<br>";
        }
    }

    public function exibirSaldo() {
        echo "Saldo atual: R$ $this->saldo<br>";
    }
}

$conta = new ContaBancaria();
$conta->depositar(1000);
$conta->sacar(250);
$conta->exibirSaldo();
?>
