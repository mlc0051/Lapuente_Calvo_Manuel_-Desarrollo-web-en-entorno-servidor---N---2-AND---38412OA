<?php
declare(strict_types=1);

final class UsuarioService
{
    private UsuarioDAO $dao;

    public function __construct()
    {
        $this->dao = new UsuarioDAO();
    }

    public function login(string $email, string $password): void
    {
        $email = trim($email);

        if ($email === '' || $password === '') {
            throw new RuntimeException('Email y contraseña son obligatorios.');
        }

        $u = $this->dao->buscarPorEmail($email);

        if (!$u) {
            throw new RuntimeException('Credenciales incorrectas.');
        }

        if ((int) ($u['activo'] ?? 0) !== 1) {
            throw new RuntimeException('Usuario desactivado.');
        }

        $hash = (string) ($u['password_hash'] ?? '');
        if ($hash === '' || !password_verify($password, $hash)) {
            throw new RuntimeException('Credenciales incorrectas.');
        }

        // Guardar sesión 
        Auth::login([
            'id_usuario' => (int) $u['id_usuario'],
            'tipo' => (string) $u['tipo'],
            'nombre' => (string) $u['nombre'],
            'email' => (string) $u['email'],
        ]);
    }

    public function registro(string $nombre, string $email, string $password): void
    {
        $nombre = trim($nombre);
        $email = trim($email);

        if ($nombre === '' || $email === '' || $password === '') {
            throw new RuntimeException('Nombre, email y contraseña son obligatorios.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Email no válido.');
        }

        if (mb_strlen($password) < 6) {
            throw new RuntimeException('La contraseña debe tener al menos 6 caracteres.');
        }

        $existe = $this->dao->buscarPorEmail($email);
        if ($existe) {
            throw new RuntimeException('Ese email ya está registrado.');
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);

        $id = $this->dao->crearCliente($nombre, $email, $hash);

        // Auto-login tras registro
        Auth::login([
            'id_usuario' => $id,
            'tipo' => 'cliente',
            'nombre' => $nombre,
            'email' => $email,
        ]);
    }

    // Admin: listar usuarios
    public function listarUsuarios(): array
    {
        return $this->dao->listarTodos();
    }

    // Admin: activar/desactivar
    public function toggleActivo(int $idUsuario): void
    {
        if ($idUsuario <= 0)
            return;
        $this->dao->toggleActivo($idUsuario);
    }

    // Admin: cambiar rol
    public function cambiarTipo(int $idUsuario, string $tipo): void
    {
        if ($idUsuario <= 0)
            return;
        if (!in_array($tipo, ['admin', 'cliente'], true))
            return;

        $this->dao->cambiarTipo($idUsuario, $tipo);
    }

    // Admin: eliminar usuario
    public function eliminar(int $idUsuario): void
    {
        if ($idUsuario <= 0)
            return;
        $this->dao->eliminar($idUsuario);
    }
}
