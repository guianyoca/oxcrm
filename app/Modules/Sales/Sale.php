<?php

namespace App\Modules\Sales;

use App\Core\Database;
use PDO;

/**
 * Modelo de Venta
 */
class Sale
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtener todas las ventas con JOIN a clientes y productos
     */
    public function getAll(): array
    {
        $sql = "
            SELECT s.*, c.name as client_name, p.name as product_name 
            FROM sales s
            JOIN clients c ON s.client_id = c.id
            JOIN products p ON s.product_id = p.id
            ORDER BY s.created_at DESC
        ";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Crear nueva venta
     */
    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO sales (client_id, product_id, amount, status) 
            VALUES (:client_id, :product_id, :amount, :status)
        ");
        $stmt->execute([
            'client_id' => $data['client_id'],
            'product_id' => $data['product_id'],
            'amount' => $data['amount'],
            'status' => $data['status'] ?? 'lead'
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Actualizar estado de la venta (Para el Kanban Drag & Drop)
     */
    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE sales SET status = :status WHERE id = :id");
        return $stmt->execute(['id' => $id, 'status' => $status]);
    }
}
