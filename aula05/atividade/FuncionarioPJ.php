<?php 
require_once 'FuncionarioInterface.php';
require_once 'FuncionarioRepository.php';

class FuncionarioPJ extends FuncionarioRepository{
    private bool $status;

    // método:

    public function __construct()
    {
        $this->status = true;
        echo "foi";
    }
} 
?>