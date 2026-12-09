<?php 
require_once 'TV.php';

$tv = new TV();
echo $tv->ligar();
sleep(2);
echo $tv->subirCanal();
sleep(2);
echo $tv->aumentarVol();
sleep(2);
echo $tv->descerCanal();
sleep(2);
echo $tv->descerCanal();
sleep(2);
echo $tv->mutar();
sleep(2);
echo $tv->ligar();

?>