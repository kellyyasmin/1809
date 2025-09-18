<?php
class Veiculo {
    public $velocidadeMaxima;
}

class Carro extends Veiculo {}
class Moto extends Veiculo {}

$c = new Carro();
$c->velocidadeMaxima = 180;

$m = new Moto();
$m->velocidadeMaxima = 220;

echo "Carro - Velocidade Máxima: $c->velocidadeMaxima km/h<br>";
echo "Moto - Velocidade Máxima: $m->velocidadeMaxima km/h<br>";
?>
