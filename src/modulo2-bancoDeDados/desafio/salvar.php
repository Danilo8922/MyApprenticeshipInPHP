<?php
require "conexao.php";

$titulo      = htmlspecialchars($_POST["titulo"]);
$descricao   = htmlspecialchars($_POST["descricao"]);
$categoria_id = !empty($_POST["categoria_id"]) ? $_POST["categoria_id"] : null;

if (empty($titulo)) {
    die("O título é obrigatório.");
}

$stmt = $pdo->prepare("INSERT INTO tarefas (titulo, descricao, categoria_id) VALUES (:titulo, :descricao, :categoria_id)");
$stmt->execute([
    ":titulo"      => $titulo,
    ":descricao"   => $descricao,
    ":categoria_id" => $categoria_id
]);

header("Location: index.php");
exit;
?>