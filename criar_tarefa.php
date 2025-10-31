<?php
include 'db.php';

$message = '';
$edit = false;
$tarefa = null;

if (isset($_GET['id'])) {
    $edit = true;
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM tarefas WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $tarefa = $result->fetch_assoc();
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_usuario = $_POST['id_usuario'];
    $descricao = trim($_POST['descricao']);
    $setor = trim($_POST['setor']);
    $prioridade = $_POST['prioridade'];
    $status = isset($_POST['status']) ? $_POST['status'] : 'a_fazer';

    if (empty($id_usuario) || empty($descricao) || empty($setor) || empty($prioridade)) {
        $message = "Todos os campos são obrigatórios.";
    } else {
        if ($edit) {
            $stmt = $conn->prepare("UPDATE tarefas SET id_usuario = ?, descricao = ?, setor = ?, prioridade = ?, status = ? WHERE id = ?");
            $stmt->bind_param("issssi", $id_usuario, $descricao, $setor, $prioridade, $status, $id);
        } else {
            $stmt = $conn->prepare("INSERT INTO tarefas (id_usuario, descricao, setor, prioridade, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("issss", $id_usuario, $descricao, $setor, $prioridade, $status);
        }
        if ($stmt->execute()) {
            $message = $edit ? "Tarefa atualizada com sucesso." : "Tarefa criada com sucesso.";
        } else {
            $message = "Erro: " . $stmt->error;
        }
        $stmt->close();
    }
}

$usuarios = $conn->query("SELECT id, nome FROM usuarios");

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?php echo $edit ? 'Editar' : 'Criar'; ?> Tarefa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 400px; }
        label { display: block; margin-top: 10px; }
        input, select, textarea { width: 100%; padding: 8px; }
        textarea { height: 100px; }
        button { margin-top: 10px; padding: 10px; background: #28a745; color: white; border: none; }
        button:hover { background: #218838; }
        .message { margin-top: 10px; color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1><?php echo $edit ? 'Editar' : 'Criar'; ?> Tarefa</h1>
    <form method="post">
        <label for="id_usuario">Usuário:</label>
        <select id="id_usuario" name="id_usuario" required>
            <option value="">Selecione um usuário</option>
            <?php while ($usuario = $usuarios->fetch_assoc()): ?>
                <option value="<?php echo $usuario['id']; ?>" <?php echo $edit && $tarefa['id_usuario'] == $usuario['id'] ? 'selected' : ''; ?>><?php echo $usuario['nome']; ?></option>
            <?php endwhile; ?>
        </select>

        <label for="descricao">Descrição:</label>
        <textarea id="descricao" name="descricao" required><?php echo $edit ? $tarefa['descricao'] : ''; ?></textarea>

        <label for="setor">Setor:</label>
        <input type="text" id="setor" name="setor" value="<?php echo $edit ? $tarefa['setor'] : ''; ?>" required>

        <label for="prioridade">Prioridade:</label>
        <select id="prioridade" name="prioridade" required>
            <option value="baixa" <?php echo $edit && $tarefa['prioridade'] == 'baixa' ? 'selected' : ''; ?>>Baixa</option>
            <option value="media" <?php echo $edit && $tarefa['prioridade'] == 'media' ? 'selected' : ''; ?>>Média</option>
            <option value="alta" <?php echo $edit && $tarefa['prioridade'] == 'alta' ? 'selected' : ''; ?>>Alta</option>
        </select>

        <?php if ($edit): ?>
        <label for="status">Status:</label>
        <select id="status" name="status" required>
            <option value="a_fazer" <?php echo $tarefa['status'] == 'a_fazer' ? 'selected' : ''; ?>>A Fazer</option>
            <option value="fazendo" <?php echo $tarefa['status'] == 'fazendo' ? 'selected' : ''; ?>>Fazendo</option>
            <option value="pronto" <?php echo $tarefa['status'] == 'pronto' ? 'selected' : ''; ?>>Pronto</option>
        </select>
        <?php endif; ?>

        <button type="submit"><?php echo $edit ? 'Atualizar' : 'Criar'; ?> Tarefa</button>
    </form>
    <?php if ($message): ?>
        <p class="<?php echo strpos($message, 'Erro') === 0 ? 'error' : 'message'; ?>"><?php echo $message; ?></p>
    <?php endif; ?>
    <a href="ver_tarefas.php">Voltar às Tarefas</a>
</body>
</html>
