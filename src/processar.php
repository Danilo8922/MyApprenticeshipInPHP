<?php
$valor_1 = $_POST["valor_1"];
$valor_2 = $_POST["valor_2"];
$opr     = $_POST["opr"];

if(strlen($valor_1) === 0 || strlen($valor_2) === 0){
    echo "Por favor preencha todos os campos";

} elseif ($valor_2 == 0 && $opr == "/" || $valor_1 == 0 && $opr == "/") {
    echo "Erro, Impossivel dividir um numero por Zero";
} else{

    if($opr == "+"){
       $resultado = $valor_1 + $valor_2;
       echo "$valor_1 + $valor_2 = $resultado";
    } elseif ($opr == "-"){
       $resultado = $valor_1 - $valor_2;
       echo "$valor_1 + $valor_2 = $resultado";
    } elseif ($opr == "/"){
       $resultado = $valor_1 / $valor_2;
       echo "$valor_1 + $valor_2 = $resultado";
    } elseif ($opr == "*"){
       $resultado = $valor_1 * $valor_2;
       echo "$valor_1 + $valor_2 = $resultado";
    }
}



?>