<?php 
// criando a classe TV

/* importa a classe ControleInterface
    - por ser interface não tem como estender uma classe
    e tem que usar todo os métodos funcionais */

require_once 'ControleInterface.php';

// criando a classe
class TV extends ControleRepository{
    // é obrigado a implementar os mesmos métodos do ControleInterface
    private bool $status;
    private int $volume;
    private int $canal;

    // métodos:

    public function __construct()
    { // começa assim
        $this->status = false; // desligada(false)
        $this->volume = 25;
        $this ->canal = 400;
    }


} 


?>