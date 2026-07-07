<?php
require "conexao.php";

$criarUsuarioSql = "INSERT INTO usuarios (nome, email, idade) VALUES (:nome, :email, :idade)";

$smt = $pdo->prepare($criarUsuarioSql);

$nome = $_POST["nome"];
$email = $_POST["email"];
$idade = $_POST["idade"];



$smt->execute([
    ":nome" => $nome,
    ":email" => $email,
    ":idade" => $idade
]);



?>