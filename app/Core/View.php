<?php

namespace App\Core;

/**
 * Clase View
 * Encargada de renderizar las vistas (HTML) y pasarles datos.
 */
class View
{
    /**
     * Renderiza una vista
     * 
     * @param string $viewPath Ruta de la vista (ej: 'auth/login')
     * @param array $data Datos a pasar a la vista
     */
    public static function render(string $viewPath, array $data = []): void
    {
        // Extraemos los datos para que sean variables en la vista
        extract($data);
        
        $file = __DIR__ . '/../../views/' . $viewPath . '.php';
        
        if (file_exists($file)) {
            // Iniciar buffer
            ob_start();
            require $file;
            $content = ob_get_clean();
            
            // Requerir layout principal
            require __DIR__ . '/../../views/layouts/main.php';
        } else {
            die("La vista '$viewPath' no existe.");
        }
    }
}
