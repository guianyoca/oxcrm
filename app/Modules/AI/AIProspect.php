<?php

namespace App\Modules\AI;

use App\Core\Database;
use PDO;

class AIProspect
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(): array
    {
        $sql = "
            SELECT p.*, c.name as client_name, c.phone as client_phone, prod.name as product_name, prod.price as product_price
            FROM ai_prospects p
            JOIN clients c ON p.client_id = c.id
            JOIN products prod ON p.suggested_product_id = prod.id
            ORDER BY p.status ASC, p.probability_score DESC, p.created_at DESC
        ";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE ai_prospects SET status = :status WHERE id = :id");
        return $stmt->execute(['id' => $id, 'status' => $status]);
    }
}
