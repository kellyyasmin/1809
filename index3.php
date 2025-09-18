<?php
class Aluno {
    private $nome;
    private $nota;

    public function setNome($nome) { $this->nome = $nome; }
    public function getNome() { return $this->nome; }

    public function setNota($nota) { $this->nota = $nota; }
    public function getNota() { return $this->nota; }
}

$aluno = new Aluno();
$aluno->setNome("Carlos");
$aluno->setNota(9.5);

echo "Aluno: ".$aluno->getNome()." - Nota: ".$aluno->getNota();
?>
