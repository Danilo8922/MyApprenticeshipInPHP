<?php
require "conexao.php";

$id = $_GET["id"];

$stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = :id");

$stmt->execute([":id" => $id]);

header("Location: index.php");
exit;
?>