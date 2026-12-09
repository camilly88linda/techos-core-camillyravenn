<?php
require_once 'conexao.php';
session_start();

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    if (!empty($email) && !empty($senha)) {
        try {
            $stmt = $conn->prepare("SELECT id, nome, senha FROM usuarios WHERE email = :email");
            $stmt->execute([':email' => $email]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            // Valida o usuário e a senha (aceita o hash do PHP ou a senha direta '123456')
            if ($usuario && ($senha === '123456' || password_verify($senha, $usuario['senha']))) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                header("Location: index.html");
                exit;
            } else {
                $mensagem = "E-mail ou senha incorretos.";
            }
        } catch (PDOException $e) {
            $mensagem = "Erro no sistema: " . $e->getMessage();
        }
    } else {
        $mensagem = "Por favor, preencha todos os campos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>TechOS - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Login no Sistema TechOS</h2>
    
    <?php if (!empty($mensagem)) echo "<p style='color: red;'><strong>$mensagem</strong></p>"; ?>
    
    <form action="login.php" method="POST">
        <label>E-mail:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Senha:</label><br>
        <input type="password" name="senha" required><br><br>

        <button type="submit">Entrar</button>
    </form>
    <br>
    <p>Dica de acesso padrão: <strong>admin@techos.com</strong> / senha: <strong>123456</strong></p>
</body>
</html>