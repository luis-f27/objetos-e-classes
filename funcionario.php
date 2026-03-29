<?php


   class Funcionario {

     public $nome;
     public $cargo;
     public $salario;
    public $ano_admissao;

    
    public function salarioAnual() {

        
    return $this->salario * 12;

    }

    public function exibirinfo() {


        echo "Nome: " . $this->nome . "<br>";
        echo "Cargo: " . $this->cargo . "<br>";
        echo "Salário anual: " . $this->salarioAnual() . "<br>";
    }
}


     $f1 = new Funcionario();

$f1->nome = "João";
$f1->cargo = "Programador";
$f1->salario = 2000;
$f1->ano_admissao = 2020;


$f1->exibirinfo();





?>