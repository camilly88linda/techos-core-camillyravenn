    <?php
require_once 'conexao.php';

$mensagem = "";

// Busca a lista de clientes para preencher o select do formulário
try {
    $stmtClientes = $conn->query("SELECT id, nome FROM clientes ORDER BY nome ASC");
    $clientes = $stmtClientes->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $erroClientes = "Erro ao carregar clientes: " . $e->getMessage();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cliente_id = $_POST['cliente_id'];
    $tipo = trim($_POST['tipo']);
    $marca = trim($_POST['marca']);
    $modelo = trim($_POST['modelo']);
    $numero_serie = trim($_POST['numero_serie']);
    $descricao_problema = trim($_POST['descricao_problema']);

    if (!empty($cliente_id) && !empty($tipo) && !empty($marca) && !empty($modelo) && !empty($descricao_problema)) {
        try {
            $sql = "INSERT INTO equipamentos (cliente_id, tipo, marca, modelo, numero_serie, descricao_problema) 
                    VALUES (:cliente_id, :tipo, :marca, :modelo, :numero_serie, :descricao_problema)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':cliente_id' => $cliente_id,
                ':tipo' => $tipo,
                ':marca' => $marca,
                ':modelo' => $modelo,
                ':numero_serie' => $numero_serie,
                ':descricao_problema' => $descricao_problema
            ]);
            $mensagem = "Equipamento cadastrado com sucesso!";
        } catch (PDOException $e) {
            $mensagem = "Erro ao cadastrar equipamento: " . $e->getMessage();
        }
    } else {
        $mensagem = "Por favor, preencha todos os campos obrigatórios.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>TechOS - Cadastro de Equipamentos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Cadastro de Novo Equipamento</h2>
    
    <?php if (!empty($mensagem)) echo "<p><strong>$mensagem</strong></p>"; ?>
    <?php if (isset($erroClientes)) echo "<p style='color: red;'>$erroClientes</p>"; ?>
    
    <form action="equipamento_cadastrar.php" method="POST">
        <label>Selecione o Cliente:</label><br>
        <select name="cliente_id" required>
            <option value="">-- Escolha um Cliente --</option>
            <?php if (!empty($clientes)): ?>
                <?php foreach ($clientes as $cli): ?>
                    <option value="<?php echo $cli['id']; ?>"><?php echo htmlspecialchars($cli['nome']); ?></option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select><br><br>

        <label>Tipo de Equipamento (Ex: Notebook, Celular):</label><br>
        <input type="text" name="tipo" required><br><br>

        <label>Marca:</label><br>
        <input type="text" name="marca" required><br><br>

        <label>Modelo:</label><br>
        <input type="text" name="modelo" required><br><br>

        <label>Número de Série:</label><br>
        <input type="text" name="numero_serie"><br><br>

        <label>Descrição do Problema / Relato:</label><br>
        <textarea name="descricao_problema" rows="4" cols="40" required></textarea><br><br>

        <button type="submit">Cadastrar Equipamento</button>
    </form>
    <br>
    <p>
        <a href="cliente_listar.php">Listar Clientes</a> | 
        <a href="index.html">Voltar ao Início</a>
    </p>
</body>
</html>