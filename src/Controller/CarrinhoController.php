<?php
namespace App\Controller;

use App\Model\VeiculoModel;

class CarrinhoController {
    private VeiculoModel $model;

    public function __construct() {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $this->model = new VeiculoModel();
    }

    public function ver(): void {
        $ids      = $this->getCarrinhoIds();
        $veiculos = array_map(fn($id) => $this->model->getById((int) $id), $ids);
        $veiculos = array_filter($veiculos);
        $titulo   = 'A minha lista de reservas';

        require __DIR__ . '/../../templates/carrinho/ver.php';
    }

    public function adicionar(): void {
        \csrf_validar();

        $id = (int) ($_POST['veiculo_id'] ?? 0);
        $veiculo = $id > 0 ? $this->model->getById($id) : false;

        if ($veiculo === false || empty($veiculo['disponivel'])) {
            $_SESSION['msg_info'] = 'Nao foi possivel adicionar este veiculo.';
            header('Location: ' . \app_url('/carrinho'));
            exit;
        }

        $carrinho = $this->getCarrinhoIds();

        if (!in_array($id, $carrinho, true)) {
            $carrinho[] = $id;
            $_SESSION['carrinho'] = $carrinho;
            $_SESSION['msg_ok'] = 'Veiculo adicionado a lista!';
        } else {
            $_SESSION['msg_info'] = 'Este veiculo ja esta na tua lista.';
        }

        header('Location: ' . \app_url('/carrinho'));
        exit;
    }

    public function remover(): void {
        \csrf_validar();

        $id = (int) ($_POST['veiculo_id'] ?? 0);
        $carrinho = $this->getCarrinhoIds();
        $carrinho = array_values(array_filter($carrinho, fn($i) => (int) $i !== $id));
        $_SESSION['carrinho'] = $carrinho;
        $_SESSION['msg_info'] = 'Veiculo removido da lista.';

        header('Location: ' . \app_url('/carrinho'));
        exit;
    }

    private function getCarrinhoIds(): array {
        $ids = $_SESSION['carrinho'] ?? [];

        if (!is_array($ids)) {
            return [];
        }

        $ids = array_map('intval', $ids);
        $ids = array_filter($ids, fn($id) => $id > 0);

        return array_values(array_unique($ids));
    }
}
