<?php
declare(strict_types=1);

/*
 * Front Controller de la aplicación.
 * Todas las peticiones pasan por aquí y se redirigen según la ruta.
 */

require_once __DIR__ . '/../app/bootstrap.php';

/* Controladores */
require_once __DIR__ . '/../app/controllers/productos_controller.php';
require_once __DIR__ . '/../app/controllers/auth_controller.php';
require_once __DIR__ . '/../app/controllers/carrito_controller.php';
require_once __DIR__ . '/../app/controllers/pedidos_controller.php';
require_once __DIR__ . '/../app/controllers/usuarios_controller.php';
require_once __DIR__ . '/../app/controllers/admin_productos_controller.php';
require_once __DIR__ . '/../app/controllers/usuarios_controller.php';


/* Iniciar sesión */
Auth::start();

/* Ruta solicitada */
$route = $_GET['route'] ?? 'home';

/* Autenticación */

if ($route === 'login') {
    (new AuthController())->loginForm();
    exit;
}

if ($route === 'registro') {
    (new AuthController())->registroForm();
    exit;
}

if ($route === 'login_submit' && Helpers::isPost()) {
    (new AuthController())->loginSubmit();
    exit;
}

if ($route === 'registro_submit' && Helpers::isPost()) {
    (new AuthController())->registroSubmit();
    exit;
}

if ($route === 'logout') {
    (new AuthController())->logout();
    exit;
}

/* Productos/Catálogo */

if ($route === 'catalogo') {
    (new ProductosController())->catalogo();
    exit;
}

/* Carrito */

if ($route === 'carrito') {
    (new CarritoController())->ver();
    exit;
}

if ($route === 'carrito_add' && Helpers::isPost()) {
    (new CarritoController())->anadir();
    exit;
}

if ($route === 'carrito_update' && Helpers::isPost()) {
    (new CarritoController())->actualizar();
    exit;
}

if ($route === 'carrito_remove' && Helpers::isPost()) {
    (new CarritoController())->eliminar();
    exit;
}

/* Pedidos */

if ($route === 'confirmar_compra') {
    (new CarritoController())->confirmarCompra();
    exit;
}

if ($route === 'historico') {
    (new PedidosController())->historico();
    exit;
}

/* Administración de usuarios */

if ($route === 'admin_usuarios') {
    (new UsuariosController())->index();
    exit;
}

if ($route === 'admin_usuario_toggle' && Helpers::isPost()) {
    (new UsuariosController())->toggleActivo();
    exit;
}

if ($route === 'admin_usuario_tipo' && Helpers::isPost()) {
    (new UsuariosController())->cambiarTipo();
    exit;
}

if ($route === 'admin_usuario_delete' && Helpers::isPost()) {
    (new UsuariosController())->eliminar();
    exit;
}
/*ADMIN PRODUCTOS */
/* ADMIN PRODUCTOS */
if ($route === 'admin_productos') {
    (new AdminProductosController())->index();
    exit;
}
if ($route === 'admin_producto_crear' && Helpers::isPost()) {
    (new AdminProductosController())->crear();
    exit;
}
if ($route === 'admin_producto_actualizar' && Helpers::isPost()) {
    (new AdminProductosController())->actualizar();
    exit;
}
if ($route === 'admin_producto_eliminar' && Helpers::isPost()) {
    (new AdminProductosController())->eliminar();
    exit;
}

/* ADMIN PRODUCTOS */
if ($route === 'admin_productos') {
    (new AdminProductosController())->index();
    exit;
}

if ($route === 'admin_productos_crear' && Helpers::isPost()) {
    (new AdminProductosController())->crear();
    exit;
}

if ($route === 'admin_productos_editar') {
    (new AdminProductosController())->editar();
    exit;
}

if ($route === 'admin_productos_actualizar' && Helpers::isPost()) {
    (new AdminProductosController())->actualizar();
    exit;
}

if ($route === 'admin_productos_eliminar' && Helpers::isPost()) {
    (new AdminProductosController())->eliminar();
    exit;
}



/* Inicio */

require __DIR__ . '/views/home.php';
