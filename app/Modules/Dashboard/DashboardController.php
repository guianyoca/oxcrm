<?php

namespace App\Modules\Dashboard;

use App\Core\View;

/**
 * Controlador del Dashboard
 */
class DashboardController
{
    /**
     * Muestra la pantalla principal del Dashboard
     */
    public function index(): void
    {
        // Proteger ruta
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_PATH . '/');
            exit;
        }

        View::render('dashboard/index');
    }

    /**
     * API: Obtener Métricas del Dashboard
     */
    public function apiMetrics(): void
    {
        header('Content-Type: application/json');
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'No autorizado']);
            return;
        }

        try {
            $statsModel = new DashboardStats();
            $metrics = $statsModel->getMetrics();
            
            echo json_encode(['status' => 'success', 'data' => $metrics]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al obtener métricas: ' . $e->getMessage()]);
        }
    }
}
