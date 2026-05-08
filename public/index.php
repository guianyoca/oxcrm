<?php
/**
 * Front Controller
 * Punto de entrada único para la aplicación OXCRM
 */

session_start();

require_once __DIR__ . '/../config/config.php';

// Autocargador simple compatible con PSR-4
spl_autoload_register(function ($class) {
    // Prefix base para el namespace
    $prefix = 'App\\';
    // Directorio base para el namespace
    $base_dir = __DIR__ . '/../app/';

    // Verifica si la clase usa el prefijo
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    // Obtiene el nombre relativo de la clase
    $relative_class = substr($class, $len);

    // Reemplaza el separador de namespace con separador de directorios
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    // Si el archivo existe, lo requerimos
    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;

// Inicializar Enrutador
$router = new Router();

// ==========================================
// REGISTRO DE RUTAS
// ==========================================

// Rutas de Vistas (Frontend)
$router->get('/', [\App\Modules\Auth\AuthController::class, 'showLogin']);
$router->get('/dashboard', [\App\Modules\Dashboard\DashboardController::class, 'index']);
$router->get('/clients', [\App\Modules\Clients\ClientController::class, 'index']);
$router->get('/products', [\App\Modules\Products\ProductController::class, 'index']);
$router->get('/sales', [\App\Modules\Sales\SaleController::class, 'index']);
$router->get('/ai/prospects', [\App\Modules\AI\AIController::class, 'index']);
$router->get('/logout', [\App\Modules\Auth\AuthController::class, 'logout']);

// Rutas de API Interna
$router->post('/api/login', [\App\Modules\Auth\AuthController::class, 'login']);
$router->get('/api/dashboard/metrics', [\App\Modules\Dashboard\DashboardController::class, 'apiMetrics']);

// API Clientes
$router->get('/api/clients', [\App\Modules\Clients\ClientController::class, 'apiIndex']);
$router->post('/api/clients', [\App\Modules\Clients\ClientController::class, 'apiStore']);
$router->delete('/api/clients/{id}', [\App\Modules\Clients\ClientController::class, 'apiDelete']);

// API Productos
$router->get('/api/products', [\App\Modules\Products\ProductController::class, 'apiIndex']);
$router->post('/api/products', [\App\Modules\Products\ProductController::class, 'apiStore']);
$router->delete('/api/products/{id}', [\App\Modules\Products\ProductController::class, 'apiDelete']);

// API Ventas
$router->get('/api/sales', [\App\Modules\Sales\SaleController::class, 'apiIndex']);
$router->post('/api/sales', [\App\Modules\Sales\SaleController::class, 'apiStore']);
$router->post('/api/sales/{id}/status', [\App\Modules\Sales\SaleController::class, 'apiUpdateStatus']);

// API IA Prospección
$router->get('/api/ai/prospects', [\App\Modules\AI\AIController::class, 'apiIndex']);
$router->post('/api/ai/prospects/{id}/status', [\App\Modules\AI\AIController::class, 'apiUpdateStatus']);

// Rutas de Webhooks (n8n)
$router->post('/webhook/n8n/ai-log', [\App\Modules\Webhooks\WebhookController::class, 'receiveAILog']);
$router->post('/webhook/n8n/prospects', [\App\Modules\Webhooks\WebhookController::class, 'receiveProspecting']);

// Mock APIs (Solo para simular la IA sin n8n activo)
$router->post('/api/mock/prospecting', [\App\Modules\Webhooks\MockController::class, 'simulateProspecting']);

// Despachar la petición
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];
$router->dispatch($method, $uri);
