<?php
$host = "mysql";
$banco = "curso_php";
$usuario = "danilo";
$password = "senha123";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8", 
        $usuario,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Banco Conectado com Sucesso";
}   catch (PDOException $e) {
    echo "Erro na conexão: " . $e->getMessage();
}



?>