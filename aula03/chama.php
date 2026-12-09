<?php 
require_once 'ClientePF.php';
require_once 'ClientePJ.php';

// guarda cada c 
$c[0] = new ClientePF("Cliente Físico", " teste@fisica", "123.123.123-00");
$c[1] = new ClientePJ("Cliente Jurídico", "teste@juridico", "123-123-123/0001-12");

 
foreach($c as $cliente){
    echo $cliente->getDados();
} /*tem a lista que tem todos os clientes e se chama c, 
eu vou andar por essa lista c e pegar o nome de cada cliente e guardar em uma gavetinha particular chamada $cliente, e ai cada um ta separadinho e eu posso ler eles */
?>