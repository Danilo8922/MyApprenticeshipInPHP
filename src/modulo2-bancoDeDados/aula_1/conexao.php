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
    echo "<script>
        console.log('Banco Conectado com Sucesso')
    </script>";
}   catch (PDOException $e) {
    echo "<script>
        console.log('Erro ao se conectar')
    </script>" . $e->getMessage();
}



?>