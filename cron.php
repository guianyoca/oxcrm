<?php
/**
 * Cron Job para OXCRM
 * Ejecutar diariamente: 0 8 * * * php /ruta/a/oxcrm/cron.php
 */

require_once __DIR__ . '/config/config.php';

// Autocargador simple (el mismo de index.php)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) require $file;
});

use App\Modules\AI\AIAgent;

echo "Iniciando Agente de Prospección Diaria...\n";
$agent = new AIAgent();
$agent->triggerDailyProspecting();
echo "Proceso finalizado.\n";
