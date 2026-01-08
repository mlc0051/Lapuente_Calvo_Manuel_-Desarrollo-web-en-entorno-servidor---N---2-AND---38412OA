<?php
declare(strict_types=1);

final class UsuariosController
{
    private UsuarioService $service;

    public function __construct()
    {
        $this->service = new UsuarioService();
    }

    private function requireAdmin(): void
    {
        $u = Auth::user();
        if (!$u || ($u['tipo'] ?? '') !== 'admin') {
            header('Location: index.php?route=login');
            exit;
        }
    }

    public function index(): void
    {
        $this->requireAdmin();

        $usuarios = $this->service->listarUsuarios();
        require __DIR__ . '/../../public/views/admin_usuarios.php';
    }

    public function toggleActivo(): void
    {
        $this->requireAdmin();

        $id = (int)($_POST['id_usuario'] ?? 0);
        if ($id > 0) {
            $this->service->toggleActivo($id);
        }

        header('Location: index.php?route=admin_usuarios');
        exit;
    }

    public function cambiarTipo(): void
    {
        $this->requireAdmin();

        $id   = (int)($_POST['id_usuario'] ?? 0);
        $tipo = (string)($_POST['tipo'] ?? '');

        if ($id > 0 && in_array($tipo, ['admin', 'cliente'], true)) {
            $this->service->cambiarTipo($id, $tipo);
        }

        header('Location: index.php?route=admin_usuarios');
        exit;
    }
    public function eliminar(): void
    {
        $this->requireAdmin();

        $id = (int)($_POST['id_usuario'] ?? 0);

        // Evitar borrarte el admin con el que estás logueado
        $u = Auth::user();
        $miId = (int)($u['id_usuario'] ?? 0);

        if ($id > 0 && $id !== $miId) {
            $this->service->eliminar($id);
        }

        header('Location: index.php?route=admin_usuarios');
        exit;
    }
}
