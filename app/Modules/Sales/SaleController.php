<?php

namespace App\Modules\Sales;

use App\Core\View;

class SaleController
{
    private Sale $saleModel;

    public function __construct()
    {
        $this->saleModel = new Sale();
    }

    /**
     * Muestra la vista Kanban de Ventas
     */
    public function index(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_PATH . '/');
            exit;
        }
        View::render('sales/index');
    }

    /**
     * API: Listar ventas
     */
    public function apiIndex(): void
    {
        header('Content-Type: application/json');
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'No autorizado']);
            return;
        }

        $sales = $this->saleModel->getAll();
        echo json_encode(['status' => 'success', 'data' => $sales]);
    }

    /**
     * API: Crear venta
     */
    public function apiStore(): void
    {
        header('Content-Type: application/json');
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'No autorizado']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['client_id']) || empty($data['product_id']) || !isset($data['amount'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Cliente, producto y monto son obligatorios']);
            return;
        }

        try {
            $id = $this->saleModel->create($data);
            echo json_encode([
                'status' => 'success', 
                'message' => 'Oportunidad creada',
                'data' => ['id' => $id] + $data
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al crear venta: ' . $e->getMessage()]);
        }
    }

    /**
     * API: Actualizar estado de venta (Kanban)
     */
    public function apiUpdateStatus(string $id): void
    {
        header('Content-Type: application/json');
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'No autorizado']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['status'])) {
            http_response_code(400);
            echo json_encode(['error' => 'El estado es obligatorio']);
            return;
        }

        try {
            $this->saleModel->updateStatus((int) $id, $data['status']);
            echo json_encode(['status' => 'success', 'message' => 'Estado actualizado']);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al actualizar estado: ' . $e->getMessage()]);
        }
    }
}
