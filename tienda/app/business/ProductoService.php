<?php
declare(strict_types=1);

final class ProductoService
{
    private ProductoDAO $dao;

    public function __construct()
    {
        $this->dao = new ProductoDAO();
    }

    public function getCatalogo(): array
    {
        $productos = $this->dao->obtenerCatalogo();

        foreach ($productos as &$p) {
            $p['sin_stock'] = ((int) ($p['stock'] ?? 0) <= 0);
        }
        unset($p);

        return $productos;
    }

    public function getPorId(int $idProducto): ?array
    {
        if ($idProducto <= 0)
            return null;
        return $this->dao->obtenerPorId($idProducto);
    }

    public function crear(array $data): int
    {
        $nombre = trim((string) ($data['nombre'] ?? ''));
        $desc = trim((string) ($data['descripcion'] ?? ''));
        $precio = (float) ($data['precio'] ?? 0);
        $stock = (int) ($data['stock'] ?? 0);
        $img = trim((string) ($data['imagen'] ?? ''));

        if ($nombre === '') {
            throw new RuntimeException('El nombre es obligatorio.');
        }
        if ($precio < 0) {
            throw new RuntimeException('El precio no puede ser negativo.');
        }
        if ($stock < 0) {
            throw new RuntimeException('El stock no puede ser negativo.');
        }

        return $this->dao->crear($nombre, $desc, $precio, $stock, $img);
    }

    public function actualizar(int $idProducto, array $data): void
    {
        if ($idProducto <= 0) {
            throw new RuntimeException('ID de producto inválido.');
        }

        $nombre = trim((string) ($data['nombre'] ?? ''));
        $desc = trim((string) ($data['descripcion'] ?? ''));
        $precio = (float) ($data['precio'] ?? 0);
        $stock = (int) ($data['stock'] ?? 0);
        $img = trim((string) ($data['imagen'] ?? ''));

        if ($nombre === '') {
            throw new RuntimeException('El nombre es obligatorio.');
        }
        if ($precio < 0) {
            throw new RuntimeException('El precio no puede ser negativo.');
        }
        if ($stock < 0) {
            throw new RuntimeException('El stock no puede ser negativo.');
        }

        $this->dao->actualizar($idProducto, $nombre, $desc, $precio, $stock, $img);
    }

    public function eliminar(int $idProducto): void
    {
        if ($idProducto <= 0)
            return;
        $this->dao->eliminar($idProducto);
    }

    public function restarStock(int $idProducto, int $cantidad): void
    {
        if ($idProducto <= 0 || $cantidad <= 0) {
            throw new RuntimeException('Datos de stock inválidos.');
        }
        $this->dao->restarStock($idProducto, $cantidad);
    }
}
