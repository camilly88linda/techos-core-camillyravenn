<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header('Location: ../../index.php'); exit; }
require_once '../../config/db.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente_id = $_POST['cliente_id'] ?? '';
    $equipamento = trim($_POST['equipamento'] ?? '');
    $defeito = trim($_POST['defeito'] ?? '');
    $preco = $_POST['preco'] ?? 0.00;
    
    if (!empty($cliente_id) && !empty($defeito)) {
        $stmt = $pdo->prepare("INSERT INTO ordens_servico (cliente_id, equipamento, defeito, preco, status) VALUES (?, ?, ?, ?, 'Aberta')");
        $stmt->execute([$cliente_id, $equipamento, $defeito, $preco]);
        $msg = "Ordem de Serviço criada com sucesso!";
    }
}
$clientes = $pdo->query("SELECT * FROM clientes")->fetchAll();
$os_lista = $pdo->query("SELECT os.*, c.nome as cliente_nome FROM ordens_servico os JOIN clientes c ON os.cliente_id = c.id ORDER BY os.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><title>Ordens de Serviço — TechOS</title></head>
<body style="margin:0; font-family:sans-serif; background:#f8fafc; display:flex; height:100vh;">
    <div style="width:260px; background:#1e1b4b; color:white; display:flex; flex-direction:column;">
        <div style="padding:1.5rem; font-size:1.25rem; font-weight:bold; border-bottom:1px solid #312e81; text-align:center;">TechOS — Gestão</div>
        <nav style="flex:1; padding:1.5rem 1rem; display:flex; flex-direction:column; gap:0.75rem;">
            <a href="dashboard.php" style="color:#cbd5e1; text-decoration:none; padding:0.75rem 1rem; border-radius:6px;">📊 Painel Principal</a>
            <a href="ordens.php" style="color:white; background:#7c3aed; font-weight:bold; text-decoration:none; padding:0.75rem 1rem; border-radius:6px;">🛠️ Ordens de Serviço</a>
            <a href="clientes.php" style="color:#cbd5e1; text-decoration:none; padding:0.75rem 1rem; border-radius:6px;">👥 Clientes</a>
            <a href="equipamentos.php" style="color:#cbd5e1; text-decoration:none; padding:0.75rem 1rem; border-radius:6px;">💻 Equipamentos</a>
        </nav>
        <div style="padding:1rem; border-top:1px solid #312e81; text-align:center;"><a href="../../index.php?logout=true" style="color:#f87171; text-decoration:none; font-size:0.9rem; font-weight:bold;">Sair do Sistema</a></div>
    </div>
    <div style="flex:1; display:flex; flex-direction:column; padding:2rem; overflow-y:auto;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
            <h2 style="color:#1e293b; margin:0;">Gestão de Ordens de Serviço</h2>
            <button onclick="window.print()" style="background:#1e1b4b; color:white; padding:0.5rem 1rem; border:none; border-radius:4px; cursor:pointer; font-weight:bold;">🖨️ Imprimir Lista</button>
        </div>
        <?php if($msg): ?><div style="background:#d1fae5; color:#065f46; padding:0.75rem; border-radius:4px; margin-bottom:1rem;"><?= $msg ?></div><?php endif; ?>
        <div style="background:white; padding:1.5rem; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1); margin-bottom:1.5rem;">
            <h3 style="margin-top:0; color:#1e293b;">Nova Ordem de Serviço</h3>
            <form method="POST" style="display:grid; grid-template-columns: 2fr 2fr 1.5fr 1fr auto; gap:1rem; align-items:end;">
                <div>
                    <label style="font-size:0.85rem; font-weight:bold; color:#334155;">Cliente</label>
                    <select name="cliente_id" required style="width:100%; padding:0.5rem; border:1px solid #cbd5e1; border-radius:4px;">
                        <option value="">Selecione o cliente...</option>
                        <?php foreach($clientes as $c): ?><option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div><label style="font-size:0.85rem; font-weight:bold; color:#334155;">Equipamento</label><input type="text" name="equipamento" placeholder="Ex: Notebook Lenovo" required style="width:100%; padding:0.5rem; border:1px solid #cbd5e1; border-radius:4px; box-sizing:border-box;"></div>
                <div><label style="font-size:0.85rem; font-weight:bold; color:#334155;">Defeito Relatado</label><input type="text" name="defeito" placeholder="Ex: Não liga" required style="width:100%; padding:0.5rem; border:1px solid #cbd5e1; border-radius:4px; box-sizing:border-box;"></div>
                <div><label style="font-size:0.85rem; font-weight:bold; color:#334155;">Preço (R$)</label><input type="number" step="0.01" name="preco" value="0.00" required style="width:100%; padding:0.5rem; border:1px solid #cbd5e1; border-radius:4px; box-sizing:border-box;"></div>
                <button type="submit" style="background:#7c3aed; color:white; padding:0.55rem 1.25rem; border:none; border-radius:4px; font-weight:bold; cursor:pointer;">Criar OS</button>
            </form>
        </div>
        <div style="background:white; padding:1.5rem; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1);">
            <h3 style="margin-top:0; color:#1e293b;">Ordens Registadas</h3>
            <table style="width:100%; border-collapse:collapse; text-align:left;">
                <thead><tr style="border-bottom:2px solid #e2e8f0; color:#475569;"><th style="padding:0.75rem;">ID</th><th style="padding:0.75rem;">Cliente</th><th style="padding:0.75rem;">Equipamento</th><th style="padding:0.75rem;">Preço</th><th style="padding:0.75rem;">Status</th><th style="padding:0.75rem;">Ações</th></tr></thead>
                <tbody>
                    <?php foreach($os_lista as $os): ?>
                    <tr style="border-bottom:1px solid #f1f5f9; color:#1e293b;">
                        <td style="padding:0.75rem;">#<?= $os['id'] ?></td>
                        <td style="padding:0.75rem;"><?= htmlspecialchars($os['cliente_nome']) ?></td>
                        <td style="padding:0.75rem;"><?= htmlspecialchars($os['equipamento']) ?></td>
                        <td style="padding:0.75rem; font-weight:bold; color:#16a34a;">R$ <?= number_format($os['preco'], 2, ',', '.') ?></td>
                        <td style="padding:0.75rem;"><span style="background:#ede9fe; color:#6d28d9; padding:0.25rem 0.5rem; border-radius:4px; font-size:0.85rem; font-weight:bold;"><?= $os['status'] ?></span></td>
                        <td style="padding:0.75rem;"><a href="os_detalhes.php?id=<?= $os['id'] ?>" style="background:#7c3aed; color:white; padding:0.35rem 0.75rem; border-radius:4px; text-decoration:none; font-size:0.85rem; font-weight:bold;">Ver / Editar</a></td>
                    </tr>
                    <?php endforeach; if(empty($os_lista)): ?><tr><td colspan="6" style="padding:1rem; text-align:center; color:#94a3b8;">Nenhuma OS registada.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
