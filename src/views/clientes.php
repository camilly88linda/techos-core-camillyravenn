<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header('Location: ../../index.php'); exit; }
require_once '../../config/db.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    if (!empty($nome)) {
        $stmt = $pdo->prepare("INSERT INTO clientes (nome, email, telefone) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $email, $telefone]);
        $msg = "Cliente cadastrado com sucesso!";
    }
}
$clientes = $pdo->query("SELECT * FROM clientes ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><title>Clientes — TechOS</title></head>
<body style="margin:0; font-family:sans-serif; background:#f8fafc; display:flex; height:100vh;">
    <div style="width:260px; background:#0f172a; color:white; display:flex; flex-direction:column;">
        <div style="padding:1.5rem; font-size:1.25rem; font-weight:bold; border-bottom:1px solid #1e293b; text-align:center;">TechOS — Gestão</div>
        <nav style="flex:1; padding:1.5rem 1rem; display:flex; flex-direction:column; gap:0.75rem;">
            <a href="dashboard.php" style="color:#94a3b8; text-decoration:none; padding:0.75rem 1rem; border-radius:6px;">📊 Painel Principal</a>
            <a href="ordens.php" style="color:#94a3b8; text-decoration:none; padding:0.75rem 1rem; border-radius:6px;">🛠️ Ordens de Serviço</a>
            <a href="clientes.php" style="color:white; background:#2563eb; font-weight:bold; text-decoration:none; padding:0.75rem 1rem; border-radius:6px;">👥 Clientes</a>
            <a href="equipamentos.php" style="color:#94a3b8; text-decoration:none; padding:0.75rem 1rem; border-radius:6px;">💻 Equipamentos</a>
        </nav>
        <div style="padding:1rem; border-top:1px solid #1e293b; text-align:center;"><a href="../../index.php?logout=true" style="color:#ef4444; text-decoration:none; font-size:0.9rem; font-weight:bold;">Sair do Sistema</a></div>
    </div>
    <div style="flex:1; display:flex; flex-direction:column; padding:2rem; overflow-y:auto;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
            <h2 style="color:#1e293b; margin:0;">Gestão de Clientes</h2>
            <button onclick="window.print()" style="background:#0f172a; color:white; padding:0.5rem 1rem; border:none; border-radius:4px; cursor:pointer; font-weight:bold;">🖨️ Imprimir Lista</button>
        </div>
        <?php if($msg): ?><div style="background:#d1fae5; color:#065f46; padding:0.75rem; border-radius:4px; margin-bottom:1rem;"><?= $msg ?></div><?php endif; ?>
        <div style="background:white; padding:1.5rem; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1); margin-bottom:1.5rem;">
            <h3 style="margin-top:0; color:#1e293b;">Novo Cliente</h3>
            <form method="POST" style="display:grid; grid-template-columns: 1fr 1fr 1fr auto; gap:1rem; align-items:end;">
                <div><label style="font-size:0.85rem; font-weight:bold; color:#334155;">Nome</label><input type="text" name="nome" required style="width:100%; padding:0.5rem; border:1px solid #cbd5e1; border-radius:4px; box-sizing:border-box;"></div>
                <div><label style="font-size:0.85rem; font-weight:bold; color:#334155;">E-mail</label><input type="email" name="email" style="width:100%; padding:0.5rem; border:1px solid #cbd5e1; border-radius:4px; box-sizing:border-box;"></div>
                <div><label style="font-size:0.85rem; font-weight:bold; color:#334155;">Telefone</label><input type="text" name="telefone" style="width:100%; padding:0.5rem; border:1px solid #cbd5e1; border-radius:4px; box-sizing:border-box;"></div>
                <button type="submit" style="background:#2563eb; color:white; padding:0.55rem 1.25rem; border:none; border-radius:4px; font-weight:bold; cursor:pointer;">Cadastrar</button>
            </form>
        </div>
        <div style="background:white; padding:1.5rem; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1);">
            <h3 style="margin-top:0; color:#1e293b;">Clientes Registados</h3>
            <table style="width:100%; border-collapse:collapse; text-align:left;">
                <thead><tr style="border-bottom:2px solid #e2e8f0; color:#475569;"><th style="padding:0.75rem;">ID</th><th style="padding:0.75rem;">Nome</th><th style="padding:0.75rem;">E-mail</th><th style="padding:0.75rem;">Telefone</th></tr></thead>
                <tbody>
                    <?php foreach($clientes as $c): ?>
                    <tr style="border-bottom:1px solid #f1f5f9; color:#1e293b;">
                        <td style="padding:0.75rem;"><?= $c['id'] ?></td>
                        <td style="padding:0.75rem;"><?= htmlspecialchars($c['nome']) ?></td>
                        <td style="padding:0.75rem;"><?= htmlspecialchars($c['email']) ?></td>
                        <td style="padding:0.75rem;"><?= htmlspecialchars($c['telefone']) ?></td>
                    </tr>
                    <?php endforeach; if(empty($clientes)): ?><tr><td colspan="4" style="padding:1rem; text-align:center; color:#94a3b8;">Nenhum cliente registado.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
