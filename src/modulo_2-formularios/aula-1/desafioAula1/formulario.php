<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu formulário</title>
</head>
<body>
    
    <form action="processar.php" method="POST">
        <label>valor 1</label>
        <input type="number" name="valor_1">

        <label>Escolha uma operação</label>
        <select name="opr" id="opr">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="/">/</option>
            <option value="*">X</option>
        </select>

        <label>valor 2</label>
        <input type="number" name="valor_2">


        <button type="subimit">Enviar</button>
    </form>
</body>
</html>