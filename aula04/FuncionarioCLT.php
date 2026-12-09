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
    /* se eu tivesse feito o getDados daquele jeito no funcionario, aqui tinha ficado diferente:
    igual ao construtor, so que desse jeito eu podia ter deixado o return, pq o return vai retornar o que ta la no met*/

    
    public function calcularPagamento() // reescrevendo o método/ poli
    {
        return (float)$this->salario * 0.86;
    }

    /* aqui fica igual o construtor:
    
    public function calcularPagamento() 
    {
        parent::__calcularPagamento();
        return "Salario liquido:  " .  number_format($this->salario - $this->desconto,2,"," ".");

        * vai pegar o salario e tirar o desconto
    }
     */


}

/*$clt = new FuncionarioCLT("camila", "04/07", "feminino", "solteira", 
"senai", "14981072524", "04/11", "estudante", 4000, 12, "fixo");
echo $clt->getDados();
echo $clt->calcularPagamento();

$yu = new FuncionarioCLT("duda2", "12/4", "f", "solt", "casa", "123", "12/8", "dev", "fixo", 10, 400);
echo $yu->getDados();
echo "\n pagamento final R$" . $yu->calcularPagamento();*/


?>