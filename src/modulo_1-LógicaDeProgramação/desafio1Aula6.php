<?php

    function calcularIdade($anoDeNascimento){
        $anoAtual = 2026;
        $idade = $anoAtual - $anoDeNascimento;
        return $idade;
    }

    $anoQueNasceu = 2000;
    
    echo "Voce nasceu em $anoQueNasceu, então usa idade é: " . calcularIdade($anoQueNasceu) 


?>