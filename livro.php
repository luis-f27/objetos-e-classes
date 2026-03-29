<?php 




class Livro {

    public $titulo;
    public $autor;
    public $paginas;
    public $ano;

public function exibir() {
          echo "Título: " . $this->titulo . "<br>";
         echo "Autor: " . $this->autor . "<br>";
        echo "Páginas: " . $this->paginas . "<br>";
        echo "Ano: " . $this->ano . "<br>";
   
   
   
        }
}


$livro1 = new Livro();


$livro1->titulo = "O Pequeno Príncipe";

$livro1->autor = "Antoine de Saint-Exupéry";

$livro1->paginas = 96;

$livro1->ano = 1943;



$livro1->exibir();





?>