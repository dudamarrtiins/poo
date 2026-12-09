<?php 
class Cliente { // cria a classe (forma)
    // atributos:
    public string $nome;
    public int $idade;
    public float $peso;

    public function __construct(string $nome, int $idade, float $peso){
        $this->nome = $nome;
        $this->idade = $idade;
        $this->peso = $peso;
        $this->cadastrar();
    }

    public function cadastrar(){
        echo "Cliente {$this->nome} cadastrado com sucesso! ";
    }

    public function mostrarDados(){
        echo "\n Dados do cliente: <br>";
        echo "nome: " . $this->nome . "<br>"; // não tem $ pois eu chamo um atributo
        echo "idade: " . $this->idade . "<br>"; // o . "\n" é so para pular linha
        echo "peso: " . $this->peso . "<br>";
        // a estrutura é assim: echo $this->xx
    }
} 

/*$c1 = new Cliente;
    essa linha de cima é responsavel por criar o objeto
$c1->nome = "miga lu";
$c1->idade = 16;
$c1->peso = 50;
$c1->mostrarDados();*/

// metodo do construtor:
?>

