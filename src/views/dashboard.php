<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header('Location: ../../index.php'); exit; }
require_once '../../config/db.php';

$nomeUsuario = $_SESSION['usuario_nome'] ?? 'Administrador';
$perfilUsuario = $_SESSION['usuario_perfil'] ?? 'ADMIN';

$osAbertas = $pdo->query("SELECT COUNT(*) FROM ordens_servico WHERE status != 'Concluída' AND status != 'Cancelada'")->fetchColumn();
$osConcluidas = $pdo->query("SELECT COUNT(*) FROM ordens_servico WHERE status = 'Concluída'")->fetchColumn();
$totalClientes = $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><title>Painel — TechOS</title></head>
<body style="margin:0; font-family:sans-serif; background:#f8fafc; display:flex; height:100vh;">
    <div style="width:260px; background:#0f172a; color:white; display:flex; flex-direction:column;">
        <div style="padding:1.5rem; font-size:1.25rem; font-weight:bold; border-bottom:1px solid #1e293b; text-align:center;">TechOS — Gestão</div>
        <nav style="flex:1; padding:1.5rem 1rem; display:flex; flex-direction:column; gap:0.75rem;">
            <a href="dashboard.php" style="color:white; text-decoration:none; padding:0.75rem 1rem; background:#2563eb; border-radius:6px; font-weight:bold;">📊 Painel Principal</a>
            <a href="ordens.php" style="color:#94a3b8; text-decoration:none; padding:0.75rem 1rem; border-radius:6px;">🛠️ Ordens de Serviço</a>
            <a href="clientes.php" style="color:#94a3b8; text-decoration:none; padding:0.75rem 1rem; border-radius:6px;">👥 Clientes</a>
            <a href="equipamentos.php" style="color:#94a3b8; text-decoration:none; padding:0.75rem 1rem; border-radius:6px;">💻 Equipamentos</a>
        </nav>
        <div style="padding:1rem; border-top:1px solid #1e293b; text-align:center;"><a href="../../index.php?logout=true" style="color:#ef4444; text-decoration:none; font-size:0.9rem; font-weight:bold;">Sair do Sistema</a></div>
    </div>
    <div style="flex:1; display:flex; flex-direction:column; overflow-y:auto;">
        <header style="background:white; padding:1rem 2rem; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
            <h1 style="margin:0; font-size:1.25rem; color:#1e293b;">Painel de Controlo</h1>
            <div style="color:#475569; font-size:0.95rem;">Olá, <strong><?= htmlspecialchars($nomeUsuario) ?></strong> (<em><?= htmlspecialchars($perfilUsuario) ?></em>)</div>
        </header>
        <main style="padding:2rem;">
            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:1.5rem; margin-bottom:2rem;">
                <div style="background:white; padding:1.5rem; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1); border-left:4px solid #2563eb;">
                    <span style="color:#64748b; font-size:0.85rem; font-weight:bold;">Ordens Ativas</span>
                    <h2 style="margin:0.5rem 0 0 0; font-size:1.8rem; color:#0f172a;"><?= $osAbertas ?></h2>
                </div>
                <div style="background:white; padding:1.5rem; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1); border-left:4px solid #10b981;">
                    <span style="color:#64748b; font-size:0.85rem; font-weight:bold;">Ordens Concluídas</span>
                    <h2 style="margin:0.5rem 0 0 0; font-size:1.8rem; color:#0f172a;"><?= $osConcluidas ?></h2>
                </div>
                <div style="background:white; padding:1.5rem; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1); border-left:4px solid #f59e0b;">
                    <span style="color:#64748b; font-size:0.85rem; font-weight:bold;">Clientes Registados</span>
                    <h2 style="margin:0.5rem 0 0 0; font-size:1.8rem; color:#0f172a;"><?= $totalClientes ?></h2>
                </div>
            </div>
            <div style="background:white; padding:1.5rem; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1); display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <h3 style="margin:0 0 0.25rem 0; color:#1e293b;">Bem-vindo ao Sistema TechOS 🚀</h3>
                    <p style="margin:0; color:#64748b; font-size:0.9rem;">Utilize o menu lateral para gerir clientes, equipamentos e ordens de serviço.</p>
                </div>
                <a href="ordens.php" style="background:#2563eb; color:white; padding:0.75rem 1.25rem; border-radius:6px; text-decoration:none; font-weight:bold; font-size:0.9rem;">+ Nova Ordem de Serviço</a>
            </div>
        </main>
    </div>
</body>
</html>
