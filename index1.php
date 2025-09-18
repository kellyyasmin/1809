<?php
class Pessoa {
    public $nome;
    public $idade;
}
$p1 = new Pessoa();
$p1->nome = "Maria";
$p1->idade = 25;

$p2 = new Pessoa();
$p2->nome = "João";
$p2->idade = 30;

echo "Pessoa 1: $p1->nome - $p1->idade anos<br>";
echo "Pessoa 2: $p2->nome - $p2->idade anos";
?>
