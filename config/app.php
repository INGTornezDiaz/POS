<?php
/**
 * Configuración general de la aplicación - Punto de Venta ATD
 */

return [
    'name'      => 'Punto de Venta',
    'base_url'  => '/atd',  // Ruta base del proyecto 
    'timezone'  => 'America/Mexico_City',
    'session'   => [
        'name'   => 'ATD_SESSION',
        'lifetime' => 7200, // 2 horas
    ],
];
