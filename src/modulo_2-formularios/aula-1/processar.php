<?php
    $nome = htmlspecialchars($_POST["name"]);
    $idade = $_POST["idade"];

    if (empty($_POST["name"]) || empty($_POST["idade"])){
        echo "Por favor informe o valor dos campos Obrigátorios";
    } else {
            echo "Olá $nome sua idade é $idade anos";
    }

    echo empty($idade);       // true se estiver vazio
    echo isset($idade);       // true se existir
    echo is_numeric($idade);  // true se for número
    echo strlen($nome) > 3;


?>