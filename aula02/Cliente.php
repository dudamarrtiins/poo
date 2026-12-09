<?php 
// criando a classe
class Cliente{
    // atribuindo os atributos:
    private $nome;
    private $email;
    private $cpf;

// métodos:

public function __construct($n, $c) // para facilitar 
{
    $this->nome = $n;
    $this->cpf = $c;
}


// acessores para nome:
    public function getNome(){
        return $this->nome;
    }    

    public function setNome($n){
        $this->nome = $n;
    }

    // acessores para email:
    public function getEmail(){
        return $this->email;
    }

    public function setEmail($e){
        $this->email = $e;
    }

    // acessores para cpf:
    public function getCpf(){
        return $this->cpf;
    }

    public function setCpf($c){
        $this->cpf = $c;
    }

    public function mostrarCliente(){
        echo "Dados do cliente: \n";
        echo "Nome: {$this->nome} \n";
        echo "Email: {$this->email} \n";
        echo "CPF: {$this->cpf} \n";
    }
}

$c1 = new Cliente("duda", "504.106.778-44");
// $c1->setNome("duda"); - antes, como usavamos
$c1->setEmail("duda@gmail");
$c1->mostrarCliente();


?>