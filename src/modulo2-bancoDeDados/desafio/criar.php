<?php
require "conexao.php";
$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Nova Tarefa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <h1>Nova Tarefa</h1>
    <a href="index.php" class="btn btn-warning" style="margin-bottom:20px; display:inline-block;">← Voltar</a>

    <div class="form-card">
        <form method="POST" action="salvar.php">

            <div class="form-group">
                <label>Título</label>
                <input type="text" name="titulo" required>
            </div>

            <div class="form-group">
                <label>Descrição</label>
                <textarea name="descricao"></textarea>
            </div>

            <div class="form-group">
                <label>Categoria</label>
                <select name="categoria_id">
                    <option value="">Sem categoria</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?php echo $cat["id"]; ?>">
                            <?php echo htmlspecialchars($cat["nome"]); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Salvar Tarefa</button>
        </form>
    </div>

</div>
</body>
</html>