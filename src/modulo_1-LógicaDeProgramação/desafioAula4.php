<?php
    $hora = 10;
    $nome = "Danlo";
    if($hora < 6){
        echo "Olá boa Madrugada $nome"; 
    } elseif($hora >= 6 && $hora <= 11){
        echo "Olá bom dia $nome"; 
    } elseif($hora >= 12 && $hora <= 17){
        echo "Olá boa tarde $nome";
    } elseif($hora >= 18 && $hora <= 23){
        echo "Olá boa noite $nome";
    } else {
        echo"Numero Informado Não é um horario Valído";
    }

?>