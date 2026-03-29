<?php

class Pessoa {


    public $nome;
    public $idade;

    public function exibirinfo() 
    {
        echo "Nome: " . $this->nome . "<br>";
                                                                 
        echo "Idade: " . $this->idade . "<br>";
    }

}

 $p1 = new Pessoa();

 $p1->nome = "Ana";
 $p1->idade = 20;

 $p1->exibirinfo();




 ?>