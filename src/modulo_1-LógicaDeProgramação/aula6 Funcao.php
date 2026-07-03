<?php

    function nomedaFunction(){
        // o que a Função executará
    }

    function saudacao(){
        echo "Olá seja Bem vindo <br>";
    }

    saudacao()

    function saudacaoComNome($nome){
        echo "Olá $nome Seja Muito Bem vindo"
    }

    saudacaoComNome("Danilo")


    function saudacaoComNome($nome = "Visitante"){
        echo "Olá $nome Seja Muito Bem vindo <br> <br>";
    }

    saudacaoComNome("Danilo");
    saudacaoComNome("Pérola");
    saudacaoComNome()

    function soma($a, $b){
        return $a + $b;
    }

    $resultado = soma(35, 30);

    echo "O resultado da soma é $resultado"


    function calcularDesconto($preco, $desconto){
        $valorDesconto = $preco * ($desconto / 100);
        return $preco - $valorDesconto;
    }

    $valorProduto = 300;
    $porcentagemDesconto = 5;

    $precoFinal = calcularDesconto($valorProduto, $porcentagemDesconto);

    echo "O produto custa $valorProduto seu desconto é de $porcentagemDesconto porcento de deconto então o preço final é vai ser de $precoFinal"

    $texto = "  Olá, Danilo!  ";

    echo strlen($texto);        // tamanho da string: 16
    echo strtoupper($texto);    // TRANSFORMA EM MAIÚSCULO
    echo strtolower($texto);    // transforma em minúsculo
    echo trim($texto);          // remove espaços das bordas
    echo str_replace("Danilo", "Carlos", $texto); // substitui texto

    echo round(4.6);   // 5 — arredonda
    echo ceil(4.1);    // 5 — arredonda pra cima sempre
    echo floor(4.9);   // 4 — arredonda pra baixo sempre
    echo rand(1, 100); // número aleatório entre 1 e 100

?>