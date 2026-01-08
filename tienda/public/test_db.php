<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/config/env.php';

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $stmt = $pdo->query("SELECT COUNT(*) AS total FROM productos");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "CONEXIÓN OK. Productos en la base de datos: " . $row['total'];
} catch (Throwable $e) {
    echo "ERROR DE CONEXIÓN: " . $e->getMessage();
}
