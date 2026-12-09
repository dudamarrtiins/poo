<?php 
/* 
🔹 EXERCÍCIOS DE APROPRIAÇÃO
Explique com suas palavras o que é herança.
herança é quando existe uma classe mãe e as outras classes vão herdar os atributuos e métodos dessa classe mãe, 
assim o código fica mais limpo e mais organizado.

Qual a diferença entre private e protected?
o  privado é um atributo que apenas a classe que o pertecem pode o alterar, 
já o protected é editavel apenas para a classe mãe e sues herdeiros.

O que significa sobrescrever um método?
quanto uma classe herda um método ela não precisa trabalhar exatamente da forma
 em que o método vem da classe mãe, assim basta "reescrever" esse método.
*/

// criando a clase:
abstract class Funcionario{
    protected $nome;
    protected $nasc;
    protected $sexo;
    protected $estado_civil;
    protected $endereco;
    protected $telefone;
    protected $emissao;
    protected $cargo;
    protected $salario;

protected function  __construct($no, $nas, $se, $est, $end, $te, $emi, $cag, $sa) {
    $this->nome = $no;
    $this->nasc = $nas;
    $this->sexo = $se;
    $this->estado_civil = $est;
    $this->endereco = $end;
    $this->telefone = $te;
    $this->emissao = $emi;
    $this->cargo = $cag;
    $this->salario = $sa;

    
}

protected function calcularPagamento(){
    return $this->salario;

}
/* eu podia ter feito assim:
protected function calcularPagamento(){ }*/

protected function getDados(){}
/* aqui eu podia ter feito assim:

return "Nome: {$this->nome} \n Data de nascimento: {$this->nasc}
\n Sexo: {$this->sexo}\n Estado Civil: {$this->estado_civil} 
\n Endereço: {$this->endereco} \n Telefone: {$this->telefone}
\n Data de emissão: {$this->emissao} \n Cargo: {$this->cargo}\n
Carga de trabalho: {$this->carga_horaria} \n Tipo de Contrato:: {$this->contrato}";} 

assim copia isso aqui menos

-----------------
nessa parte de retornar o salario da para fazer para converter a moeda
$s = number_format($this->salario,2,",",".")
ai aqui no return fica assim:
salario: {$s}
*/

}

/*

🔹 DESAFIO PROFISSIONAL
A empresa quer adicionar Cliente Internacional no futuro.
Perguntas:

O código atual suporta essa mudança?
acho que sim

O que precisa ser feito?
é só criar uma nova classe chamada "FuncionarioIn" que vai herdar a classe mãe "Funcionario"

Onde entra o polimorfismo?
o método de pagamento vai ser diferente, logo sera preciso reescrever o método assim como foi feito nas outras classes.
*/
?>
