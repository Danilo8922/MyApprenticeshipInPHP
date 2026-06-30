<?php

function classificarNota($nota){
    if($nota > 10){
        echo "O valor Informado Não é uma nota Válida";
    } elseif ($nota >=9){
        echo "Você Está Exelente";
    } elseif($nota >= 7) {
        echo "Você Está Aprovado";
    } elseif($nota >= 5){
        echo "Você está de Recuperação";
    } elseif ($nota < 5){
        echo "Você foi Reprovado";
    }

}

function calcularAMedia($nota1, $nota2, $nota3, $nota4){
    $soma = $nota1 + $nota2 + $nota3 + $nota4;
    return $soma / 4;
}

$resultado = calcularAMedia(11,11, 11, 11);

echo "Olá sua Média foi $resultado então "; 

classificarNota($resultado)    

?>