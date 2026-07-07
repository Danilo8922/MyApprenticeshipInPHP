<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Usuários</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <form action="criarUsuarios.php" method="POST">
        <label>Nome</label>
        <input type="text" name="nome">

        <label>Email</label>
        <input type="email" name="email">

        <label>Idade</label>
        <input type="number" name="idade">

        <button type="submit">Enviar</button>
    </form>

    <?php
        require "conexao.php";

        $listarUsuarios = $pdo->query("SELECT * FROM usuarios");
        $usuarios = $listarUsuarios->fetchAll(PDO::FETCH_ASSOC);

        echo "<ul>";
        foreach ($usuarios as $usuario) {
            $id = htmlspecialchars($usuario["id"]);
            $nome  = htmlspecialchars($usuario["nome"]);
            $email = htmlspecialchars($usuario["email"]);
            $idade = htmlspecialchars($usuario["idade"]);
            echo "<li>$id - $nome - $email - $idade</li>";
        }
        echo "</ul>";
    ?>

</body>
</html>