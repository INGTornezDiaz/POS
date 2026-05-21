<?php
/**
 * Configuración general de la aplicación - Punto de Venta ATD
 */

return [
    'name'      => 'Punto de Venta',
    'base_url'  => '/POS',  // Ruta base del proyecto
    'timezone'  => 'America/Mexico_City',
    'session'   => [
        'name'   => 'ATD_SESSION',
        'lifetime' => 7200, // 2 horas
    ],
    /**
     * Reglas simples para clasificar automáticamente por nombre de producto.
     * Orden importa: la primera coincidencia gana.
     */
    'categoria_auto_reglas' => [
        'Bebidas' => ['café', 'cafe', 'refresco', 'soda', 'agua', 'jug', 'jugo', 'leche', 'cerveza', 'vino', 'té', 'te'],
        'Despensa' => ['sopa', 'pasta', 'arroz', 'frijol', 'lenteja', 'harina', 'azúcar', 'azucar', 'sal', 'aceite', 'atún', 'atun', 'mayonesa', 'catsup', 'ketchup'],
        'Panadería' => ['pan', 'bolillo', 'tortilla', 'galleta', 'pastel'],
        'Lácteos' => ['yogur', 'yogurt', 'queso', 'crema', 'mantequilla'],
        'Botanas' => ['papas', 'fritura', 'cacahuate', 'chocolate', 'dulce', 'gomita', 'paleta'],
        'Limpieza' => ['cloro', 'detergente', 'jabón', 'jabon', 'suavizante', 'desinfectante', 'shampoo', 'pasta dental'],
        'Higiene' => ['pañal', 'panal', 'toalla sanitaria', 'papel higiénico', 'papel higienico', 'desodorante'],
    ],
];
