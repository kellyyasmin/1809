<?php
class Funcionario {
    public function calcularBonus() {
        return 0;
    }
}

class Gerente extends Funcionario {
    public function calcularBonus() {
        return 2000;
    }
}

class Estagiario extends Funcionario {
    public function calcularBonus() {
        return 500;
    }

$g = new Gerente();
$e = new Estagiario();

echo "Bônus do Gerente: R$ ".$g->calcularBonus()."<br>";
echo "Bônus do Estagiário: R$ ".$e->calcularBonus()."<br>";
?>
