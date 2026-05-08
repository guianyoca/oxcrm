<?php

namespace App\Modules\Clients;

use App\Core\View;

class ClientController
{
    private Client $clientModel;

    public function __construct()
    {
        $this->clientModel = new Client();
    }

    /**
     * Muestra la vista de clientes
     */
    public function index(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_PATH . '/');
            exit;
        }
        View::render('clients/index');
    }

    /**
     * API: Listar clientes (JSON)
     */
    public function apiIndex(): void
    {
        header('Content-Type: application/json');
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'No autorizado']);
            return;
        }

        $clients = $this->clientModel->getAll();
        echo json_encode(['status' => 'success', 'data' => $clients]);
    }

    /**
     * API: Crear cliente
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

        if (empty($data['name'])) {
            http_response_code(400);
            echo json_encode(['error' => 'El nombre es obligatorio']);
            return;
        }

        try {
            $id = $this->clientModel->create($data);
            echo json_encode([
                'status' => 'success', 
                'message' => 'Cliente creado correctamente',
                'data' => ['id' => $id] + $data
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al crear cliente: ' . $e->getMessage()]);
        }
    }

    /**
     * API: Eliminar cliente
     */
    public function apiDelete(string $id): void
    {
        header('Content-Type: application/json');
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'No autorizado']);
            return;
        }

        try {
            $this->clientModel->delete((int) $id);
            echo json_encode(['status' => 'success', 'message' => 'Cliente eliminado']);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al eliminar cliente: ' . $e->getMessage()]);
        }
    }
}
