<?php 
require_once 'FuncionarioInterface.php';

abstract class FuncionarioRepository implements FuncionarioInterface{

// método de mostrar dados:
    #[Override]
    public function getDados()
    {
    
        return "Nome: {$this->nome} \n Data de nascimento: {$this->nasc} \n Sexo: {$this->sexo}\n Estado Civil: {$this->estado_civil} 
        \n Endereço: {$this->endereco} \n Telefone: {$this->telefone}\n Data de emissão: {$this->emissao} \n Cargo: {$this->cargo}\n
        Carga de trabalho: {$this->carga_horaria} \n Tipo de Contrato:: {$this->contrato}";
    }

    // método de cadastrar:
     #[Override]
    public function Cadastrar()
    {
        if($this->status){
            $this->status = true;
            return "Funcionario cadastrado!";

        }else{
            $this->status = true;
            return "Demitido";
        }
    }

    // metodo de demitir
    #[Override]
    public function Demitir()
    {
        if($this->status){
            $this->status = false;
            return "Demitido";

        }else{
            $this->status = true;
            return "";
        }
        
    }
}
?>