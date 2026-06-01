<?php
// templates/Veiculos/detalhe.php
$csrfToken = csrf_token();
$idsCarrinho = $_SESSION['carrinho'] ?? [];
$idsCarrinho = is_array($idsCarrinho) ? array_map('intval', $idsCarrinho) : [];
$estaNoCarrinho = in_array((int) $veiculo['id'], $idsCarrinho, true);
$nomeVeiculo = $veiculo['marca'] . ' ' . $veiculo['modelo'];
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?> - AutoShop</title>
    <style>
        body { font-family: Arial, sans-serif; max-width:900px; margin:0 auto; padding:20px; color:#222; }
        .topo { display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:20px; }
        a { color:#1565C0; text-decoration:none; }
        img { width:100%; max-width:640px; max-height:420px; object-fit:cover; border-radius:8px; background:#eee; border:1px solid #ddd; }
        table { border-collapse:collapse; margin:22px 0; width:100%; max-width:640px; }
        th, td { text-align:left; border-bottom:1px solid #e5e5e5; padding:10px 8px; }
        th { width:160px; color:#555; }
        .preco { font-size:1.2rem; color:#1565C0; }
        .acoes { display:flex; gap:12px; align-items:center; flex-wrap:wrap; margin-top:20px; }
        .botao { background:#1565C0; color:#fff; border:0; border-radius:4px; padding:10px 16px; cursor:pointer; font-size:1rem; }
        .botao.remover { background:#B3261E; }
        .nota { color:#555; margin:0; }
    </style>
</head>
<body>
    <?php require __DIR__ . '/../header.php'; ?>

    <div class="topo">
        <a href="<?= htmlspecialchars(app_url('/'), ENT_QUOTES, 'UTF-8') ?>">Voltar ao catalogo</a>
        <a href="<?= htmlspecialchars(app_url('/carrinho'), ENT_QUOTES, 'UTF-8') ?>">Ver carrinho</a>
    </div>

    <h1><?= htmlspecialchars($nomeVeiculo, ENT_QUOTES, 'UTF-8') ?></h1>

    <img src="<?= !empty($veiculo['imagem']) ? htmlspecialchars(app_url('/uploads/' . $veiculo['imagem']), ENT_QUOTES, 'UTF-8') : htmlspecialchars(app_url('/img/placeholder.svg'), ENT_QUOTES, 'UTF-8') ?>"
         alt="<?= htmlspecialchars($nomeVeiculo, ENT_QUOTES, 'UTF-8') ?>">

    <table>
        <tr><th>Marca</th><td><?= htmlspecialchars($veiculo['marca'], ENT_QUOTES, 'UTF-8') ?></td></tr>
        <tr><th>Modelo</th><td><?= htmlspecialchars($veiculo['modelo'], ENT_QUOTES, 'UTF-8') ?></td></tr>
        <tr><th>Ano</th><td><?= htmlspecialchars((string) $veiculo['ano'], ENT_QUOTES, 'UTF-8') ?></td></tr>
        <tr><th>Quilometros</th><td><?= number_format((float) $veiculo['quilometros'], 0, '.', '.') ?> km</td></tr>
        <tr><th>Combustivel</th><td><?= htmlspecialchars($veiculo['combustivel'], ENT_QUOTES, 'UTF-8') ?></td></tr>
        <?php if (!empty($veiculo['cilindrada'])): ?>
            <tr><th>Cilindrada</th><td><?= htmlspecialchars((string) $veiculo['cilindrada'], ENT_QUOTES, 'UTF-8') ?></td></tr>
        <?php endif ?>
        <tr><th>Preco</th><td><strong class="preco"><?= number_format((float) $veiculo['preco'], 2, ',', '.') ?> EUR</strong></td></tr>
    </table>

    <?php if (!empty($veiculo['descricao'])): ?>
        <h3>Descricao</h3>
        <p><?= nl2br(htmlspecialchars($veiculo['descricao'], ENT_QUOTES, 'UTF-8')) ?></p>
    <?php endif ?>

    <div class="acoes">
        <?php if ($estaNoCarrinho): ?>
            <form method="POST" action="<?= htmlspecialchars(app_url('/carrinho/remover'), ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="veiculo_id" value="<?= htmlspecialchars((string) $veiculo['id'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <button class="botao remover" type="submit">Remover do carrinho</button>
            </form>
            <p class="nota">Este veiculo ja esta no carrinho.</p>
        <?php else: ?>
            <form method="POST" action="<?= htmlspecialchars(app_url('/carrinho/adicionar'), ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="veiculo_id" value="<?= htmlspecialchars((string) $veiculo['id'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <button class="botao" type="submit">Adicionar ao carrinho</button>
            </form>
        <?php endif ?>
    </div>
</body>
</html>
