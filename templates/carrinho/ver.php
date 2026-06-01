<?php
// templates/carrinho/ver.php
$csrfToken = csrf_token();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width:1000px; margin:0 auto; padding:20px; color:#222; }
        .topo { display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:22px; }
        .voltar { color:#1565C0; text-decoration:none; }
        .lista { border:1px solid #ddd; border-radius:8px; overflow:hidden; }
        .item { display:grid; grid-template-columns:96px 1fr auto auto; align-items:center; gap:16px; padding:14px; border-bottom:1px solid #eee; }
        .item:last-child { border-bottom:0; }
        .item img { width:96px; height:64px; object-fit:cover; background:#eee; border-radius:6px; border:1px solid #ddd; }
        .nome { font-weight:bold; color:#1A237E; margin-bottom:4px; }
        .preco { font-weight:bold; color:#1565C0; white-space:nowrap; }
        .remover { background:#B3261E; color:#fff; border:0; border-radius:4px; padding:8px 12px; cursor:pointer; }
        .resumo { display:flex; justify-content:space-between; align-items:center; gap:16px; margin-top:22px; padding-top:18px; border-top:1px solid #ddd; }
        .checkout { background:#9aa8b8; color:#fff; padding:10px 16px; border:0; border-radius:4px; cursor:not-allowed; }
        .vazio { background:#f0f4f8; border-radius:8px; padding:24px; color:#555; }
        .mensagem { margin-bottom:16px; padding:10px 12px; border-radius:4px; background:#eef7ee; color:#27632a; }
        .mensagem.info { background:#eef2f7; color:#334155; }
        @media (max-width:700px) {
            .topo, .resumo { align-items:flex-start; flex-direction:column; }
            .item { grid-template-columns:80px 1fr; }
            .item img { width:80px; height:56px; }
            .preco, .item form { grid-column:2; }
        }
    </style>
</head>
<body>
    <?php require __DIR__ . '/../header.php'; ?>

    <div class="topo">
        <h1><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></h1>
        <a class="voltar" href="<?= htmlspecialchars(app_url('/'), ENT_QUOTES, 'UTF-8') ?>">Continuar a ver veiculos</a>
    </div>

    <?php if (!empty($_SESSION['msg_ok'])): ?>
        <p class="mensagem"><?= htmlspecialchars($_SESSION['msg_ok'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php unset($_SESSION['msg_ok']); ?>
    <?php endif ?>

    <?php if (!empty($_SESSION['msg_info'])): ?>
        <p class="mensagem info"><?= htmlspecialchars($_SESSION['msg_info'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php unset($_SESSION['msg_info']); ?>
    <?php endif ?>

    <?php if (empty($veiculos)): ?>
        <div class="vazio">
            <p>O carrinho de compras esta vazio.</p>
            <a class="voltar" href="<?= htmlspecialchars(app_url('/'), ENT_QUOTES, 'UTF-8') ?>">Voltar ao catalogo</a>
        </div>
    <?php else: ?>
        <div class="lista">
            <?php foreach ($veiculos as $v): ?>
                <article class="item">
                    <img src="<?= !empty($v['imagem']) ? htmlspecialchars(app_url('/uploads/' . $v['imagem']), ENT_QUOTES, 'UTF-8') : htmlspecialchars(app_url('/img/placeholder.svg'), ENT_QUOTES, 'UTF-8') ?>"
                         alt="<?= htmlspecialchars($v['marca'] . ' ' . $v['modelo'], ENT_QUOTES, 'UTF-8') ?>">

                    <div>
                        <div class="nome">
                            <?= htmlspecialchars($v['marca'], ENT_QUOTES, 'UTF-8') ?>
                            <?= htmlspecialchars($v['modelo'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                        <a class="voltar" href="<?= htmlspecialchars(app_url('/veiculo/detalhe/' . $v['id']), ENT_QUOTES, 'UTF-8') ?>">Ver detalhe</a>
                    </div>

                    <div class="preco"><?= number_format((float) $v['preco'], 2, ',', '.') ?> EUR</div>

                    <form method="POST" action="<?= htmlspecialchars(app_url('/carrinho/remover'), ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="veiculo_id" value="<?= htmlspecialchars((string) $v['id'], ENT_QUOTES, 'UTF-8') ?>">
                        <button class="remover" type="submit">Remover</button>
                    </form>
                </article>
            <?php endforeach ?>
        </div>

        <div class="resumo">
            <strong>Total de veiculos no carrinho: <?= count($veiculos) ?></strong>
            <button class="checkout" type="button" disabled>Prosseguir para reserva</button>
        </div>
    <?php endif ?>
</body>
</html>
