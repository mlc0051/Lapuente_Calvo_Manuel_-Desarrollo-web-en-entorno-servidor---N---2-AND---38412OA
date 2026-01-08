<?php
declare(strict_types=1);

final class CarritoController
{
    private CarritoService $service;
    private PedidoService $pedidoService;

    public function __construct()
    {
        $this->service = new CarritoService();
        $this->pedidoService = new PedidoService();
    }

    private function requireLogin(): array
    {
        $u = Auth::user();
        if (!$u) {
            header('Location: index.php?route=login');
            exit;
        }
        return $u;
    }

    public function ver(?string $error = null): void
    {
        $u = $this->requireLogin();

        $items = $this->service->verCarrito((int) $u['id_usuario']);
        require __DIR__ . '/../../public/views/carrito.php';
    }

    public function anadir(): void
    {
        $u = $this->requireLogin();

        try {
            $idProducto = (int) ($_POST['id_producto'] ?? 0);
            $cantidad = (int) ($_POST['cantidad'] ?? 1);

            $this->service->anadir((int) $u['id_usuario'], $idProducto, $cantidad);
            header('Location: index.php?route=carrito');
            exit;

        } catch (Throwable $e) {
            $this->ver($e->getMessage());
        }
    }

    public function actualizar(): void
    {
        $u = $this->requireLogin();

        try {
            $cantidades = $_POST['cantidades'] ?? [];
            if (!is_array($cantidades)) {
                throw new RuntimeException('Datos de cantidades inválidos.');
            }

            $this->service->actualizarCantidades((int) $u['id_usuario'], $cantidades);

            header('Location: index.php?route=carrito');
            exit;

        } catch (Throwable $e) {
            $this->ver($e->getMessage());
        }
    }

    public function eliminar(): void
    {
        $u = $this->requireLogin();

        $idProducto = (int) ($_POST['id_producto'] ?? 0);
        if ($idProducto > 0) {
            $this->service->eliminar((int) $u['id_usuario'], $idProducto);
        }

        header('Location: index.php?route=carrito');
        exit;
    }

    public function confirmarCompra(): void
    {
        $u = $this->requireLogin();

        try {
            $resultado = $this->pedidoService->confirmarCompra((int) $u['id_usuario']);
            require __DIR__ . '/../../public/views/confirmar_compra.php';


        } catch (Throwable $e) {
            $error = $e->getMessage();
            require __DIR__ . '/../../public/views/confirmar_compra.php';

        }
    }
}
