<?php

class Circulo {


    public $raio;

    public function area() {
        return pi() * $this->raio * $this->raio;

    }

    public function perimetro()
     {
        return 2 * pi() * $this->raio;

    }

    public function exibirinfo() {
        
    echo "Área: " . $this->area() . "<br>";
        echo "Perímetro: " . $this->perimetro() . "<br>";
    }
}

    $c1 = new Circulo();

$c1->raio = 3;

$c1->exibirinfo();







?>