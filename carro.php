<?php

class Carro {


    public $marca;
    public $modelo;
    public $ano;
    public $cor;
    public $velocidade = 0;

    public function acelerar() {

        $this->velocidade += 10;

    }

    public function frear() {

        $this->velocidade -= 10;

    }

    public function exibirinfo() {

        echo "Marca: " . $this->marca . "<br>";

        echo "Velocidade: " . $this->velocidade . "<br>";

    }

}

    $c1 = new Carro();


    $c1->marca = "Fiat";
    $c1->modelo = "Uno";
    $c1->ano = 2010;
    $c1->cor = "Branco";

$c1->acelerar();

$c1->exibirinfo();




?>