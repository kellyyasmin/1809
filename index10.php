<?php
class Retangulo {
    public $base;
    public $altura;

    public function calcularArea() {
        return $this->base * $this->altura;
    }

    public function calcularPerimetro() {
        return 2 * ($this->base + $this->altura);
    }

$r = new Retangulo();
$r->base = 5;
$r->altura = 10;

echo "Área: ".$r->calcularArea()."<br>";
echo "Perímetro: ".$r->calcularPerimetro()."<br>";
?>
