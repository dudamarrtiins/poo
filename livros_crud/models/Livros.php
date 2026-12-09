<?php 

//criando a class
class Livros{
    private $Título;
    private $Editora;
    private $ISBN;

    // método construtor normal:
    public function __construct($Título, $Editora, $ISBN)
    {
        $this->Título = $Título;
        $this->Editora = $Editora;
        $this->ISBN = $ISBN;
    }



    /**
     * Get the value of nome
     */ 
    public function getNome()
    {
        return $this->Título;
    }

    /**
     * Get the value of email
     */ 
    public function getEmail()
    {
        return $this->Editora;
    }

    /**
     * Get the value of documento
     */ 
    public function getDocumento()
    {
        return $this->ISBN;
    }
}
?>