<?php 

require_once 'FuncionarioRepository.php';
// criando a clase:
abstract class Funcionario extends FuncionarioRepository{
    protected $nome;
    protected $nasc;
    protected $sexo;
    protected $estado_civil;
    protected $endereco;
    protected $telefone;
    protected $emissao;
    protected $cargo;
    protected $salario;
    protected $status;

    // método construtor:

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
    $this->salario = true;

    
}

}

?>
