<?php

namespace App\Modules\Dashboard;

use App\Core\Database;
use PDO;

class DashboardStats
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getMetrics(): array
    {
        // 1. Total Ventas (Ganadas)
        $stmtSales = $this->db->query("SELECT SUM(amount) as total FROM sales WHERE status = 'won'");
        $totalSales = $stmtSales->fetch()['total'] ?? 0;

        // 2. Total Clientes
        $stmtClients = $this->db->query("SELECT COUNT(id) as total FROM clients");
        $totalClients = $stmtClients->fetch()['total'] ?? 0;

        // 3. Pipeline Breakdown (Para el Gráfico)
        $stmtPipeline = $this->db->query("
            SELECT status, COUNT(id) as count, SUM(amount) as total_amount 
            FROM sales 
            GROUP BY status
        ");
        $pipeline = $stmtPipeline->fetchAll();

        // 4. Últimos Logs de IA
        $stmtLogs = $this->db->query("
            SELECT l.*, c.name as client_name 
            FROM ai_logs l 
            JOIN clients c ON l.client_id = c.id 
            ORDER BY l.created_at DESC LIMIT 5
        ");
        $recentLogs = $stmtLogs->fetchAll();

        // 5. Última Recomendación de Prospección
        $stmtProspect = $this->db->query("
            SELECT p.*, c.name as client_name, prod.name as product_name 
            FROM ai_prospects p
            JOIN clients c ON p.client_id = c.id
            JOIN products prod ON p.suggested_product_id = prod.id
            WHERE p.status = 'pending'
            ORDER BY p.probability_score DESC LIMIT 1
        ");
        $topProspect = $stmtProspect->fetch() ?: null;

        return [
            'total_sales' => $totalSales,
            'total_clients' => $totalClients,
            'pipeline' => $pipeline,
            'recent_logs' => $recentLogs,
            'top_prospect' => $topProspect
        ];
    }
}
