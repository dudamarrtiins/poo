<?php 
require_once 'Funcionario.php';

class FuncionarioPJ extends Funcionario{
    private string $CNPJ;
    private string $porte_empresa;
    private string $situacao_cadastral;
    private string $capital;
    private string $objetivo_social;
    private $horas_trabalhadas;
    private $valor_hora;

      public function __construct($no, $nas, $se, $est, $end, $te, $emi, $cag, $cnpj, $por, $situ, $capi, $obj, $ho, $val)
    {
        parent::__construct($no, $nas, $se, $est, $end, $te, $emi, $cag, 0); // puxa o met cons da mãe
        $this->CNPJ = $cnpj;
        $this->porte_empresa = $por;
        $this->situacao_cadastral = $situ;
        $this->capital = $capi;
        $this->objetivo_social = $obj;
        $this->horas_trabalhadas = $ho;
        $this->valor_hora = $val;
    }

      public function getDados(){
    return "Nome: {$this->nome} \n Data de nascimento: {$this->nasc} \n Sexo: {$this->sexo}\n 
    Estado Civil: {$this->estado_civil} \n Endereço: {$this->endereco} \n Telefone: {$this->telefone}\n
    Data de emissão: {$this->emissao} \n Cargo: {$this->cargo}\n";
    }
    
    #[Override] //  pode deixar pq tem o return
    public function calcularPagamento()
    {
        return $this->horas_trabalhadas * $this->valor_hora;
    }



}


?>