<?php
require "conexao.php";

$id          = $_POST["id"];
$titulo      = htmlspecialchars($_POST["titulo"]);
$descricao   = htmlspecialchars($_POST["descricao"]);
$categoria_id = !empty($_POST["categoria_id"]) ? $_POST["categoria_id"] : null;

if (empty($titulo)) {
    die("O título é obrigatório.");
}

$stmt = $pdo->prepare("UPDATE tarefas SET titulo = :titulo, descricao = :descricao, categoria_id = :categoria_id WHERE id = :id");
$stmt->execute([
    ":titulo"       => $titulo,
    ":descricao"    => $descricao,
    ":categoria_id" => $categoria_id,
    ":id"           => $id
]);

header("Location: index.php");
exit;
?>