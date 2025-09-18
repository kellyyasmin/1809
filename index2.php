<?php
class Carro {
    public $marca;
    public $modelo;
    public $ano;

    public function exibirInfo() {
        echo "Carro: $this->marca $this->modelo ($this->ano)<br>";
    }
$carro = new Carro();
$carro->marca = "Toyota";
$carro->modelo = "Corolla";
$carro->ano = 2020;
$carro->exibirInfo();
?>
