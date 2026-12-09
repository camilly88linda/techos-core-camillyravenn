<?php
require_once 'conexao.php';

$mensagem = "";
$clientes = [];
$equipamentos = [];

try {
    $stmtClientes = $conn->query("SELECT id, nome FROM clientes ORDER BY nome ASC");
    $clientes = $stmtClientes->fetchAll(PDO::FETCH_ASSOC);

    $stmtEquipamentos = $conn->query("SELECT id, tipo, marca, modelo FROM equipamentos ORDER BY id DESC");
    $equipamentos = $stmtEquipamentos->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $erroCarregamento = "Erro ao carregar dados: " . $e->getMessage();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cliente_id = $_POST['cliente_id'] ?? '';
    $equipamento_id = $_POST['equipamento_id'] ?? '';
    $defeito_relatado = trim($_POST['defeito_relatado'] ?? '');
    $valor_servico = floatval($_POST['valor_servico'] ?? 0.00);

    if (!empty($cliente_id) && !empty($equipamento_id) && !empty($defeito_relatado)) {
        try {
            $sql = "INSERT INTO ordens_servico (cliente_id, equipamento_id, defeito_relatado, valor_servico, status) 
                    VALUES (:cliente_id, :equipamento_id, :defeito_relatado, :valor_servico, 'Aberta')";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':cliente_id' => $cliente_id,
                ':equipamento_id' => $equipamento_id,
                ':defeito_relatado' => $defeito_relatado,
                ':valor_servico' => $valor_servico
            ]);
            $mensagem = "Ordem de Serviço aberta com sucesso!";
        } catch (PDOException $e) {
            $mensagem = "Erro ao abrir OS: " . $e->getMessage();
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
    <title>TechOS - Abertura de Ordem de Serviço</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Abrir Nova Ordem de Serviço (OS)</h2>

    <?php if (!empty($mensagem)) echo "<p><strong>$mensagem</strong></p>"; ?>
    <?php if (isset($erroCarregamento)) echo "<p style='color: red;'>$erroCarregamento</p>"; ?>

    <form action="os_cadastrar.php" method="POST">
        <label>Cliente:</label><br>
        <select name="cliente_id" required>
            <option value="">-- Selecione o Cliente --</option>
            <?php foreach ($clientes as $cli): ?>
                <option value="<?php echo $cli['id']; ?>"><?php echo htmlspecialchars($cli['nome']); ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Equipamento:</label><br>
        <select name="equipamento_id" required>
            <option value="">-- Selecione o Equipamento --</option>
            <?php foreach ($equipamentos as $eq): ?>
                <option value="<?php echo $eq['id']; ?>">ID <?php echo $eq['id']; ?> - <?php echo htmlspecialchars($eq['tipo'] . ' ' . $eq['marca'] . ' ' . $eq['modelo']); ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Defeito Relatado:</label><br>
        <textarea name="defeito_relatado" rows="4" cols="40" required></textarea><br><br>

        <label>Valor do Serviço (R$):</label><br>
        <input type="number" step="0.01" name="valor_servico" value="0.00" required><br><br>

        <button type="submit">Abrir Ordem de Serviço</button>
    </form>
    <br>
    <p>
        <a href="os_listar.php">Listar Ordens de Serviço</a> | 
        <a href="index.html">Voltar ao Início</a>
    </p>
</body>
</html>