<?php
require_once 'FuncionarioCLT.php';
require_once 'FuncionarioPJ.php';

echo "Funcionario CLT:\n";

$funcCLT = new FuncionarioCLT("Marina Silva", "15/04/1995", "Feminino", "Solteira", 
"Rua das Flores, 123", "19999998888", "10/01/2020", "Desenvolvedora", "CLT Fixo", 40, 5000);
echo $funcCLT->getDados();
echo "\n Salario R$: " . $funcCLT->calcularPagamento();

echo "\n -------------------------------- \n";
echo "Funcionario PJ:\n";

$funcPJ = new FuncionarioPJ("Carlos Eduardo", "12/10/1988", "Masculino", "Solteiro", 
"Av. Central, 500", "19988887777", "04/05/2020", "Consultor TI", "12.456.789/0001-00", "Pequena", 
"Ativa", "50.000", "TI", 160, 50);
echo $funcPJ->getDados();
echo "Salario R$: " . $funcPJ->calcularPagamento();
?>