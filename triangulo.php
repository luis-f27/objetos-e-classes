<?php


class Triangulo {


     public $base;
     public $altura;

      public function area() {
            return ($this->base * $this->altura) / 2;
    }

       public function exibirinfo() 
       {
         echo "Área: " . $this->area() . "<br>";
    }
}

 $t1 = new Triangulo();

$t1->base = 10;
$t1->altura = 5;

$t1->exibirinfo();






?>