<?php
require_once 'verificar.php';
require_once 'conexao.php';

$mensagem = "";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: os_listar.php");
    exit;
}

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $equipamento_id = trim($_POST['equipamento_id']);
    $defeito_relatado = trim($_POST['defeito_relatado']);
    $laudo_tecnico = trim($_POST['laudo_tecnico']);
    $status = trim($_POST['status']);
    $valor_servico = trim($_POST['valor_servico']);

    if (!empty($equipamento_id) && !empty($defeito_relatado) && !empty($status)) {
        try {
            $sql = "UPDATE ordens_servico 
                    SET equipamento_id = :equipamento_id, 
                        defeito_relatado = :defeito_relatado, 
                        laudo_tecnico = :laudo_tecnico, 
                        status = :status, 
                        valor_servico = :valor_servico 
                    WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':equipamento_id' => $equipamento_id,
                ':defeito_relatado' => $defeito_relatado,
                ':laudo_tecnico' => !empty($laudo_tecnico) ? $laudo_tecnico : NULL,
                ':status' => $status,
                ':valor_servico' => !empty($valor_servico) ? $valor_servico : 0.00,
                ':id' => $id
            ]);

            $mensagem = "Ordem de Serviço atualizada com sucesso!";
        } catch (PDOException $e) {
            $mensagem = "Erro ao atualizar OS: " . $e->getMessage();
        }
    } else {
        $mensagem = "Por favor, preencha os campos obrigatórios.";
    }
}

$stmt = $conn->prepare("SELECT * FROM ordens_servico WHERE id = :id");
$stmt->execute([':id' => $id]);
$os = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$os) {
    header("Location: os_listar.php");
    exit;
}

$equipamentos = $conn->query("SELECT id, tipo, marca, modelo FROM equipamentos")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>TechOS - Editar Ordem de Serviço</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f9f9f9; color: #333; }
        .container { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
        h2 { color: #0056b3; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #0056b3; color: white; padding: 10px 15px; border: none; border-radius: 4px; margin-top: 20px; cursor: pointer; font-weight: bold; width: 100%; }
        button:hover { background-color: #003d82; }
        .back-link { display: inline-block; margin-top: 15px; text-decoration: none; color: #0056b3; }
        .msg { margin-bottom: 15px; color: green; font-weight: bold; }
    </style>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Editar Ordem de Serviço #<?php echo $os['id']; ?></h2>
        
        <?php if (!empty($mensagem)) echo "<p class='msg'>$mensagem</p>"; ?>
        
        <form action="os_editar.php?id=<?php echo $os['id']; ?>" method="POST">
            <label>Equipamento:</label>
            <select name="equipamento_id" required>
                <?php foreach ($equipamentos as $eq): ?>
                    <option value="<?php echo $eq['id']; ?>" <?php echo ($eq['id'] == $os['equipamento_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($eq['tipo'] . " - " . $eq['marca'] . " " . $eq['modelo']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Defeito Relatado:</label>
            <textarea name="defeito_relatado" rows="3" required><?php echo htmlspecialchars($os['defeito_relatado']); ?></textarea>

            <label>Laudo Técnico:</label>
            <textarea name="laudo_tecnico" rows="3"><?php echo htmlspecialchars($os['laudo_tecnico'] ?? ''); ?></textarea>

            <label>Status:</label>
            <select name="status" required>
                <option value="Aberta" <?php echo ($os['status'] == 'Aberta') ? 'selected' : ''; ?>>Aberta</option>
                <option value="Em Andamento" <?php echo ($os['status'] == 'Em Andamento') ? 'selected' : ''; ?>>Em Andamento</option>
                <option value="Concluída" <?php echo ($os['status'] == 'Concluída') ? 'selected' : ''; ?>>Concluída</option>
                <option value="Cancelada" <?php echo ($os['status'] == 'Cancelada') ? 'selected' : ''; ?>>Cancelada</option>
            </select>

            <label>Valor do Serviço (R$):</label>
            <input type="number" step="0.01" name="valor_servico" value="<?php echo $os['valor_servico']; ?>">

            <button type="submit">Salvar Alterações</button>
        </form>

        <a href="os_listar.php" class="back-link">&larr; Voltar para a listagem de OS</a>
    </div>
</body>
</html>