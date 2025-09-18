<?php
class Usuario {
    private $senha;

    public function __construct($senha) {
        $this->senha = $senha;
    }

    public function validarSenha($senhaDigitada) {
        if ($senhaDigitada === $this->senha) {
            echo "Senha correta!<br>";
        } else {
            echo "Senha incorreta!<br>";
        }
    }
}

$u = new Usuario("12345");
$u->validarSenha("12345");
$u->validarSenha("54321");
?>
