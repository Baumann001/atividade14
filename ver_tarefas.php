<?php
include 'db.php';

$message = '';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM tarefas WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Tarefa excluída com sucesso.";
    } else {
        $message = "Erro ao excluir tarefa.";
    }
    $stmt->close();
}

if (isset($_GET['change_status'])) {
    $id = $_GET['change_status'];
    $new_status = $_GET['status'];
    $stmt = $conn->prepare("UPDATE tarefas SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $id);
    if ($stmt->execute()) {
        $message = "Status atualizado com sucesso.";
    } else {
        $message = "Erro ao atualizar status.";
    }
    $stmt->close();
}

$tarefas = $conn->query("SELECT t.*, u.nome AS usuario_nome FROM tarefas t JOIN usuarios u ON t.id_usuario = u.id ORDER BY t.data_cadastro DESC");

$a_fazer = [];
$fazendo = [];
$pronto = [];

while ($tarefa = $tarefas->fetch_assoc()) {
    switch ($tarefa['status']) {
        case 'a_fazer':
            $a_fazer[] = $tarefa;
            break;
        case 'fazendo':
            $fazendo[] = $tarefa;
            break;
        case 'pronto':
            $pronto[] = $tarefa;
            break;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciamento de Tarefas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .kanban { display: flex; gap: 20px; }
        .column { flex: 1; border: 1px solid #ccc; padding: 10px; min-height: 400px; }
        .column h2 { margin-top: 0; }
        .task { border: 1px solid #ddd; padding: 10px; margin-bottom: 10px; background: #f9f9f9; }
        .task p { margin: 5px 0; }
        .task .actions { margin-top: 10px; }
        .task .actions a { margin-right: 10px; padding: 5px 10px; background: #007bff; color: white; text-decoration: none; border-radius: 3px; }
        .task .actions a:hover { background: #0056b3; }
        .task .actions .delete { background: #dc3545; }
        .task .actions .delete:hover { background: #c82333; }
        .task .status-btn { display: inline-block; margin: 2px; padding: 5px; background: #28a745; color: white; text-decoration: none; border-radius: 3px; }
        .task .status-btn:hover { background: #218838; }
        .message { margin-bottom: 20px; color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>Gerenciamento de Tarefas</h1>
    <?php if ($message): ?>
        <p class="message"><?php echo $message; ?></p>
    <?php endif; ?>
    <div class="kanban">
        <div class="column">
            <h2>A Fazer</h2>
            <?php foreach ($a_fazer as $tarefa): ?>
                <div class="task">
                    <p><strong>Descrição:</strong> <?php echo htmlspecialchars($tarefa['descricao']); ?></p>
                    <p><strong>Setor:</strong> <?php echo htmlspecialchars($tarefa['setor']); ?></p>
                    <p><strong>Prioridade:</strong> <?php echo ucfirst($tarefa['prioridade']); ?></p>
                    <p><strong>Usuário:</strong> <?php echo htmlspecialchars($tarefa['usuario_nome']); ?></p>
                    <p><strong>Data:</strong> <?php echo $tarefa['data_cadastro']; ?></p>
                    <div class="actions">
                        <a href="criar_tarefa.php?id=<?php echo $tarefa['id']; ?>">Editar</a>
                        <a href="?delete=<?php echo $tarefa['id']; ?>" class="delete" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                        <a href="?change_status=<?php echo $tarefa['id']; ?>&status=fazendo" class="status-btn">Mover para Fazendo</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="column">
            <h2>Fazendo</h2>
            <?php foreach ($fazendo as $tarefa): ?>
                <div class="task">
                    <p><strong>Descrição:</strong> <?php echo htmlspecialchars($tarefa['descricao']); ?></p>
                    <p><strong>Setor:</strong> <?php echo htmlspecialchars($tarefa['setor']); ?></p>
                    <p><strong>Prioridade:</strong> <?php echo ucfirst($tarefa['prioridade']); ?></p>
                    <p><strong>Usuário:</strong> <?php echo htmlspecialchars($tarefa['usuario_nome']); ?></p>
                    <p><strong>Data:</strong> <?php echo $tarefa['data_cadastro']; ?></p>
                    <div class="actions">
                        <a href="criar_tarefa.php?id=<?php echo $tarefa['id']; ?>">Editar</a>
                        <a href="?delete=<?php echo $tarefa['id']; ?>" class="delete" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                        <a href="?change_status=<?php echo $tarefa['id']; ?>&status=a_fazer" class="status-btn">Mover para A Fazer</a>
                        <a href="?change_status=<?php echo $tarefa['id']; ?>&status=pronto" class="status-btn">Mover para Pronto</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="column">
            <h2>Pronto</h2>
            <?php foreach ($pronto as $tarefa): ?>
                <div class="task">
                    <p><strong>Descrição:</strong> <?php echo htmlspecialchars($tarefa['descricao']); ?></p>
                    <p><strong>Setor:</strong> <?php echo htmlspecialchars($tarefa['setor']); ?></p>
                    <p><strong>Prioridade:</strong> <?php echo ucfirst($tarefa['prioridade']); ?></p>
                    <p><strong>Usuário:</strong> <?php echo htmlspecialchars($tarefa['usuario_nome']); ?></p>
                    <p><strong>Data:</strong> <?php echo $tarefa['data_cadastro']; ?></p>
                    <div class="actions">
                        <a href="criar_tarefa.php?id=<?php echo $tarefa['id']; ?>">Editar</a>
                        <a href="?delete=<?php echo $tarefa['id']; ?>" class="delete" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                        <a href="?change_status=<?php echo $tarefa['id']; ?>&status=fazendo" class="status-btn">Mover para Fazendo</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <a href="index.php">Voltar ao Menu</a>
</body>
</html>
