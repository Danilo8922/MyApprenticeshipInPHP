<?php
    require "conexao.php";
    $id = $_GET["id"];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = :id");
    $stmt->execute([":id" => $id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$usuario){
        echo "Usuario não Econtrado";
        exit;
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Editar Usuario</title>
</head>
<body>
    <h1>Editar Usuario</h1>
    <a href="index.php">voltar</a>

    <form action="atualizar.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $usuario["id"]; ?>">

        <label>Nome</label>
        <input type="text" name="nome" value="<?php echo htmlspecialchars($usuario["nome"]); ?>">

        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($usuario["email"]); ?>">

        <label>Idade</label>
        <input type="number" name="idade" value="<?php echo $usuario["idade"]; ?>">

        <button type="submit">Atualizar</button>
    </form>


</body>
</html>