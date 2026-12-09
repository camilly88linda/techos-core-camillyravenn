<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header('Location: ../../index.php'); exit; }
require_once '../../config/db.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente_id = $_POST['cliente_id'] ?? '';
    $tipo = trim($_POST['tipo'] ?? '');
    $marca = trim($_POST['marca'] ?? '');
    $modelo = trim($_POST['modelo'] ?? '');
    $numero_serie = trim($_POST['numero_serie'] ?? '');
    
    if (!empty($cliente_id) && !empty($tipo)) {
        $stmt = $pdo->prepare("INSERT INTO equipamentos (cliente_id, tipo, marca, modelo, numero_serie) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$cliente_id, $tipo, $marca, $modelo, $numero_serie]);
        $msg = "Equipamento cadastrado com sucesso!";
    }
}
$clientes = $pdo->query("SELECT * FROM clientes")->fetchAll();
$equipamentos = $pdo->query("SELECT e.*, c.nome as cliente_nome FROM equipamentos e JOIN clientes c ON e.cliente_id = c.id ORDER BY e.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><title>Equipamentos — TechOS</title></head>
<body style="margin:0; font-family:sans-serif; background:#f8fafc; display:flex; height:100vh;">
    <div style="width:260px; background:#1e1b4b; color:white; display:flex; flex-direction:column;">
        <div style="padding:1.5rem; font-size:1.25rem; font-weight:bold; border-bottom:1px solid #312e81; text-align:center;">TechOS — Gestão</div>
        <nav style="flex:1; padding:1.5rem 1rem; display:flex; flex-direction:column; gap:0.75rem;">
            <a href="dashboard.php" style="color:#cbd5e1; text-decoration:none; padding:0.75rem 1rem; border-radius:6px;">📊 Painel Principal</a>
            <a href="ordens.php" style="color:#cbd5e1; text-decoration:none; padding:0.75rem 1rem; border-radius:6px;">🛠️ Ordens de Serviço</a>
            <a href="clientes.php" style="color:#cbd5e1; text-decoration:none; padding:0.75rem 1rem; border-radius:6px;">👥 Clientes</a>
            <a href="equipamentos.php" style="color:white; background:#7c3aed; font-weight:bold; text-decoration:none; padding:0.75rem 1rem; border-radius:6px;">💻 Equipamentos</a>
        </nav>
        <div style="padding:1rem; border-top:1px solid #312e81; text-align:center;"><a href="../../index.php?logout=true" style="color:#f87171; text-decoration:none; font-size:0.9rem; font-weight:bold;">Sair do Sistema</a></div>
    </div>
    <div style="flex:1; display:flex; flex-direction:column; padding:2rem; overflow-y:auto;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
            <h2 style="color:#1e293b; margin:0;">Gestão de Equipamentos</h2>
            <button onclick="window.print()" style="background:#1e1b4b; color:white; padding:0.5rem 1rem; border:none; border-radius:4px; cursor:pointer; font-weight:bold;">🖨️ Imprimir Lista</button>
        </div>
        <?php if($msg): ?><div style="background:#d1fae5; color:#065f46; padding:0.75rem; border-radius:4px; margin-bottom:1rem;"><?= $msg ?></div><?php endif; ?>
        <div style="background:white; padding:1.5rem; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1); margin-bottom:1.5rem;">
            <h3 style="margin-top:0; color:#1e293b;">Novo Equipamento</h3>
            <form method="POST" style="display:grid; grid-template-columns: 2fr 1.5fr 1fr 1fr 1fr auto; gap:1rem; align-items:end;">
                <div>
                    <label style="font-size:0.85rem; font-weight:bold; color:#334155;">Cliente</label>
                    <select name="cliente_id" required style="width:100%; padding:0.5rem; border:1px solid #cbd5e1; border-radius:4px; box-sizing:border-box;">
                        <option value="">Selecione...</option>
                        <?php foreach($clientes as $c): ?><option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div><label style="font-size:0.85rem; font-weight:bold; color:#334155;">Tipo</label><input type="text" name="tipo" placeholder="Ex: Notebook" required style="width:100%; padding:0.5rem; border:1px solid #cbd5e1; border-radius:4px; box-sizing:border-box;"></div>
                <div><label style="font-size:0.85rem; font-weight:bold; color:#334155;">Marca</label><input type="text" name="marca" placeholder="Ex: Dell" style="width:100%; padding:0.5rem; border:1px solid #cbd5e1; border-radius:4px; box-sizing:border-box;"></div>
                <div><label style="font-size:0.85rem; font-weight:bold; color:#334155;">Modelo</label><input type="text" name="modelo" placeholder="Ex: Inspiron" style="width:100%; padding:0.5rem; border:1px solid #cbd5e1; border-radius:4px; box-sizing:border-box;"></div>
                <div><label style="font-size:0.85rem; font-weight:bold; color:#334155;">Nº de Série</label><input type="text" name="numero_serie" placeholder="Ex: SN-001" style="width:100%; padding:0.5rem; border:1px solid #cbd5e1; border-radius:4px; box-sizing:border-box;"></div>
                <button type="submit" style="background:#7c3aed; color:white; padding:0.55rem 1.25rem; border:none; border-radius:4px; font-weight:bold; cursor:pointer;">Cadastrar</button>
            </form>
        </div>
        <div style="background:white; padding:1.5rem; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1);">
            <h3 style="margin-top:0; color:#1e293b;">Equipamentos Registados</h3>
            <table style="width:100%; border-collapse:collapse; text-align:left;">
                <thead><tr style="border-bottom:2px solid #e2e8f0; color:#475569;"><th style="padding:0.75rem;">ID</th><th style="padding:0.75rem;">Cliente</th><th style="padding:0.75rem;">Tipo / Modelo</th><th style="padding:0.75rem;">Nº de Série</th></tr></thead>
                <tbody>
                    <?php foreach($equipamentos as $e): ?>
                    <tr style="border-bottom:1px solid #f1f5f9; color:#1e293b;">
                        <td style="padding:0.75rem;"><?= $e['id'] ?></td>
                        <td style="padding:0.75rem;"><?= htmlspecialchars($e['cliente_nome']) ?></td>
                        <td style="padding:0.75rem;"><?= htmlspecialchars($e['tipo'] . ' - ' . $e['modelo']) ?></td>
                        <td style="padding:0.75rem;"><?= htmlspecialchars($e['numero_serie']) ?></td>
                    </tr>
                    <?php endforeach; if(empty($equipamentos)): ?><tr><td colspan="4" style="padding:1rem; text-align:center; color:#94a3b8;">Nenhum equipamento registado.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
