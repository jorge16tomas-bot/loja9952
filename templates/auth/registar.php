<?php
// templates/auth/registar.php
$csrfToken = csrf_token();
$errosView = [];

if (!empty($erro)) {
    $errosView[] = $erro;
}

if (!empty($erros) && is_array($erros)) {
    $errosView = array_merge($errosView, $erros);
}

if (!empty($_SESSION['msg_erro'])) {
    $errosView[] = $_SESSION['msg_erro'];
    unset($_SESSION['msg_erro']);
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Registar - AutoShop</title>
    <style>
        body { font-family: Arial, sans-serif; max-width:720px; margin:0 auto; padding:20px; color:#222; }
        .auth { max-width:420px; margin:32px auto; }
        label { display:block; margin:14px 0 6px; font-weight:bold; }
        input { width:100%; box-sizing:border-box; padding:10px; border:1px solid #ccc; border-radius:4px; }
        button { margin-top:18px; background:#1565C0; color:#fff; border:0; border-radius:4px; padding:10px 16px; cursor:pointer; }
        .erro { color:#B3261E; background:#FCEEEE; border:1px solid #F3B6B6; border-radius:4px; padding:10px 12px; }
        .alternar { margin-top:18px; }
        a { color:#1565C0; text-decoration:none; }
    </style>
</head>
<body>
    <?php require __DIR__ . '/../header.php'; ?>

    <main class="auth">
        <h1>Criar conta</h1>

        <?php foreach ($errosView as $mensagem): ?>
            <p class="erro"><?= htmlspecialchars((string) $mensagem, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endforeach ?>

        <form method="POST" action="<?= htmlspecialchars(app_url('/registar'), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <label for="nome">Nome</label>
            <input id="nome" type="text" name="nome" value="<?= htmlspecialchars($_POST['nome'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>

            <button type="submit">Registar</button>
        </form>

        <p class="alternar">Ja tens conta? <a href="<?= htmlspecialchars(app_url('/login'), ENT_QUOTES, 'UTF-8') ?>">Entrar</a></p>
    </main>
</body>
</html>
