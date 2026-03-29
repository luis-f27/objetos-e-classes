<?php


class Retangulo {

    public $largura;
   
    public $altura;

    public function area() {

        return $this->largura * $this->altura;

    }

    public function perimetro() {

        return 2 * ($this->largura + $this->altura);

    }

    public function exibirinfo() {

        echo "Área: " . $this->area() . "<br>";
        echo "Perímetro: " . $this->perimetro() . "<br>";

    }
}

$r1 = new Retangulo();

$r1->largura = 5;
$r1->altura = 3;

$r1->exibirinfo();





?>