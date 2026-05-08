<?php

namespace App\Core;

/**
 * Clase Router
 * Maneja las rutas y despacha las peticiones al controlador correspondiente.
 */
class Router
{
    private array $routes = [];

    /**
     * Registrar una ruta GET
     */
    public function get(string $path, array $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    /**
     * Registrar una ruta POST
     */
    public function post(string $path, array $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    /**
     * Registrar una ruta DELETE
     */
    public function delete(string $path, array $handler): void
    {
        $this->addRoute('DELETE', $path, $handler);
    }

    /**
     * Añadir la ruta a la tabla de enrutamiento
     */
    private function addRoute(string $method, string $path, array $handler): void
    {
        // Convertimos parámetros tipo {id} a regex
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[a-zA-Z0-9_-]+)', $path);
        $pattern = '#^' . $pattern . '$#';
        
        $this->routes[] = [
            'method'  => $method,
            'pattern' => $pattern,
            'handler' => $handler
        ];
    }

    /**
     * Despachar la petición actual
     */
    public function dispatch(string $method, string $uri): void
    {
        // Limpiar la URI (quitar query string)
        $uri = parse_url($uri, PHP_URL_PATH);
        
        // Ajustar para cuando el sistema corre en subcarpetas
        if (defined('BASE_PATH') && BASE_PATH !== '') {
            if (strpos($uri, BASE_PATH) === 0) {
                $uri = substr($uri, strlen(BASE_PATH));
            }
        }
        
        // Si la uri está vacía, es la raíz
        if (empty($uri) || $uri === '/') {
            $uri = '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($route['pattern'], $uri, $matches)) {
                
                // Extraer parámetros con nombre
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                
                [$class, $function] = $route['handler'];
                
                if (class_exists($class)) {
                    $controller = new $class();
                    if (method_exists($controller, $function)) {
                        call_user_func_array([$controller, $function], $params);
                        return;
                    }
                }
            }
        }

        // Si no se encuentra la ruta
        http_response_code(404);
        echo json_encode(['error' => 'Endpoint no encontrado (404)']);
    }
}
