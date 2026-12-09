<?php 
class Produto { // cria a classe (forma)
    // atributos:
    public string $nome;
    public float $preco;

    public function mostrarProdutos(){ // metodo, 
        echo "\n Dados do Produto: <br>";
        echo "nome: " . $this->nome . "<br>"; // não tem $ pois eu chamo um atributo
        echo "preço: " . $this->preco . "<br>"; 
        // $this serve para especificar, o this vai mostrar para o objeto qual dado/atributo pertence a ele, por exemplo o $this mostra para o $p1 qual dado pertence a ele, assim ele não mistura o dado dele com o $p2

        // dava para fazer assim: echo "\n produto: {$this->nome}"; o código fica mais limpo
    }
} 

// aqui cria os objetos
    // p1: obj 1
$p1 = new Produto;
// atribuindo um atributo
$p1->nome = "Caderno";
$p1->preco = 20;
$p1->mostrarProdutos(); // mostra os dados, chamando um metodo

    // p2: obj 2
$p2 = new Produto;
$p2->nome = "Agenda";
$p2->preco = 10;
$p2->mostrarProdutos(); // mostra os dados



/* Respostas:
Eu criaria uma classe chamado pessoa, com os seguintes atributos:

class Pessoa {
    public $nome;
    public $telefone;
    public $cpf
}

as novas classe podem herdar a classe pessoa, ai as novas classes filhas podem adicionar atributos que façam sentido apenas para elas se for preciso, em funcionarios seriam adicionados atributos como:

    - $salario
    - $cargo
*/
?>



