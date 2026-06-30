<?php
$produtos = [
    ["nome" => "Notebook", "preco" => 2000],
    ["nome" => "Celular", "preco" => 1500],
    ["nome" => "Computador Gamer", "preco" => 6000],
    ["nome" => "Mouse Gamer", "preco" => 60],
];

$total = 0;

foreach($produtos as $produto){
    echo $produto["nome"] . " -R$ " . $produto["preco"] . "<br>";
    $total += $produto["preco"];

    
}    

echo "Total do Carrinho: R$ $total";

?>