<?php
declare(strict_types=1);

final class PedidoService
{
    private PedidoDAO $pedidoDao;
    private CarritoDAO $carritoDao;
    private ProductoDAO $productoDao;

    public function __construct()
    {
        $this->pedidoDao = new PedidoDAO();
        $this->carritoDao = new CarritoDAO();
        $this->productoDao = new ProductoDAO();
    }


    public function confirmarCompra(int $idUsuario): array
    {
        if ($idUsuario <= 0) {
            throw new RuntimeException('Usuario inválido.');
        }

        $itemsCarrito = $this->carritoDao->obtenerCarrito($idUsuario);
        if (empty($itemsCarrito)) {
            throw new RuntimeException('El carrito está vacío.');
        }


        $items = [];
        $total = 0.0;

        foreach ($itemsCarrito as $it) {
            $idProducto = (int) ($it['id_producto'] ?? 0);
            $cantidad = (int) ($it['cantidad'] ?? 0);

            // Ojo: en tu tabla productos el campo se llama "nombre" y "precio"
            $nombre = (string) ($it['nombre'] ?? $it['nombre_producto'] ?? '');
            $precioUnit = (float) ($it['precio'] ?? $it['precio_unitario'] ?? 0);

            $stock = (int) ($it['stock'] ?? 0);

            if ($idProducto <= 0 || $cantidad <= 0) {
                throw new RuntimeException('Hay una línea de carrito inválida.');
            }

            if ($stock > 0 && $cantidad > $stock) {
                throw new RuntimeException('Stock insuficiente para ' . ($nombre !== '' ? $nombre : 'un producto'));
            }

            $items[] = [
                'id_producto' => $idProducto,
                'nombre_producto' => $nombre,
                'precio_unitario' => $precioUnit,
                'cantidad' => $cantidad,
            ];

            $total += $precioUnit * $cantidad;
        }

        // Crear pedido 
        $idPedido = $this->pedidoDao->crearPedido($idUsuario, $total, $items);

        // Restar stock 
        foreach ($items as $it) {
            $this->productoDao->restarStock((int) $it['id_producto'], (int) $it['cantidad']);
        }

        // 3) Vaciar carrito
        $this->carritoDao->vaciarCarrito($idUsuario);

        return [
            'id_pedido' => $idPedido,
            'total' => $total,
        ];
    }

    public function historicoUsuario(int $idUsuario): array
    {
        if ($idUsuario <= 0) {
            return [];
        }

        $pedidos = $this->pedidoDao->historicoUsuario($idUsuario);

        // Añadimos items a cada pedido para la vista
        foreach ($pedidos as &$p) {
            $idPedido = (int) ($p['id_pedido'] ?? 0);
            $p['items'] = $idPedido > 0 ? $this->pedidoDao->itemsDePedido($idPedido) : [];
        }
        unset($p);

        return $pedidos;
    }
}
