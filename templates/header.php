<?php
$clienteNome = $_SESSION['cliente_nome'] ?? null;
?>
<header class="site-header">
    <style>
        .site-header {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:16px;
            padding:12px 0;
            margin-bottom:20px;
            border-bottom:1px solid #ddd;
        }

        .site-header a {
            color:#1565C0;
            text-decoration:none;
        }

        .site-header nav {
            display:flex;
            align-items:center;
            gap:12px;
            flex-wrap:wrap;
        }

        .site-header .brand {
            font-weight:bold;
            color:#1A237E;
        }

        .site-header .botao-entrar {
            background:#1565C0;
            color:#fff;
            padding:8px 14px;
            border-radius:4px;
        }

        .site-header .cliente {
            color:#555;
        }
    </style>

    <a class="brand" href="<?= htmlspecialchars(app_url('/'), ENT_QUOTES, 'UTF-8') ?>">AutoShop</a>

    <nav>
        <a href="<?= htmlspecialchars(app_url('/'), ENT_QUOTES, 'UTF-8') ?>">Catalogo</a>
        <a href="<?= htmlspecialchars(app_url('/carrinho'), ENT_QUOTES, 'UTF-8') ?>">Carrinho</a>

        <?php if ($clienteNome): ?>
            <span class="cliente"><?= htmlspecialchars($clienteNome, ENT_QUOTES, 'UTF-8') ?></span>
            <a class="botao-entrar" href="<?= htmlspecialchars(app_url('/logout'), ENT_QUOTES, 'UTF-8') ?>">Sair</a>
        <?php else: ?>
            <a class="botao-entrar" href="<?= htmlspecialchars(app_url('/login'), ENT_QUOTES, 'UTF-8') ?>">Entrar</a>
        <?php endif ?>
    </nav>
</header>
