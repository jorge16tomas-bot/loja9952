<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Controller\AuthController;
use App\Controller\CarrinhoController;
use App\Controller\VeiculoController;

function csrf_token(): string {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_validar(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit('Pedido inválido.');
    }
}

function app_url(string $path = '/'): string {
    $base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $base = ($base === '/' || $base === '.') ? '' : rtrim($base, '/');
    $path = '/' . ltrim($path, '/');

    return $base . $path;
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$base = ($base === '/' || $base === '.') ? '' : rtrim($base, '/');

if ($base !== '' && strpos($path, $base) === 0) {
    $path = substr($path, strlen($base)) ?: '/';
}

if (strpos($path, '/index.php') === 0) {
    $path = substr($path, strlen('/index.php')) ?: '/';
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($path === '/' || $path === '/catalogo') {
    (new VeiculoController())->catalogo();
    return;
}

if ($path === '/login' && $method === 'GET') {
    (new AuthController())->loginForm();
    return;
}

if ($path === '/login' && $method === 'POST') {
    (new AuthController())->login();
    return;
}

if ($path === '/registar' && $method === 'GET') {
    (new AuthController())->registarForm();
    return;
}

if ($path === '/registar' && $method === 'POST') {
    (new AuthController())->registar();
    return;
}

if ($path === '/logout') {
    (new AuthController())->logout();
    return;
}

if (preg_match('#^/veiculo/detalhe/(\d+)$#', $path, $matches)) {
    (new VeiculoController())->detalhe((int) $matches[1]);
    return;
}

if ($path === '/carrinho' && $method === 'GET') {
    (new CarrinhoController())->ver();
    return;
}

if ($path === '/carrinho/adicionar' && $method === 'POST') {
    (new CarrinhoController())->adicionar();
    return;
}

if ($path === '/carrinho/remover' && $method === 'POST') {
    (new CarrinhoController())->remover();
    return;
}

http_response_code(404);
echo 'Página não encontrada.';
