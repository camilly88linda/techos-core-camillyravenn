<?php
require_once 'conexao.php';

try {
    $sql = "SELECT id, nome, email, telefone, cpf_cnpj, data_cadastro FROM clientes ORDER BY id DESC";
    $stmt = $conn->query($sql);
    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $erro = "Erro ao buscar clientes: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>TechOS - Lista de Clientes</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
    </style>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Lista de Clientes Cadastrados</h2>

    <?php if (isset($erro)): ?>
        <p style="color: red;"><?php echo $erro; ?></p>
    <?php endif; ?>

    <p>
        <a href="cliente_cadastrar.php">Cadastrar Novo Cliente</a> | 
        <a href="index.html">Voltar ao Início</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Telefone</th>
                <th>CPF/CNPJ</th>
                <th>Data de Cadastro</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($clientes)): ?>
                <?php foreach ($clientes as $cliente): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($cliente['id']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['nome']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['email']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['telefone']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['cpf_cnpj']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['data_cadastro']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center;">Nenhum cliente cadastrado até o momento.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>