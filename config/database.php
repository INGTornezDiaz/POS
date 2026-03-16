<?php
/**
 * Configuración de conexión a MySQL - Punto de Venta ATD
 */

return [
    'host'     => 'localhost',
    'database' => 'ventas',
    'username' => 'root',
    'password' => '',
    'charset'  => 'utf8mb4',
    'options'  => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ],
];
