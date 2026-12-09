# Programação orientada em Objetos (POO)

## Aula 01 - Introdução
Toda classe começa com letra Maiuscula
Todo método é camelCase.

explicação:

classe - a forma que vai ser a base de tudo 
    ex: pessoa

atributos - o que a pessoa tem, caracteristicas :
    - nome
    - cpf
    - idade

metodos - o que a pessoa faz, uma ação:
    - abrir algo
    - fechado
    - andar
    - desenhar

    - método construtor:
    na hora de criar um objeto ele obriga a conter todos os atributos que estão descritos no método 

objeto - coisa construida, o que veio apartir da base (classe) e possui os métodos e atributos 
    - helena é um objeto

exemplo:
pessoa é uma classe
possui nome, cpf, idade
ela anda, fala, brinca
e a helena é o objeto final, ela vem de uma classe (pessoa) que tem atributos (caracteristicas) e anda, fala e brinca (métodos)
---

## Aula 02 - Encapsulamento
1. O encapsulamento auxilia na proteção de atributos e métodos específicos.
    2. Tipos:
        - Público: Acessivel e editavel por qualquer parte do código +
        - Privado: Acessivel e editavel apenas pela propria classe. - 
        - Protegido: Acessivel e editavel apenas pela propria classe e herdeiros. #

- Exemplo:
    class Cliente{
    // atribuindo os atributos:
    private $nome;
 

métodos:
 acesspres para nome:
    public function getNome(){
        return $this->nome;
    }    

    public function setNome($n){
        $this->nome = $n;
    }
    }

## Aula 03 - Polimorfismo e Herança
cria uma classe e depois outras classes vão herdar a estrutura da classe mãe.

não tem limite de herança, uma classe pode herdar uma outra  classe assim surgindo as classes netas, que herdam classes que ja herdaram outras classes

uma classe que herda a outra é obrigada a utilizar o mesmo método da classe mãe, logo isso é o polimorfismo

na hora de criar um atributo tem que usar o protected para pode ser editado por quem herdou

## Aula 05 - Contrato
o contrato funciona como algo que pede os mesmo argumentos que estão no método
exemplo:

    public function __construct($no, $nas, $se, $est, $end, $te, $emi, $cag, $con, $cah, $sa) 

    protected function  __construct($no, $nas, $se, $est, $end, $te, $emi, $cag, $sa) 

    estes dois não possuem o mesmo contrato mesmo usando o mesmo método. Logo, se o contrato não for igual não em como fazer polimorfismo de verdade.
    