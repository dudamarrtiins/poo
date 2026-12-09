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

    /*  aqui podia ser assim tbm:

    public function calcularPagamento() 
    {
        parent::__calcularPagamento();
        $total_salario = $this->valor_hora * $this->horas_trabalhadas;
        return "Salario liquido:  " .  number_format($this->total_salario - $this->desconto,2,"," ".");

    }

    para fazer com % é assim:

     public function calcularPagamento() 
    {
        parent::__calcularPagamento();
        $total_salario = $this->valor_hora * $this->horas_trabalhadas;
        $totalLiquido = $tota_salario - ($total_salario - ($total_salario * $this->descont0 / 100));
        return "Salario liquido:  " .  number_format($this->total_salario - $this->desconto,2,"," ".");

    */

}

/*$pj = new FuncionarioPJ("carlos", "12/10", "masculino", "solteiro", "endereco", "12345678",
"4/5", "dono", "12.456.789.000-00", "pequena", "ativa", "5.000", "nenhum", "10", "50");
echo $pj->getDados();
echo "Pagamento final R$: " . $pj->calcularPagamento();*/

?>