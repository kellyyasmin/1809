<?php
class Mensagem {
    public function enviar() {
        echo "Enviando mensagem genérica...<br>";
    }
}

class Email extends Mensagem {
    public function enviar() {
        echo "Enviando Email.<br>";
    }
}

class SMS extends Mensagem {
    public function enviar() {
        echo "Enviando SMS.<br>";
    }
}

$m1 = new Email();
$m2 = new SMS();

$m1->enviar();
$m2->enviar();
?>
