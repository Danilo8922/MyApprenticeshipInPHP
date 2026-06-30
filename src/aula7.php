<?php
    $frutas = ["Maça", "Morango", "Canana", "Caju"];   

    //Adicionando um item

    $frutas[] = "Abacaxi";

    //Alterando um item

    $frutas[1] = "Uva";

    foreach($frutas as $fruta){
        echo $fruta . "<br>";
    }

    echo count($frutas)

    //Array associativo (chave => valor)
    $pessoa = [
        "nome" => "Danilo",
        "idade" => 21,
        "cidade" => "Atibaia"
    ];

    echo $pessoa["nome"] . "<br>";
    echo $pessoa["idade"] . "<br>";
    echo $pessoa["cidade"] . "<br>";

    foreach($pessoa as $chave => $valor){
        echo "$chave: $valor <br>"
    }


    //Array multidimensional — array dentro de array

    $alunos = [
        ["Nome" => "Danilo", "idade" => 21, "nota" => 9],
        ["Nome" => "Pérola", "idade" => 19, "nota" => 5],
        ["Nome" => "Luciana", "idade" => 22, "nota" => 7],
    ];

    foreach($alunos as $aluno){
        echo $aluno["nome"] . " sua idade é " . $aluno["idade"] . " e sua nota hoje é " . $aluno["nota"] . "<br>"
    }

    //4️Funções nativas úteis pra arrays
    $numeros = [5, 3, 8, 1, 9];

    echo count($numeros);      // 5 — quantidade de itens
    sort($numeros);             // ordena: [1, 3, 5, 8, 9]
    echo array_sum($numeros);   // soma todos: 26
    echo max($numeros);         // maior valor: 9
    echo min($numeros);         // menor valor: 1
    echo in_array(8, $numeros); // verifica se 8 está na lista: true

?>