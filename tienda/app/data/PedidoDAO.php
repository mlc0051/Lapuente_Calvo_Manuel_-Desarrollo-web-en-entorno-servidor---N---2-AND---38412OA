<?php
declare(strict_types=1);

final class PedidoDAO
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function crearPedido(int $idUsuario, float $total, array $items): int
    {
        return $this->crearPedidoConItems($idUsuario, $total, $items);
    }

    public function crearPedidoConItems(int $idUsuario, float $total, array $items): int
    {
        if ($idUsuario <= 0) {
            throw new RuntimeException('Usuario inválido.');
        }
        if (empty($items)) {
            throw new RuntimeException('El carrito está vacío.');
        }

        $this->db->beginTransaction();

        try {
            //  Insert cabecera pedido
            $sqlPedido = "INSERT INTO pedidos (id_usuario, total, fecha) VALUES (?, ?, NOW())";
            $stPedido = $this->db->prepare($sqlPedido);
            $stPedido->execute([$idUsuario, $total]);

            $idPedido = (int) $this->db->lastInsertId();
            if ($idPedido <= 0) {
                throw new RuntimeException('No se pudo crear el pedido.');
            }

            //  Insert líneas pedido
            $sqlItem = "INSERT INTO pedido_items (id_pedido, id_producto, nombre_producto, precio_unitario, cantidad)
                        VALUES (?, ?, ?, ?, ?)";
            $stItem = $this->db->prepare($sqlItem);

            foreach ($items as $it) {
                $idProducto = (int) ($it['id_producto'] ?? 0);
                $nombreProd = (string) ($it['nombre_producto'] ?? '');
                $precioUnit = (float) ($it['precio_unitario'] ?? 0);
                $cantidad = (int) ($it['cantidad'] ?? 0);

                if ($idProducto <= 0 || $cantidad <= 0 || $nombreProd === '') {
                    throw new RuntimeException('Línea de pedido inválida.');
                }

                $stItem->execute([$idPedido, $idProducto, $nombreProd, $precioUnit, $cantidad]);
            }

            $this->db->commit();
            return $idPedido;

        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function historicoUsuario(int $idUsuario): array
    {
        $sql = "SELECT id_pedido, id_usuario, total, fecha
                FROM pedidos
                WHERE id_usuario = ?
                ORDER BY fecha DESC, id_pedido DESC";
        $st = $this->db->prepare($sql);
        $st->execute([$idUsuario]);
        return $st->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function itemsDePedido(int $idPedido): array
    {
        $sql = "SELECT id_item, id_pedido, id_producto, nombre_producto, precio_unitario, cantidad
                FROM pedido_items
                WHERE id_pedido = ?
                ORDER BY id_item ASC";
        $st = $this->db->prepare($sql);
        $st->execute([$idPedido]);
        return $st->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}
