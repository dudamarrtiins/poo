<?php 
require_once 'Funcionario.php';

class FuncionarioCLT extends Funcionario{
    private string $carga_horaria;
    private string $contrato;
    // dava para por o desconto aqui


      public function __construct($no, $nas, $se, $est, $end, $te, $emi, $cag, $con, $cah, $sa) // é aqui que eu adiciono
    {
        parent::__construct($no, $nas, $se, $est, $end, $te, $emi, $cag, $sa); // puxa o metodo construtor da classe mãe
        $this->carga_horaria = $cah;
        $this->contrato = $con;
        // tira o return pq não tem nada para retornar
    }

      public function getDados(){
    return "Nome: {$this->nome} \n Data de nascimento: {$this->nasc} \n Sexo: {$this->sexo}\n Estado Civil: {$this->estado_civil} 
    \n Endereço: {$this->endereco} \n Telefone: {$this->telefone}\n Data de emissão: {$this->emissao} \n Cargo: {$this->cargo}\n
    Carga de trabalho: {$this->carga_horaria} \n Tipo de Contrato:: {$this->contrato}";

    }
  
    
    public function calcularPagamento() // reescrevendo o método/ poli
    {
        return (float)$this->salario * 0.86;
    }


}


?>