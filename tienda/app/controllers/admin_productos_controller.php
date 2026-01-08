<?php
declare(strict_types=1);

final class AdminProductosController
{
    private ProductoService $service;

    public function __construct()
    {
        $this->service = new ProductoService();
    }

    private function requireAdmin(): void
    {
        $u = Auth::user();
        if (!$u || ($u['tipo'] ?? '') !== 'admin') {
            header('Location: index.php?route=login');
            exit;
        }
    }

    public function index(?string $msg = null, ?string $error = null): void
    {
        $this->requireAdmin();

        $productos = $this->service->getCatalogo();
        require __DIR__ . '/../../public/views/admin_productos.php';
    }

    public function crear(): void
    {
        $this->requireAdmin();

        try {
            if (!Helpers::isPost()) {
                header('Location: index.php?route=admin_productos');
                exit;
            }

            $this->service->crear($_POST);
            header('Location: index.php?route=admin_productos');
            exit;

        } catch (Throwable $e) {
            $this->index(null, $e->getMessage());
        }
    }

    public function editar(): void
    {
        $this->requireAdmin();

        $id = (int) ($_GET['id'] ?? 0);
        $producto = $this->service->getPorId($id);

        if (!$producto) {
            header('Location: index.php?route=admin_productos');
            exit;
        }

        require __DIR__ . '/../../public/views/admin_producto_editar.php';
    }

    public function actualizar(): void
    {
        $this->requireAdmin();

        try {
            if (!Helpers::isPost()) {
                header('Location: index.php?route=admin_productos');
                exit;
            }

            $id = (int) ($_POST['id_producto'] ?? 0);
            $this->service->actualizar($id, $_POST);

            header('Location: index.php?route=admin_productos');
            exit;

        } catch (Throwable $e) {
            $id = (int) ($_POST['id_producto'] ?? 0);
            $producto = $this->service->getPorId($id);
            $error = $e->getMessage();
            require __DIR__ . '/../../public/views/admin_producto_editar.php';
        }
    }

    public function eliminar(): void
    {
        $this->requireAdmin();

        if (!Helpers::isPost()) {
            header('Location: index.php?route=admin_productos');
            exit;
        }

        $id = (int) ($_POST['id_producto'] ?? 0);
        if ($id > 0) {
            $this->service->eliminar($id);
        }

        header('Location: index.php?route=admin_productos');
        exit;
    }
}
