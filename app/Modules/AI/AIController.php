<?php

namespace App\Modules\AI;

use App\Core\View;
use App\Modules\Sales\Sale; // Para crear la venta automáticamente si aceptan

class AIController
{
    private AIProspect $prospectModel;

    public function __construct()
    {
        $this->prospectModel = new AIProspect();
    }

    public function index(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_PATH . '/');
            exit;
        }
        View::render('ai/prospects');
    }

    public function apiIndex(): void
    {
        header('Content-Type: application/json');
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'No autorizado']);
            return;
        }

        $prospects = $this->prospectModel->getAll();
        echo json_encode(['status' => 'success', 'data' => $prospects]);
    }

    public function apiUpdateStatus(string $id): void
    {
        header('Content-Type: application/json');
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'No autorizado']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $status = $data['status'] ?? '';

        if (!in_array($status, ['called', 'ignored'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Estado inválido']);
            return;
        }

        try {
            $this->prospectModel->updateStatus((int) $id, $status);
            
            // Si el estado es 'called' (Aceptado), podríamos opcionalmente crear un lead en Sales
            if ($status === 'called' && !empty($data['create_lead'])) {
                $saleModel = new Sale();
                $saleModel->create([
                    'client_id' => $data['client_id'],
                    'product_id' => $data['product_id'],
                    'amount' => $data['product_price'],
                    'status' => 'lead'
                ]);
            }

            echo json_encode(['status' => 'success', 'message' => 'Prospecto actualizado']);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error: ' . $e->getMessage()]);
        }
    }
}
