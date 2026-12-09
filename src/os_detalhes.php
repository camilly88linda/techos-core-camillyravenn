<?php
require_once 'verificar.php';
require_once 'conexao.php';

// Verifica se foi passado um ID via GET
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: os_listar.php");
    exit;
}

$id = $_GET['id'];

try {
    // Busca os dados completos da OS unindo com cliente e equipamento
    $sql = "SELECT os.*, 
                   c.nome AS cliente_nome, c.telefone AS cliente_telefone, c.email AS cliente_email,
                   e.tipo AS eq_tipo, e.marca AS eq_marca, e.modelo AS eq_modelo, e.numero_serie AS eq_serie
            FROM ordens_servico os
            JOIN clientes c ON os.cliente_id = c.id
            JOIN equipamentos e ON os.equipamento_id = e.id
            WHERE os.id = :id";
            
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $id]);
    $os = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$os) {
        header("Location: os_listar.php");
        exit;
    }
} catch (PDOException $e) {
    $erro = "Erro ao buscar detalhes da OS: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>TechOS - Detalhes da OS #<?php echo $os['id']; ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f9f9f9; color: #333; }
        .container { max-width: 700px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
        h2 { color: #0056b3; border-bottom: 2px solid #0056b3; padding-bottom: 10px; }
        .section { margin-top: 20px; }
        .section h3 { margin-bottom: 5px; color: #444; font-size: 16px; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
        p { margin: 8px 0; }
        .btn-group { margin-top: 30px; display: flex; gap: 10px; }
        .btn { padding: 10px 15px; text-decoration: none; border-radius: 4px; font-weight: bold; border: none; cursor: pointer; text-align: center; }
        .btn-print { background-color: #28a745; color: white; }
        .btn-print:hover { background-color: #218838; }
        .btn-back { background-color: #6c757d; color: white; }
        .btn-back:hover { background-color: #5a6268; }

        /* Estilo específico para quando mandar imprimir (oculta botões) */
        @media print {
            body { background-color: white; margin: 0; }
            .container { box-shadow: none; padding: 0; }
            .btn-group { display: none; }
        }
    </style>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Ordem de Serviço #<?php echo $os['id']; ?></h2>

        <?php if (isset($erro)): ?>
            <p style="color: red;"><?php echo $erro; ?></p>
        <?php else: ?>

            <div class="section">
                <h3>Informações Gerais</h3>
                <p><strong>Data de Abertura:</strong> <?php echo date('d/m/Y H:i', strtotime($os['data_abertura'])); ?></p>
                <p><strong>Status:</strong> <?php echo htmlspecialchars($os['status']); ?></p>
                <p><strong>Valor do Serviço:</strong> R$ <?php echo number_format($os['valor_servico'], 2, ',', '.'); ?></p>
            </div>

            <div class="section">
                <h3>Dados do Cliente</h3>
                <p><strong>Nome:</strong> <?php echo htmlspecialchars($os['cliente_nome']); ?></p>
                <p><strong>Telefone:</strong> <?php echo htmlspecialchars($os['cliente_telefone']); ?></p>
                <p><strong>E-mail:</strong> <?php echo htmlspecialchars($os['cliente_email']); ?></p>
            </div>

            <div class="section">
                <h3>Dados do Equipamento</h3>
                <p><strong>Equipamento:</strong> <?php echo htmlspecialchars($os['eq_tipo'] . ' - ' . $os['eq_marca'] . ' ' . $os['eq_modelo']); ?></p>
                <p><strong>Número de Série:</strong> <?php echo htmlspecialchars($os['eq_serie']); ?></p>
            </div>

            <div class="section">
                <h3>Relato e Laudo</h3>
                <p><strong>Defeito Relatado:</strong><br><?php echo nl2br(htmlspecialchars($os['defeito_relatado'])); ?></p>
                <p><strong>Laudo Técnico:</strong><br><?php echo nl2br(htmlspecialchars($os['laudo_tecnico'] ?? 'Nenhum laudo registrado ainda.')); ?></p>
            </div>

            <div class="btn-group">
                <button onclick="window.print();" class="btn btn-print">Imprimir OS</button>
                <a href="os_listar.php" class="btn btn-back">Voltar para a Listagem</a>
            </div>

        <?php endif; ?>
    </div>
</body>
</html>
