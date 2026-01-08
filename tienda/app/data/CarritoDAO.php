<?php
declare(strict_types=1);

final class CarritoDAO
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function obtenerCarrito(int $idUsuario): array
    {
        $sql = "SELECT
                    c.id_producto,
                    c.cantidad,
                    p.nombre,
                    p.precio,
                    p.stock,
                    p.imagen
                FROM carrito c
                INNER JOIN productos p ON p.id_producto = c.id_producto
                WHERE c.id_usuario = :id_usuario
                ORDER BY c.id_producto DESC";

        $st = $this->db->prepare($sql);
        $st->execute([':id_usuario' => $idUsuario]);

        return $st->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    // Añadir: si ya existe, suma; si no, inserta
    public function anadir(int $idUsuario, int $idProducto, int $cantidad): void
    {
        $sql = "INSERT INTO carrito (id_usuario, id_producto, cantidad)
                VALUES (:id_usuario, :id_producto, :cantidad)
                ON DUPLICATE KEY UPDATE cantidad = cantidad + VALUES(cantidad)";

        $st = $this->db->prepare($sql);
        $st->execute([
            ':id_usuario' => $idUsuario,
            ':id_producto' => $idProducto,
            ':cantidad' => $cantidad,
        ]);
    }

    // Actualizar: aquí no se suma, se fija el valor
    public function setCantidad(int $idUsuario, int $idProducto, int $cantidad): void
    {
        $sql = "UPDATE carrito
                SET cantidad = :cantidad
                WHERE id_usuario = :id_usuario AND id_producto = :id_producto";

        $st = $this->db->prepare($sql);
        $st->execute([
            ':cantidad' => $cantidad,
            ':id_usuario' => $idUsuario,
            ':id_producto' => $idProducto,
        ]);
    }

    public function eliminar(int $idUsuario, int $idProducto): void
    {
        $sql = "DELETE FROM carrito
                WHERE id_usuario = :id_usuario AND id_producto = :id_producto";

        $st = $this->db->prepare($sql);
        $st->execute([
            ':id_usuario' => $idUsuario,
            ':id_producto' => $idProducto,
        ]);
    }

    public function vaciarCarrito(int $idUsuario): void
    {
        $sql = "DELETE FROM carrito WHERE id_usuario = :id_usuario";
        $st = $this->db->prepare($sql);
        $st->execute([':id_usuario' => $idUsuario]);
    }
}
