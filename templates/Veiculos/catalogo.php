<?php // templates/Veiculos/catalogo.php ?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width:1100px; margin:0 auto; padding:20px; }
        .filtros { background:#f0f4f8; padding:16px; border-radius:8px; margin-bottom:24px; display:flex; gap:12px; flex-wrap:wrap; }
        .filtros input, .filtros select { padding:8px; border:1px solid #ccc; border-radius:4px; }
        .filtros button { background:#1565C0; color:#fff; padding:8px 18px; border:none; border-radius:4px; cursor:pointer; }
        .grelha { display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:20px; }
        .card { border:1px solid #ddd; border-radius:8px; overflow:hidden; transition:box-shadow .2s; }
        .card:hover { box-shadow:0 4px 16px rgba(0,0,0,.12); }
        .card img { width:100%; height:180px; object-fit:cover; background:#eee; }
        .card-body { padding:14px; }
        .card-body h3 { margin:0 0 6px; font-size:1rem; color:#1A237E; }
        .preco { font-size:1.3rem; font-weight:bold; color:#1565C0; }
        .detalhe { display:inline-block; margin-top:10px; background:#1565C0; color:#fff;
                   padding:7px 14px; border-radius:4px; text-decoration:none; font-size:.9rem; }
    </style>
</head>
<body>
    <h1>AutoShop - Catálogo de Veículos</h1>

    <form class="filtros" method="GET" action="">
        <select name="marca_id">
            <option value="">Todas as marcas</option>
            <?php foreach ($marcas as $m): ?>
            <option value="<?= htmlspecialchars((string) $m['id'], ENT_QUOTES, 'UTF-8') ?>"
                <?= (($_GET['marca_id'] ?? '') == $m['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($m['nome'], ENT_QUOTES, 'UTF-8') ?>
            </option>
            <?php endforeach ?>
        </select>
        <select name="combustivel">
            <option value="">Combustível</option>
            <?php foreach (['Gasolina', 'Diesel', 'Elétrico', 'Híbrido'] as $c): ?>
            <option value="<?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?>"
                <?= (($_GET['combustivel'] ?? '') === $c) ? 'selected' : '' ?>>
                <?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?>
            </option>
            <?php endforeach ?>
        </select>
        <input type="number" name="preco_max" placeholder="Preço máx. (€)"
               value="<?= htmlspecialchars($_GET['preco_max'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <input type="number" name="ano_min" placeholder="Ano mínimo"
               value="<?= htmlspecialchars($_GET['ano_min'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <input type="text" name="pesquisa" placeholder="Pesquisar modelo..."
               value="<?= htmlspecialchars($_GET['pesquisa'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Filtrar</button>
        <a href="/" style="padding:8px 14px;color:#555;text-decoration:none;">Limpar</a>
    </form>

    <p><?= count($veiculos) ?> veículo(s) encontrado(s)</p>

    <?php if (empty($veiculos)): ?>
        <p style="color:#888;">Nenhum veículo corresponde aos filtros selecionados.</p>
    <?php else: ?>
    <div class="grelha">
    <?php foreach ($veiculos as $v): ?>
        <div class="card">
            <img src="<?= !empty($v['imagem']) ? '/uploads/' . htmlspecialchars($v['imagem'], ENT_QUOTES, 'UTF-8') : '/img/placeholder.svg' ?>"
                 alt="<?= htmlspecialchars($v['marca'] . ' ' . $v['modelo'], ENT_QUOTES, 'UTF-8') ?>">
            <div class="card-body">
                <h3><?= htmlspecialchars($v['marca'] . ' ' . $v['modelo'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p>
                    <?= htmlspecialchars((string) $v['ano'], ENT_QUOTES, 'UTF-8') ?> -
                    <?= number_format((float) $v['quilometros'], 0, '.', '.') ?> km -
                    <?= htmlspecialchars($v['combustivel'], ENT_QUOTES, 'UTF-8') ?>
                </p>
                <div class="preco"><?= number_format((float) $v['preco'], 2, ',', '.') ?> €</div>
                <a class="detalhe" href="/veiculo/detalhe/<?= htmlspecialchars((string) $v['id'], ENT_QUOTES, 'UTF-8') ?>">Ver detalhe</a>
            </div>
        </div>
    <?php endforeach ?>
    </div>
    <?php endif ?>
</body>
</html>
