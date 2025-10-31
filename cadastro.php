<?php
include 'db.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);

    if (empty($nome) || empty($email)) {
        $message = "Todos os campos são obrigatórios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "E-mail inválido.";
    } else {
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nome, $email);
        if ($stmt->execute()) {
            $message = "Cadastro concluído com sucesso.";
        } else {
            $message = "Erro: " . $stmt->error;
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 400px; }
        label { display: block; margin-top: 10px; }
        input { width: 100%; padding: 8px; }
        button { margin-top: 10px; padding: 10px; background: #28a745; color: white; border: none; }
        button:hover { background: #218838; }
        .message { margin-top: 10px; color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>Cadastro de Usuário</h1>
    <form method="post">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required>

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required>

        <button type="submit">Cadastrar</button>
    </form>
    <?php if ($message): ?>
        <p class="<?php echo strpos($message, 'Erro') === 0 ? 'error' : 'message'; ?>"><?php echo $message; ?></p>
    <?php endif; ?>
    <a href="index.php">Voltar ao Menu</a>
</body>
</html>
