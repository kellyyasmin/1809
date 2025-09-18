<?php
class Animal {
    public function falar() {
        echo "Som genérico.<br>";
    }
}

class Cachorro extends Animal {
    public function falar() {
        echo "Au au!<br>";
    }
}

class Gato extends Animal {
    public function falar() {
        echo "Miau!<br>";
    }
  }

class Passaro extends Animal {
    public function falar() {
        echo "Piu piu!<br>";
    }
}
$animais = [new Cachorro(), new Gato(), new Passaro()];

foreach ($animais as $a) {
    $a->falar(); // Polimorfismo
}
?>
