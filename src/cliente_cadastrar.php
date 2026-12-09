<?php
require_once 'conexao.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $cpf_cnpj = trim($_POST['cpf_cnpj']);

    if (!empty($nome) && !empty($email) && !empty($telefone) && !empty($cpf_cnpj)) {
        try {
            $sql = "INSERT INTO clientes (nome, email, telefone, cpf_cnpj) VALUES (:nome, :email, :telefone, :cpf_cnpj)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':nome' => $nome,
                ':email' => $email,
                ':telefone' => $telefone,
                ':cpf_cnpj' => $cpf_cnpj
            ]);
            $mensagem = "Cliente cadastrado com sucesso!";
        } catch (PDOException $e) {
            $mensagem = "Erro ao cadastrar: " . $e->getMessage();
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
    <title>TechOS - Cadastro de Clientes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Cadastro de Novo Cliente</h2>
    <?php if (!empty($mensagem)) echo "<p><strong>$mensagem</strong></p>"; ?>
    
    <form action="cliente_cadastrar.php" method="POST">
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Telefone:</label><br>
        <input type="text" name="telefone" required><br><br>

        <label>CPF ou CNPJ:</label><br>
        <input type="text" name="cpf_cnpj" required><br><br>

        <button type="submit">Cadastrar Cliente</button>
    </form>
    <br>
    <a href="index.html">Voltar ao Início</a>
</body>
</html>