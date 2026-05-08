<?php
/**
 * Configuración Principal de OXCRM
 */

define('APP_NAME', 'OXCRM');
define('APP_URL', 'http://localhost/oxcrm'); // Ajustar según el entorno
define('BASE_PATH', '/oxcrm'); // Prefijo de la subcarpeta para el Router y Assets

// Configuración de la Base de Datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'oxcrm');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configuración de Seguridad
define('CSRF_TOKEN_SECRET', 'oxcrm_super_secret_token_change_in_production');

// Mostrar errores (Desactivar en producción)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
