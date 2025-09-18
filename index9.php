<?php
class Calculadora {
    public function somar($a, $b) { return $a + $b; }
    public function subtrair($a, $b) { return $a - $b; }
    public function multiplicar($a, $b) { return $a * $b; }
    public function dividir($a, $b) { return $b != 0 ? $a / $b : "Divisão por zero!"; }
}

$c = new Calculadora();
echo "Soma: ".$c->somar(10,5)."<br>";
echo "Subtração: ".$c->subtrair(10,5)."<br>";
echo "Multiplicação: ".$c->multiplicar(10,5)."<br>";
echo "Divisão: ".$c->dividir(10,5)."<br>";
?>
