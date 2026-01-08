<?php
declare(strict_types=1);

final class UsuarioDAO
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function buscarPorEmail(string $email): ?array
    {
        $sql = "SELECT id_usuario, tipo, nombre, email, password_hash, activo
                FROM usuarios
                WHERE email = :email
                LIMIT 1";
        $st = $this->db->prepare($sql);
        $st->execute([':email' => $email]);
        $row = $st->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function buscarPorId(int $idUsuario): ?array
    {
        $sql = "SELECT id_usuario, tipo, nombre, email, password_hash, activo
                FROM usuarios
                WHERE id_usuario = :id
                LIMIT 1";
        $st = $this->db->prepare($sql);
        $st->execute([':id' => $idUsuario]);
        $row = $st->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    // Crea un usuario cliente (registro normal)
    public function crearCliente(string $nombre, string $email, string $passwordHash): int
    {
        $sql = "INSERT INTO usuarios (tipo, nombre, email, password_hash, activo, created_at)
                VALUES ('cliente', :nombre, :email, :hash, 1, NOW())";
        $st = $this->db->prepare($sql);
        $st->execute([
            ':nombre' => $nombre,
            ':email' => $email,
            ':hash' => $passwordHash,
        ]);

        return (int) $this->db->lastInsertId();
    }

    // Lista usuarios (para panel admin)
    public function listarTodos(): array
    {
        $sql = "SELECT id_usuario, tipo, nombre, email, activo, created_at
                FROM usuarios
                ORDER BY id_usuario DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function toggleActivo(int $idUsuario): void
    {
        $sql = "UPDATE usuarios
                SET activo = IF(activo = 1, 0, 1)
                WHERE id_usuario = :id";
        $st = $this->db->prepare($sql);
        $st->execute([':id' => $idUsuario]);
    }

    public function cambiarTipo(int $idUsuario, string $tipo): void
    {
        $sql = "UPDATE usuarios
                SET tipo = :tipo
                WHERE id_usuario = :id";
        $st = $this->db->prepare($sql);
        $st->execute([
            ':tipo' => $tipo,
            ':id' => $idUsuario,
        ]);
    }

    public function eliminar(int $idUsuario): void
    {
        $sql = "DELETE FROM usuarios WHERE id_usuario = :id";
        $st = $this->db->prepare($sql);
        $st->execute([':id' => $idUsuario]);
    }
}
