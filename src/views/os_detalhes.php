<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header('Location: ../../index.php'); exit; }
require_once '../../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: ordens.php'); exit; }

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? 'Aberta';
    $preco = $_POST['preco'] ?? 0.00;
    $laudo = trim($_POST['laudo'] ?? '');
    
    $stmt = $pdo->prepare("UPDATE ordens_servico SET status = ?, preco = ?, laudo = ? WHERE id = ?");
    $stmt->execute([$status, $preco, $laudo, $id]);
    $msg = "Ordem de Serviço atualizada com sucesso!";
}

$stmt = $pdo->prepare("SELECT os.*, c.nome as cliente_nome, c.telefone as cliente_tel, c.email as cliente_email FROM ordens_servico os JOIN clientes c ON os.cliente_id = c.id WHERE os.id = ?");
$stmt->execute([$id]);
$os = $stmt->fetch();

if (!$os) { header('Location: ordens.php'); exit; }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><title>TechOS — Detalhes da OS #<?= $os['id'] ?></title></head>
<body style="margin:0; font-family:sans-serif; background:#f1f5f9; display:flex; justify-content:center; align-items:flex-start; padding:2rem; min-height:100vh; box-sizing:border-box;">
    <div style="background:white; padding:2.5rem; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1); width:100%; max-width:800px;">
        <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:2px solid #2563eb; padding-bottom:0.75rem; margin-bottom:1.5rem;">
            <h2 style="margin:0; color:#1e293b; font-size:1.5rem;">Ordem de Serviço #<?= $os['id'] ?></h2>
            <a href="ordens.php" style="color:#64748b; text-decoration:none; font-weight:bold; font-size:0.9rem;">← Voltar para a Listagem</a>
        </div>

        <?php if($msg): ?><div style="background:#d1fae5; color:#065f46; padding:0.75rem; border-radius:4px; margin-bottom:1rem;"><?= $msg ?></div><?php endif; ?>

        <form method="POST" style="background:#f8fafc; padding:1.25rem; border-radius:6px; border:1px solid #e2e8f0; margin-bottom:1.5rem; display:grid; grid-template-columns: 1fr 1fr auto; gap:1rem; align-items:end;">
            <div>
                <label style="font-size:0.85rem; font-weight:bold; color:#334155;">Alterar Status</label>
                <select name="status" style="width:100%; padding:0.5rem; border:1px solid #cbd5e1; border-radius:4px;">
                    <option value="Aberta" <?= $os['status'] == 'Aberta' ? 'selected' : '' ?>>Aberta</option>
                    <option value="Em Análise" <?= $os['status'] == 'Em Análise' ? 'selected' : '' ?>>Em Análise</option>
                    <option value="Em Reparo" <?= $os['status'] == 'Em Reparo' ? 'selected' : '' ?>>Em Reparo</option>
                    <option value="Concluída" <?= $os['status'] == 'Concluída' ? 'selected' : '' ?>>Concluída</option>
                    <option value="Cancelada" <?= $os['status'] == 'Cancelada' ? 'selected' : '' ?>>Cancelada</option>
                </select>
            </div>
            <div>
                <label style="font-size:0.85rem; font-weight:bold; color:#334155;">Valor do Serviço (R$)</label>
                <input type="number" step="0.01" name="preco" value="<?= $os['preco'] ?>" style="width:100%; padding:0.5rem; border:1px solid #cbd5e1; border-radius:4px; box-sizing:border-box;">
            </div>
            <button type="submit" style="background:#2563eb; color:white; padding:0.55rem 1rem; border:none; border-radius:4px; font-weight:bold; cursor:pointer;">Atualizar OS</button>
            <div style="grid-column: 1 / -1;">
                <label style="font-size:0.85rem; font-weight:bold; color:#334155;">Laudo Técnico / Observações</label>
                <textarea name="laudo" rows="2" style="width:100%; padding:0.5rem; border:1px solid #cbd5e1; border-radius:4px; box-sizing:border-box;"><?= htmlspecialchars($os['laudo'] ?? '') ?></textarea>
            </div>
        </form>

        <div style="margin-bottom:1.5rem;">
            <h4 style="margin:0 0 0.5rem 0; color:#475569; border-bottom:1px solid #e2e8f0; padding-bottom:0.25rem;">Informações Gerais</h4>
            <p style="margin:0.25rem 0; color:#334155;"><strong>Data de Abertura:</strong> <?= date('d/m/Y H:i', strtotime($os['criado_em'])) ?></p>
            <p style="margin:0.25rem 0; color:#334155;"><strong>Status:</strong> <span style="background:#dbeafe; color:#1e40af; padding:0.15rem 0.4rem; border-radius:4px; font-weight:bold;"><?= $os['status'] ?></span></p>
            <p style="margin:0.25rem 0; color:#334155;"><strong>Valor do Serviço:</strong> R$ <?= number_format($os['preco'], 2, ',', '.') ?></p>
        </div>

        <div style="margin-bottom:1.5rem;">
            <h4 style="margin:0 0 0.5rem 0; color:#475569; border-bottom:1px solid #e2e8f0; padding-bottom:0.25rem;">Dados do Cliente</h4>
            <p style="margin:0.25rem 0; color:#334155;"><strong>Nome:</strong> <?= htmlspecialchars($os['cliente_nome']) ?></p>
            <p style="margin:0.25rem 0; color:#334155;"><strong>Telefone:</strong> <?= htmlspecialchars($os['cliente_tel']) ?></p>
            <p style="margin:0.25rem 0; color:#334155;"><strong>E-mail:</strong> <?= htmlspecialchars($os['cliente_email']) ?></p>
        </div>

        <div style="margin-bottom:1.5rem;">
            <h4 style="margin:0 0 0.5rem 0; color:#475569; border-bottom:1px solid #e2e8f0; padding-bottom:0.25rem;">Relato e Laudo</h4>
            <p style="margin:0.25rem 0; color:#334155;"><strong>Equipamento:</strong> <?= htmlspecialchars($os['equipamento']) ?></p>
            <p style="margin:0.25rem 0; color:#334155;"><strong>Defeito Relatado:</strong> <?= htmlspecialchars($os['defeito']) ?></p>
            <p style="margin:0.25rem 0; color:#334155;"><strong>Laudo Técnico:</strong> <?= !empty($os['laudo']) ? htmlspecialchars($os['laudo']) : '<em>Nenhum laudo registado ainda.</em>' ?></p>
        </div>

        <div style="display:flex; gap:1rem; margin-top:2rem;">
            <button onclick="window.print()" style="background:#10b981; color:white; padding:0.6rem 1.2rem; border:none; border-radius:4px; font-weight:bold; cursor:pointer;">Imprimir OS</button>
            <a href="ordens.php" style="background:#64748b; color:white; padding:0.6rem 1.2rem; border-radius:4px; text-decoration:none; font-weight:bold;">Voltar para a Listagem</a>
        </div>
    </div>
</body>
</html>
