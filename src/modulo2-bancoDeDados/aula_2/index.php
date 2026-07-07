<?php require "conexao.php";?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Usuarios</title>
</head>
<body>
    <h1>
        Usuários
    </h1>
    <a href="criar.php">Criar Um novo Usuarío</a>
    <table border="1">
        <tr>
            <td>ID</td>
            <td>Nome</td>
            <td>Email</td>
            <td>Idade</td>
            <td>Ações</td>
        </tr>

        <?php
            $stmt = $pdo->query("SELECT * FROM usuarios");
            $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach($usuarios as $usuario):
                
        
        ?>
        <tr>
            <td><?php echo $usuario["id"]?></td>
            <td><?php echo htmlspecialchars($usuario["nome"])?></td>
            <td><?php echo htmlspecialchars($usuario["email"])?></td>
            <td><?php echo $usuario["idade"]?></td>
            <td>
                <a href="editar.php?id=<?php echo $usuario["id"];?>">Editar</a>
                <a href="deletar.php?id=<?php echo $usuario["id"];?>">Deletar</a>
            </td>
        </tr>
        <?php endforeach;?>
    </table>

</body>
</html>