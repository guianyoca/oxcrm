<?php

namespace App\Modules\Products;

use App\Core\View;

class ProductController
{
    private Product $productModel;

    public function __construct()
    {
        $this->productModel = new Product();
    }

    /**
     * Muestra la vista de productos
     */
    public function index(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_PATH . '/');
            exit;
        }
        View::render('products/index');
    }

    /**
     * API: Listar productos
     */
    public function apiIndex(): void
    {
        header('Content-Type: application/json');
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'No autorizado']);
            return;
        }

        $products = $this->productModel->getAll();
        echo json_encode(['status' => 'success', 'data' => $products]);
    }

    /**
     * API: Crear producto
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

        if (empty($data['name']) || !isset($data['price'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Nombre y precio son obligatorios']);
            return;
        }

        try {
            $id = $this->productModel->create($data);
            echo json_encode([
                'status' => 'success', 
                'message' => 'Producto creado correctamente',
                'data' => ['id' => $id] + $data
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error al crear producto: ' . $e->getMessage()]);
        }
    }

    /**
     * API: Eliminar producto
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
            $this->productModel->delete((int) $id);
            echo json_encode(['status' => 'success', 'message' => 'Producto eliminado']);
        } catch (\Exception $e) {
            // Error 1451 o 1452 suele ser restricción de llave foránea
            if (strpos($e->getMessage(), '1451') !== false) {
                http_response_code(409);
                echo json_encode(['error' => 'No se puede eliminar el producto porque tiene ventas asociadas.']);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Error al eliminar producto: ' . $e->getMessage()]);
            }
        }
    }
}
