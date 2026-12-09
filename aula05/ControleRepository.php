<?php 
require_once 'ControleInterface.php';

abstract class ControleRepository implements ControleInterface{

        #[Override]
    public function ligar()
    {
        if($this->status){ // deixa assim pq o bool ou é false ou true
            $this->status = false; // se tiver true vira false e retorna que ta desligando
            return "Desligando...\n";
        }else{
            $this->status = true; // se tiver false ele muda para true
            return "Ligando...\n";
        } 

        /* começa desligado que foi definido no mótodo construtor ai vc usa esse método ligar para mudar entre liga e desliga */
    }

    #[Override]
    public function aumentarVol()
    {
        if ($this->status && $this->volume < 100){
            // se a tv esta ligada & e o vol é menor que 100
            $this->volume+=1; // soma mais 1 no vol 
            return "Volume: {$this->volume}\n";
            // mostra o volume
        }else{// se nao printa isso:
            return "TV desligada ou Volume Máximo\n";
        }
    }

    #[Override]
    public function diminuirVol()
    {
        if($this->status && $this->volume > 1){
            $this->volume-=1;
            return "Volume: {$this->volume}\n";
        }else{
            return "Tv desligada ou Volume Minimo\n";
        }
    }


    #[Override]
    public function subirCanal()
    {
        if($this->status && $this->canal < 400){
            $this->canal+=1;
            return "Canal: {$this->canal}\n";

        }elseif ($this->status && $this->canal == 400){
            $this->canal = 1;
            return "Canal: {$this->canal}\n";
        }else{
            return "TV desligada";
        }
    }

    #[Override]
    public function descerCanal()
    {
        if($this->status && $this->canal > 1){
            $this->canal-=1; // diminui
            return "Canal: {$this->canal}\n";
        }elseif ($this->status && $this->canal == 1){
            // se o canal é igual a 1 e vai par o 400
            $this->canal = 400;
            return "Canal: {$this->canal}\n";
        }else{
            return "TV desligada";
        }
    }

    #[Override]
    public function mutar()
    { 
        if($this->status && $this->volume > 0){
            $this->volume==0;
            return "Tv mutada\n";
        }else{
            return "Tv desligada ou Muda\n";
        }
    }


    /*public function menu(){
        return "
 Ligado: " . ($this->status ? "Ligado": "Desligado") . "Volume: {$this->volume} Canal: {$this->canal}";
    }*/

}
?>