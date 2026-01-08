<?php
declare(strict_types=1);

final class ProductosController
{
    public function catalogo(): void
    {
        $service = new ProductoService();
        $productos = $service->getCatalogo();

        require __DIR__ . '/../../public/views/catalogo.php';
    }
}
