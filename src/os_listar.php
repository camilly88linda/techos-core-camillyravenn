<?php
require_once 'verificar.php';
require_once 'conexao.php';

// Captura o status do filtro, caso tenha sido selecionado
$status_filtro = isset($_GET['status']) ? $_GET['status'] : '';

try {
    // Monta a query base
    $sql = "SELECT os.id, os.defeito_relatado, os.laudo_tecnico, os.status, os.valor_servico, os.data_abertura, 
                   c.nome AS cliente_nome, 
                   e.tipo AS eq_tipo, e.marca AS eq_marca, e.modelo AS eq_modelo 
            FROM ordens_servico os
            JOIN clientes c ON os.cliente_id = c.id
            JOIN equipamentos e ON os.equipamento_id = e.id";

    // Se houver um filtro de status selecionado, adiciona a cláusula WHERE
    if (!empty($status_filtro)) {
        $sql .= " WHERE os.status = :status";
    }

    $sql .= " ORDER BY os.id DESC";

    $stmt = $conn->prepare($sql);

    if (!empty($status_filtro)) {
        $stmt->execute([':status' => $status_filtro]);
    } else {
        $stmt->execute();
    }

    $ordens = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $erro = "Erro ao buscar Ordens de Serviço: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>TechOS - Lista de Ordens de Serviço</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .filter-form { margin-top: 15px; margin-bottom: 15px; background: #f1f1f1; padding: 10px; border-radius: 5px; }
    </style>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Lista de Ordens de Serviço (OS)</h2>

    <?php if (isset($erro)): ?>
        <p style="color: red;"><?php echo $erro; ?></p>
    <?php endif; ?>

    <?php if (isset($_GET['erro'])): ?>
        <p style="color: red;">Não foi possível excluir a Ordem de Serviço.</p>
    <?php endif; ?>

    <p>
        <a href="os_cadastrar.php">Abrir Nova OS</a> | 
        <a href="equipamento_listar.php">Listar Equipamentos</a> | 
        <a href="cliente_listar.php">Listar Clientes</a> | 
        <a href="index.html">Voltar ao Início</a>
    </p>

    <!-- Formulário de Filtro por Status -->
    <div class="filter-form">
        <form method="GET" action="os_listar.php">
            <label for="status">Filtrar por Status:</label>
            <select name="status" id="status">
                <option value="">Todos</option>
                <option value="Aberta" <?php echo ($status_filtro == 'Aberta') ? 'selected' : ''; ?>>Aberta</option>
                <option value="Em Andamento" <?php echo ($status_filtro == 'Em Andamento') ? 'selected' : ''; ?>>Em Andamento</option>
                <option value="Concluída" <?php echo ($status_filtro == 'Concluída') ? 'selected' : ''; ?>>Concluída</option>
                <option value="Cancelada" <?php echo ($status_filtro == 'Cancelada') ? 'selected' : ''; ?>>Cancelada</option>
            </select>
            <button type="submit">Filtrar</button>
            <?php if (!empty($status_filtro)): ?>
                <a href="os_listar.php" style="margin-left: 10px;">Limpar Filtro</a>
            <?php endif; ?>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID OS</th>
                <th>Cliente</th>
                <th>Equipamento</th>
                <th>Defeito Relatado</th>
                <th>Status</th>
                <th>Valor (R$)</th>
                <th>Data de Abertura</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($ordens)): ?>
                <?php foreach ($ordens as $os): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($os['id']); ?></td>
                        <td><?php echo htmlspecialchars($os['cliente_nome']); ?></td>
                        <td><?php echo htmlspecialchars($os['eq_tipo'] . ' ' . $os['eq_marca'] . ' ' . $os['eq_modelo']); ?></td>
                        <td><?php echo htmlspecialchars($os['defeito_relatado']); ?></td>
                        <td><?php echo htmlspecialchars($os['status']); ?></td>
                        <td><?php echo number_format($os['valor_servico'], 2, ',', '.'); ?></td>
                        <td><?php echo htmlspecialchars($os['data_abertura']); ?></td>
                        <td>
                            <a href="os_detalhes.php?id=<?php echo $os['id']; ?>">Ver</a> | 
                            <a href="os_editar.php?id=<?php echo $os['id']; ?>">Editar</a> | 
                            <a href="os_excluir.php?id=<?php echo $os['id']; ?>" 
                               style="color: red;" 
                               onclick="return confirm('Tem certeza que deseja excluir a Ordem de Serviço #<?php echo $os['id']; ?>?');">
                               Excluir
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align: center;">Nenhuma Ordem de Serviço encontrada com este status.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>