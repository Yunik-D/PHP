
<?php
class Calculadora{
private $numero1;
private $numero2;
private $resultado;


public function mostraResultado(){
    echo "<br> Resultado: ".$this->resultado."<br>";  // "->" é usado para acessar um atributo/método.
    
}

public function soma($n1, $n2){
    $this->resultado = $n1 + $n2; //$this referencia o objeto atual.

}

public function subtracao($n1, $n2){ 
$this->resultado = $n1 - $n2;
    
}

public function multiplicacao($n1, $n2){
$this->resultado = $n1 * $n2;
    
}

public function divisao($n1, $n2){ 
    if($n2 == 0 || $n1 == 0){ 
        echo "Impossível dividir por zero!";
        $this->resultado = null;
    } else { 
        $this->resultado = $n1 / $n2;
    }
}
}