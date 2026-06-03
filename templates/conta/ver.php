<?php
$clienteNome = $_SESSION['cliente_nome'] ?? '';
$clienteEmail = $_SESSION['cliente_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>A minha conta - AutoShop</title>
    <style>
        body { font-family: Arial, sans-serif; max-width:720px; margin:0 auto; padding:20px; color:#222; }
        .conta { max-width:520px; margin:32px auto; }
        .dados { border:1px solid #ddd; border-radius:8px; padding:18px; margin:20px 0; }
        .dados p { margin:8px 0; }
        .label { font-weight:bold; color:#444; }
        .reservas-placeholder { background:#f0f4f8; border:1px dashed #9bb5ce; border-radius:8px; padding:18px; color:#555; }
    </style>
</head>
<body>
    <?php require __DIR__ . '/../header.php'; ?>

    <main class="conta">
        <h1>Bem-vindo, <?= htmlspecialchars((string) $clienteNome, ENT_QUOTES, 'UTF-8') ?>!</h1>

        <section class="dados">
            <p><span class="label">Nome:</span> <?= htmlspecialchars((string) $clienteNome, ENT_QUOTES, 'UTF-8') ?></p>
            <p><span class="label">Email:</span> <?= htmlspecialchars((string) $clienteEmail, ENT_QUOTES, 'UTF-8') ?></p>
        </section>

        <section class="reservas-placeholder">
            As tuas reservas aparecerão aqui
        </section>
    </main>
</body>
</html>
