<?php
require "conexao.php";

$id = $_GET["id"];

$stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id = :id");
$stmt->execute([":id" => $id]);
$tarefa = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tarefa) {
    die("Tarefa não encontrada.");
}

$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Tarefa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <h1>Editar Tarefa</h1>
    <a href="index.php" class="btn btn-warning" style="margin-bottom:20px; display:inline-block;">← Voltar</a>

    <div class="form-card">
        <form method="POST" action="atualizar.php">
            <input type="hidden" name="id" value="<?php echo $tarefa["id"]; ?>">

            <div class="form-group">
                <label>Título</label>
                <input type="text" name="titulo" value="<?php echo htmlspecialchars($tarefa["titulo"]); ?>" required>
            </div>

            <div class="form-group">
                <label>Descrição</label>
                <textarea name="descricao"><?php echo htmlspecialchars($tarefa["descricao"]); ?></textarea>
            </div>

            <div class="form-group">
                <label>Categoria</label>
                <select name="categoria_id">
                    <option value="">Sem categoria</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?php echo $cat["id"]; ?>"
                            <?php echo $tarefa["categoria_id"] == $cat["id"] ? "selected" : ""; ?>>
                            <?php echo htmlspecialchars($cat["nome"]); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Atualizar Tarefa</button>
        </form>
    </div>

</div>
</body>
</html>