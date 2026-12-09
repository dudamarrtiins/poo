<?php 
require_once 'FuncionarioPJ.php';

$pj = new FuncionarioPJ();
echo $pj->Cadastrar();
echo $pj->Demitir();
?>