<?php


class Aluno {


    public $nome;
    public $nota1;
    public $nota2;

    public function media() {

        return ($this->nota1 + $this->nota2) / 2;

    }

    public function situacao() {

        if ($this->media() >= 6)
         {
            return "Aprovado";
        } else {   

                return "Reprovado";

        }


    }


     public function exibirinfo() {
         echo "Nome: " . $this->nome . "<br>";
        echo "Média: " . $this->media() . "<br>";
        echo "Situação: " . $this->situacao() . "<br>";
    }
}

    $a1 = new Aluno();

        $a1->nome = "Maria";
    $a1->nota1 = 7;
    $a1->nota2 = 5;

    $a1->exibirinfo();



    ?>