<?php
declare(strict_types=1);

final class PedidosController
{
    public function historico(): void
    {
        Auth::requireLogin();

        $pedidos = (new PedidoService())->historicoUsuario(Auth::id() ?? 0);
        require __DIR__ . '/../../public/views/historico.php';
    }
}
