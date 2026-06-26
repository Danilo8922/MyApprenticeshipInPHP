<?php
    $numero = 1;

    while ($numero <= 5){
        echo "Numero: $numero <br>";
        $numero++;
    };

    for ( início ; condição ; incremento ) {
    // código
    }; 
    
    for ($i = 1; $i <= 5; $i++){
        echo "Número: $i <br>";
    }

    $nomes = ["Danilo", "Carlos", "Ana", "Beatriz"];

    foreach($nomes as $nome){
        echo "Olá, $nome! <br>";
    }
?>