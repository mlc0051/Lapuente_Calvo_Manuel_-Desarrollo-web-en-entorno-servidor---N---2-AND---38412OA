<?php
declare(strict_types=1);

final class CarritoService
{
    private CarritoDAO $dao;

    public function __construct()
    {
        $this->dao = new CarritoDAO();
    }

    public function verCarrito(int $idUsuario): array
    {
        return $this->dao->obtenerCarrito($idUsuario);
    }

    public function anadir(int $idUsuario, int $idProducto, int $cantidad): void
    {
        if ($idUsuario <= 0 || $idProducto <= 0) {
            throw new RuntimeException('Datos inválidos para añadir al carrito.');
        }

        $cantidad = max(1, $cantidad);
        $this->dao->anadir($idUsuario, $idProducto, $cantidad);
    }


    public function actualizarCantidades(int $idUsuario, array $cantidades): void
    {
        foreach ($cantidades as $idProducto => $cantidad) {
            $idProducto = (int) $idProducto;
            $cantidad = (int) $cantidad;

            if ($idProducto <= 0)
                continue;

            if ($cantidad <= 0) {
                $this->dao->eliminar($idUsuario, $idProducto);
            } else {
                $this->dao->setCantidad($idUsuario, $idProducto, $cantidad);
            }
        }
    }

    public function eliminar(int $idUsuario, int $idProducto): void
    {
        $this->dao->eliminar($idUsuario, $idProducto);
    }
}
