<?php 
// criando a classe abstrada - não pode estanciar/criar objeto!
abstract class Cliente{
    protected string $nome;
    protected string $email;

    protected function __construct(string $n, string $e)
    {
        $this->nome = $n;
        $this->email = $e;
    }

    protected function getDados(){}

    /*ele tinha feito assim antes: 
    public function getDados(){
        return "Nome: {$this->nome} . \n  E-mail: {$this->email}";
    } */
}
?>