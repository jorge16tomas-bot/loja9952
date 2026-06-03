<?php
namespace App\Controller;

use App\Model\ClienteModel;
use PDOException;

class AuthController {
    private ClienteModel $model;

    public function __construct() {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $this->model = new ClienteModel();
    }

    public function loginForm(): void {
        $titulo = 'Login';

        require __DIR__ . '/../../templates/auth/login.php';
    }

    public function login(): void {
        \csrf_validar();

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $erro = 'Preenche o email e a password.';
            require __DIR__ . '/../../templates/auth/login.php';
            return;
        }

        $cliente = $this->model->getByEmail($email);

        if ($cliente === false || !password_verify($password, $cliente['password'])) {
            $erro = 'Email ou password invalidos.';
            require __DIR__ . '/../../templates/auth/login.php';
            return;
        }

        session_regenerate_id(true);
        $_SESSION['cliente_id'] = (int) $cliente['id'];
        $_SESSION['cliente_nome'] = $cliente['nome'];
        $_SESSION['cliente_email'] = $cliente['email'];
        $_SESSION['msg_ok'] = 'Login efetuado com sucesso.';

        header('Location: ' . \app_url('/'));
        exit;
    }

    public function registarForm(): void {
        $titulo = 'Registar';

        require __DIR__ . '/../../templates/auth/registar.php';
    }

    public function registar(): void {
        \csrf_validar();

        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $erros = [];

        if ($nome === '') {
            $erros[] = 'Preenche o nome.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erros[] = 'Indica um email valido.';
        }

        if (strlen($password) < 6) {
            $erros[] = 'A password deve ter pelo menos 6 caracteres.';
        }

        if ($email !== '' && $this->model->getByEmail($email) !== false) {
            $erros[] = 'Ja existe uma conta com este email.';
        }

        if (!empty($erros)) {
            require __DIR__ . '/../../templates/auth/registar.php';
            return;
        }

        try {
            $clienteId = $this->model->criar($nome, $email, $password);
        } catch (PDOException $e) {
            $erro = 'Nao foi possivel criar a conta.';
            require __DIR__ . '/../../templates/auth/registar.php';
            return;
        }

        session_regenerate_id(true);
        $_SESSION['cliente_id'] = $clienteId;
        $_SESSION['cliente_nome'] = $nome;
        $_SESSION['cliente_email'] = $email;
        $_SESSION['msg_ok'] = 'Conta criada com sucesso.';

        header('Location: ' . \app_url('/'));
        exit;
    }

    public function logout(): void {
        unset($_SESSION['cliente_id'], $_SESSION['cliente_nome'], $_SESSION['cliente_email']);

        header('Location: ' . \app_url('/login'));
        exit;
    }
}
