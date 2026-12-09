<?php 
// criando a class
class Livro{

    // atributos privados:
    private $titulo;
    private $autor;
    private $paginas;
    private $aberto;
    private $lido;


    // metodos:

    // metodo do construtor:
    public function __construct($t, $a, $b, $l){
        $this->titulo = $t;
        $this->autor = $a;
        $this->aberto = $b;
        $this->lido = $l;
    }

    // acessores para titulo:
    public function getTitulo(){
        return $this->titulo;
    }

    public function setTitulo($t){
        $this->titulo = $t;
    }

    // acessores para autor:
    public function getAutor(){
        return $this->autor;
    }

    public function setAutor($a){
        $this->autor = $a;
    }

    // acessores para paginas:
    public function getPaginas(){
        return $this->paginas;
    }

    public function setPaginas($p){
        $this->paginas =$p;
    }

    
    // acessores para aberto:
    public function getAberto(){
        return $this->aberto;
    }

    public function setAberto($b){
        $this->titulo = $b;
    }

    
    // acessores para titulo:
    public function getLido(){
        return $this->lido;
    }

    public function setLido($l){
        $this->lido = $l;
    }

    // metodo funcional 1:
    public function mostrarLivro(){
        echo "Dados do livro \n";
        echo "Titulo: {$this->titulo} \n";
        echo "Autor: {$this->autor} \n";
        echo "Páginas: {$this->paginas} \n";
    }

    // metodo funcional:
    public function abrirLivro(){ 
        if ($this->aberto) {
            echo "O livro '{$this->titulo}' esta aberto\n";
            $this->aberto = false;
        } else {
            echo "O livro '{$this->titulo}' esta sendo fechado\n";
            $this->aberto = true;

        }
    }

    // metodo funcional:
    public function lerLivro(){ 
        if ($this->lido) {
            echo "O livro '{$this->titulo}' já foi lido\n";
        } else {
            echo "O livro '{$this->titulo}' ainda não foi lido\n";
            

        }
    }

   
}

$l1 = new Livro("A aposta final", "Jennifer Lynn Barnes", "false", "true");
$l1->setPaginas("448");
$l1->mostrarLivro();
$l1->abrirLivro();
$l1->abrirLivro();
$l1->abrirLivro();
$l1->lerLivro();



?>