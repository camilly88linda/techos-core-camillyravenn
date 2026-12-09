<?php
require_once 'conexao.php';

try {
    $sql = "SELECT e.id, e.tipo, e.marca, e.modelo, e.numero_serie, e.descricao_problema, e.data_registro, c.nome AS cliente_nome 
            FROM equipamentos e 
            JOIN clientes c ON e.cliente_id = c.id 
            ORDER BY e.id DESC";
    $stmt = $conn->query($sql);
    $equipamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $erro = "Erro ao buscar equipamentos: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>TechOS - Lista de Equipamentos</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
    </style>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Lista de Equipamentos Cadastrados</h2>

    <?php if (isset($erro)): ?>
        <p style="color: red;"><?php echo $erro; ?></p>
    <?php endif; ?>

    <p>
        <a href="equipamento_cadastrar.php">Cadastrar Novo Equipamento</a> | 
        <a href="cliente_listar.php">Listar Clientes</a> | 
        <a href="index.html">Voltar ao Início</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente Proprietário</th>
                <th>Tipo</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Nº de Série</th>
                <th>Problema Relatado</th>
                <th>Data de Registro</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($equipamentos)): ?>
                <?php foreach ($equipamentos as $eq): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($eq['id']); ?></td>
                        <td><?php echo htmlspecialchars($eq['cliente_nome']); ?></td>
                        <td><?php echo htmlspecialchars($eq['tipo']); ?></td>
                        <td><?php echo htmlspecialchars($eq['marca']); ?></td>
                        <td><?php echo htmlspecialchars($eq['modelo']); ?></td>
                        <td><?php echo htmlspecialchars($eq['numero_serie']); ?></td>
                        <td><?php echo htmlspecialchars($eq['descricao_problema']); ?></td>
                        <td><?php echo htmlspecialchars($eq['data_registro']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align: center;">Nenhum equipamento cadastrado até o momento.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>