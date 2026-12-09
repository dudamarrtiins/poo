<?php 

// criando a classe
class Produto{
    // os atributos:
    private $nome;
    private $preco;

    // métodos:
    public function __construct($n, $p)
    {
        $this->nome = $n;
        $this->preco = $p;
    }

    // coisinhas do nome:
    public function getNome(){
        return $this->nome;
    }

    public function setNome($n){
        $this->nome = $n;
    }

    // coisinhas do preco:
    public function getPreco(){
        return $this->preco;
    }

    public function setPreco($p){
        $this->preco = $p;
    }

    // metodo de mostrar:
    public function mostrarProduto(){
        echo "\n Dados do produto \n";
        echo " Nome: {$this->nome} \n";
        echo "Preço: {$this->preco} \n";
    }
}

$p1 = new Produto("Esmalte", "5");
$p1->mostrarProduto();

$p1 = new Produto("Creme de Pentear", "10");
$p1->mostrarProduto();


/*
----

🔹 EXERCÍCIOS DE APROPRIAÇÃO

- Explique a diferença entre public e private.
 o atributo privado apenas a classe em que ele esta pode modificalo, já o o public qualquer um pode modificalo

- O que acontece se tentarmos acessar um atributo private fora da classe?
vai dar erro, não tem como acessar um atributo privado fora de sua classe

- Qual a função do construtor?
o método construtor serve para facilitar o código, quando o objeto for criado ele não é criado
vazio pq ja vem definido quando criado, e tbm deixa os atributos obrigatorios. 

----


🔹 DESAFIO PROFISSIONALA
empresa quer validar o CPF antes de salvar.

- Onde essa validação deve ficar?
    - no formulário? não, pois não é seguro
    - no setter? sim
    - direto no atributo? não

*/
?>