<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Criar Usuario</title>
</head>
<body>
    <h1>Criar novo Usuario</h1>


    <a href="index.php">Voltar</a>
    <form action="salvar.php" method="POST">
        <label>Nome</label>
        <input type="text" name="nome" placeholder="Danilo Lenardi de Almeida">

        <label>Email</label>
        <input type="email" name="email" placeholder="nome@email.com">

        <label>Idade</label>
        <input type="number" name="idade" placeholder="21">

        <button type="submit">Salvar</button>
    </form>
</body>
</html>