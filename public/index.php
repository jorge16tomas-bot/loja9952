<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Controller\VeiculoController;

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

if ($basePath !== '' && $basePath !== '/' && str_starts_with($path, $basePath)) {
    $path = substr($path, strlen($basePath)) ?: '/';
}

$controller = new VeiculoController();

if ($path === '/' || $path === '/catalogo') {
    $controller->catalogo();
    return;
}

if (preg_match('#^/veiculo/detalhe/(\d+)$#', $path, $matches)) {
    $controller->detalhe((int) $matches[1]);
    return;
}

http_response_code(404);
echo 'Página não encontrada.';
