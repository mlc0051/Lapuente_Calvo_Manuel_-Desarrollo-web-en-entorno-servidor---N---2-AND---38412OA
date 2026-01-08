<?php
declare(strict_types=1);

final class ProductoDAO
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function obtenerCatalogo(): array
    {
        $sql = "SELECT id_producto, nombre, descripcion, precio, stock, imagen
                FROM productos
                ORDER BY id_producto DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function obtenerPorId(int $idProducto): ?array
    {
        $sql = "SELECT id_producto, nombre, descripcion, precio, stock, imagen
                FROM productos
                WHERE id_producto = :id
                LIMIT 1";

        $st = $this->db->prepare($sql);
        $st->execute([':id' => $idProducto]);
        $row = $st->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function crear(string $nombre, string $descripcion, float $precio, int $stock, string $imagen): int
    {
        $sql = "INSERT INTO productos (nombre, descripcion, precio, stock, imagen)
                VALUES (:nombre, :descripcion, :precio, :stock, :imagen)";

        $st = $this->db->prepare($sql);
        $st->execute([
            ':nombre' => $nombre,
            ':descripcion' => $descripcion,
            ':precio' => $precio,
            ':stock' => $stock,
            ':imagen' => $imagen,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $idProducto, string $nombre, string $descripcion, float $precio, int $stock, string $imagen): void
    {
        $sql = "UPDATE productos
                SET nombre = :nombre,
                    descripcion = :descripcion,
                    precio = :precio,
                    stock = :stock,
                    imagen = :imagen
                WHERE id_producto = :id";

        $st = $this->db->prepare($sql);
        $st->execute([
            ':nombre' => $nombre,
            ':descripcion' => $descripcion,
            ':precio' => $precio,
            ':stock' => $stock,
            ':imagen' => $imagen,
            ':id' => $idProducto,
        ]);
    }

    public function eliminar(int $idProducto): void
    {
        $sql = "DELETE FROM productos WHERE id_producto = :id";
        $st = $this->db->prepare($sql);
        $st->execute([':id' => $idProducto]);
    }

    public function restarStock(int $idProducto, int $cantidad): void
    {
        $sql = "UPDATE productos
                SET stock = stock - :cantidad
                WHERE id_producto = :id AND stock >= :cantidad";

        $st = $this->db->prepare($sql);
        $st->execute([
            ':cantidad' => $cantidad,
            ':id' => $idProducto,
        ]);
    }
}
