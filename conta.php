<?php


class Conta {


    public $numero;
    public $titular;
    public $saldo = 0;

    public function depositar($valor)
     {
        $this->saldo += $valor;

    }

    public function sacar($valor)
     {
        $this->saldo -= $valor;

    }

    public function exibirinfo() 
    {
        echo "Titular: " . $this->titular . "<br>";

        echo "Saldo: " . $this->saldo . "<br>";

    }
}

  $c1 = new Conta();

$c1->numero = 1;
 $c1->titular = "Carlos";

 $c1->depositar(100);
$c1->sacar(30);

$c1->exibirinfo();





?>