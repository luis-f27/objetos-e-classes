<?php




    class Produto {

        public $nome;
        public $preco;
        public $quantidade;

    public function exibirinfo() 
    {
            echo "Nome: " . $this->nome . "<br>";
            echo "Preço: " . $this->preco . "<br>";
            echo "Quantidade: " . $this->quantidade . "<br>";
    }
}

    $p1 = new Produto();

    $p1->nome = "Mouse";
    $p1->preco = 50;
    $p1->quantidade = 10;

$p1->exibirinfo();





?>