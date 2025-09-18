<?php
class Animal {
    public function falar() {
        echo "O animal faz um som.<br>";
    }
}

class Cachorro extends Animal {
    public function falar() {
        echo "O cachorro late: Au au!<br>";
    }
}

class Gato extends Animal {
    public function falar() {
        echo "O gato mia: Miau!<br>";
    }
}

$a1 = new Cachorro();
$a2 = new Gato();

$a1->falar();
$a2->falar();
?>
