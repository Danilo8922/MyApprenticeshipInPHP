<?php
require "conexao.php";

$id = $_GET["id"];

$stmt = $pdo->prepare("UPDATE tarefas SET status = 'concluida' WHERE id = :id");
$stmt->execute([":id" => $id]);

header("Location: index.php");
exit;
?>