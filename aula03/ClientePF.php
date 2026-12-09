<?php 
require_once 'Cliente.php'; // chama a classe mãe
// class x extends x
// mostrar que uma é extenção da outra
class ClientePF extends Cliente{
    private string $cpf; // só essa classe tem acesso e eu estou criando um novo atributo

    public function __construct(string $n, string $e, string $c)
    {
        parent::__construct($n, $e); // puxa o met cons da mãe
        $this->cpf =$c;
    }

    // poli
    public function getDados(){
        return "Nome: {$this->nome} \n E-mail: {$this->email} \n CPF: {$this->cpf} \n";
    }

   /* public function getDados()
    {
        parent::getDados();
        return "Nome: {$this->nome}\n
        email: {$this->email}\n";
    }
        
    $pf = new ClientePF("duda", "duda@gmail", "50410677833");
    echo $pf->getDados(); */
    
}
?>