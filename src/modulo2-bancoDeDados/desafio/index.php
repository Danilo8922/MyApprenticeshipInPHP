<?php
require "conexao.php";

// filtros
$filtroStatus    = $_GET["status"] ?? "";
$filtroCategoria = $_GET["categoria"] ?? "";

// monta o SQL dinamicamente
$sql    = "SELECT tarefas.*, categorias.nome AS categoria_nome
           FROM tarefas
           LEFT JOIN categorias ON tarefas.categoria_id = categorias.id
           WHERE 1=1";
$params = [];

if (!empty($filtroStatus)) {
    $sql .= " AND tarefas.status = :status";
    $params[":status"] = $filtroStatus;
}

if (!empty($filtroCategoria)) {
    $sql .= " AND tarefas.categoria_id = :categoria_id";
    $params[":categoria_id"] = $filtroCategoria;
}

$sql .= " ORDER BY tarefas.criado_em DESC";

$stmt   = $pdo->prepare($sql);
$stmt->execute($params);
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// totais pro dashboard
$totais = $pdo->query("
    SELECT
        COUNT(*) AS total,
        SUM(status = 'pendente') AS pendentes,
        SUM(status = 'concluida') AS concluidas
    FROM tarefas
")->fetch(PDO::FETCH_ASSOC);

// categorias pro filtro
$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciador de Tarefas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <h1>📝 Gerenciador de Tarefas</h1>

    <!-- dashboard -->
    <div class="cards">
        <div class="card">
            <h2><?php echo $totais["total"]; ?></h2>
            <p>Total de tarefas</p>
        </div>
        <div class="card">
            <h2><?php echo $totais["pendentes"]; ?></h2>
            <p>Pendentes</p>
        </div>
        <div class="card">
            <h2><?php echo $totais["concluidas"]; ?></h2>
            <p>Concluídas</p>
        </div>
    </div>

    <!-- filtros -->
    <form method="GET" class="filtros">
        <select name="status">
            <option value="">Todos os status</option>
            <option value="pendente"  <?php echo $filtroStatus == "pendente"  ? "selected" : ""; ?>>Pendente</option>
            <option value="concluida" <?php echo $filtroStatus == "concluida" ? "selected" : ""; ?>>Concluída</option>
        </select>

        <select name="categoria">
            <option value="">Todas as categorias</option>
            <?php foreach ($categorias as $cat): ?>
                <option value="<?php echo $cat["id"]; ?>"
                    <?php echo $filtroCategoria == $cat["id"] ? "selected" : ""; ?>>
                    <?php echo htmlspecialchars($cat["nome"]); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn btn-primary">Filtrar</button>
        <a href="index.php" class="btn btn-warning">Limpar</a>
        <a href="criar.php" class="btn btn-success">+ Nova Tarefa</a>
    </form>

    <!-- listagem -->
    <table>
        <tr>
            <th>Título</th>
            <th>Categoria</th>
            <th>Status</th>
            <th>Criado em</th>
            <th>Ações</th>
        </tr>
        <?php if (empty($tarefas)): ?>
            <tr>
                <td colspan="5" style="text-align:center; color:#999;">
                    Nenhuma tarefa encontrada.
                </td>
            </tr>
        <?php endif; ?>

        <?php foreach ($tarefas as $tarefa): ?>
            <tr>
                <td><?php echo htmlspecialchars($tarefa["titulo"]); ?></td>
                <td><?php echo htmlspecialchars($tarefa["categoria_nome"] ?? "Sem categoria"); ?></td>
                <td>
                    <span class="status-<?php echo $tarefa["status"]; ?>">
                        <?php echo ucfirst($tarefa["status"]); ?>
                    </span>
                </td>
                <td><?php echo date("d/m/Y", strtotime($tarefa["criado_em"])); ?></td>
                <td class="acoes">
                    <?php if ($tarefa["status"] == "pendente"): ?>
                        <a href="concluir.php?id=<?php echo $tarefa["id"]; ?>" class="btn btn-success">✓</a>
                    <?php endif; ?>
                    <a href="editar.php?id=<?php echo $tarefa["id"]; ?>" class="btn btn-warning">Editar</a>
                    <a href="deletar.php?id=<?php echo $tarefa["id"]; ?>" class="btn btn-danger">Deletar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</div>
</body>
</html>