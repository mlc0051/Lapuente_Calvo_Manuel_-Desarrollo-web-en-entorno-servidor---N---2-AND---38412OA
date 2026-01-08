<?php
declare(strict_types=1);

require_once __DIR__ . '/config/env.php';

require_once __DIR__ . '/core/Helpers.php';
require_once __DIR__ . '/core/Auth.php';

require_once __DIR__ . '/data/Database.php';

require_once __DIR__ . '/data/ProductoDAO.php';
require_once __DIR__ . '/data/UsuarioDAO.php';
require_once __DIR__ . '/data/CarritoDAO.php';
require_once __DIR__ . '/data/PedidoDAO.php';

require_once __DIR__ . '/business/ProductoService.php';
require_once __DIR__ . '/business/UsuarioService.php';
require_once __DIR__ . '/business/CarritoService.php';
require_once __DIR__ . '/business/PedidoService.php';
