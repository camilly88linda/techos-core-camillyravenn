<?php
session_start();
require_once 'config/db.php';

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

if (isset($_SESSION['usuario_id'])) {
    header('Location: src/views/dashboard.php');
    exit;
}

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && ($senha === $user['senha'] || password_verify($senha, $user['senha']))) {
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nome'] = $user['nome'];
        $_SESSION['usuario_perfil'] = $user['perfil'];
        header('Location: src/views/dashboard.php');
        exit;
    } else {
        $erro = 'E-mail ou palavra-passe inválidos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><title>Login — TechOS</title></head>
<body style="margin:0; font-family:sans-serif; background:#0f172a; display:flex; justify-content:center; align-items:center; height:100vh;">
    <div style="background:white; padding:2.5rem; border-radius:8px; width:100%; max-width:380px; box-shadow:0 4px 12px rgba(0,0,0,0.3);">
        <h2 style="margin-top:0; text-align:center; color:#1e293b;">TechOS — Acesso</h2>
        <?php if($erro): ?><div style="background:#fee2e2; color:#991b1b; padding:0.75rem; border-radius:4px; margin-bottom:1rem; font-size:0.9rem;"><?= $erro ?></div><?php endif; ?>
        <form method="POST" style="display:flex; flex-direction:column; gap:1rem;">
            <div><label style="font-size:0.85rem; font-weight:bold; color:#334155;">E-mail</label><input type="email" name="email" required value="admin@techos.com" style="width:100%; padding:0.6rem; border:1px solid #cbd5e1; border-radius:4px; box-sizing:border-box;"></div>
            <div><label style="font-size:0.85rem; font-weight:bold; color:#334155;">Palavra-passe</label><input type="password" name="senha" required value="123456" style="width:100%; padding:0.6rem; border:1px solid #cbd5e1; border-radius:4px; box-sizing:border-box;"></div>
            <button type="submit" style="background:#2563eb; color:white; padding:0.75rem; border:none; border-radius:4px; font-weight:bold; cursor:pointer; font-size:1rem;">Entrar</button>
        </form>
    </div>
</body>
</html>
