<?php 
require_once 'FuncionarioInterface.php';

abstract class FuncionarioRepository implements FuncionarioInterface{

    // metodos:

    #[Override]
    public function Cadastrar()
    {
        if($this->status){
            $this->status = true;
            return "Funcionario cadastrado!";
        }
    }

    #[Override]
    public function Demitir()
    {
        if($this->status){
            $this->status = false;
            return "Demitido";
        }
        
    }
}
?>