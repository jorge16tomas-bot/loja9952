<?php // templates/Veiculos/detalhe.php ?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width:900px; margin:0 auto; padding:20px; }
        .voltar { display:inline-block; margin-bottom:18px; color:#1565C0; text-decoration:none; }
        .foto { width:100%; max-height:380px; object-fit:cover; background:#eee; border:1px solid #ddd; border-radius:8px; }
        .preco { color:#1565C0; font-size:1.6rem; font-weight:bold; }
        dl { display:grid; grid-template-columns:160px 1fr; gap:10px 16px; }
        dt { font-weight:bold; color:#333; }
        dd { margin:0; }
    </style>
</head>
<body>
    <a class="voltar" href="/">Voltar ao catálogo</a>

    <h1><?= htmlspecialchars($veiculo['marca'] . ' ' . $veiculo['modelo'], ENT_QUOTES, 'UTF-8') ?></h1>

    <img class="foto"
         src="<?= !empty($veiculo['imagem']) ? '/uploads/' . htmlspecialchars($veiculo['imagem'], ENT_QUOTES, 'UTF-8') : '/img/placeholder.svg' ?>"
         alt="<?= htmlspecialchars($veiculo['marca'] . ' ' . $veiculo['modelo'], ENT_QUOTES, 'UTF-8') ?>">

    <p class="preco"><?= number_format((float) $veiculo['preco'], 2, ',', '.') ?> €</p>

    <dl>
        <dt>Marca</dt>
        <dd><?= htmlspecialchars($veiculo['marca'], ENT_QUOTES, 'UTF-8') ?></dd>

        <dt>Modelo</dt>
        <dd><?= htmlspecialchars($veiculo['modelo'], ENT_QUOTES, 'UTF-8') ?></dd>

        <dt>Ano</dt>
        <dd><?= htmlspecialchars((string) $veiculo['ano'], ENT_QUOTES, 'UTF-8') ?></dd>

        <dt>Quilómetros</dt>
        <dd><?= number_format((float) $veiculo['quilometros'], 0, '.', '.') ?> km</dd>

        <dt>Combustível</dt>
        <dd><?= htmlspecialchars($veiculo['combustivel'], ENT_QUOTES, 'UTF-8') ?></dd>

        <dt>Cilindrada</dt>
        <dd><?= htmlspecialchars((string) $veiculo['cilindrada'], ENT_QUOTES, 'UTF-8') ?> cc</dd>
    </dl>

    <?php if (!empty($veiculo['descricao'])): ?>
        <h2>Descrição</h2>
        <p><?= nl2br(htmlspecialchars($veiculo['descricao'], ENT_QUOTES, 'UTF-8')) ?></p>
    <?php endif ?>
</body>
</html>
