<?php 
require_once 'Cliente.php'; // chama a classe mão
// class x extends x
// mostrar que uma é extenção da outra
class ClientePJ extends Cliente{
    private string $cnpj; // só essa classe tem acesso

    // metodo construtor:
    public function __construct(string $n, string $e, string $c)
    {
        parent::__construct($n, $e); // puxa o met cons da mãe
        $this->cnpj =$c;
    }

    // poli
    public function getDados(){
        return "Nome: {$this->nome} \n E-mail: {$this->email} \n CNPJ: {$this->cnpj} \n";
    }

     /* public function getDados()
    {
        parent::getDados();
        return "Nome: {$this->nome}\n
        email: {$this->email}\n
        cnpj: {$this->cnpj}\n";
    }
        
    $pj = new ClientePJ("duda"*, "duda@gmail", "50410677833");
    echo $pf->getDados(); */
    
}
?>