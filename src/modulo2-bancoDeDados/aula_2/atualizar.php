<?php
require "conexao.php";

$id    = $_POST["id"];
$nome  = htmlspecialchars(strtoupper($_POST["nome"]));
$email = htmlspecialchars(strtolower($_POST["email"]));
$idade = $_POST["idade"];

$sql  = "UPDATE usuarios SET nome = :nome, email = :email, idade = :idade WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":nome"  => $nome,
    ":email" => $email,
    ":idade" => $idade,
    ":id"    => $id
]);

header("Location: index.php");
exit;
?>