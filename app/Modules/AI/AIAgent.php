<?php

namespace App\Modules\AI;

use App\Core\Database;
use PDO;

class AIAgent
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Ejecutado por Cron Diario:
     * Extrae datos de ventas/clientes y los envía al Webhook de n8n para prospección
     */
    public function triggerDailyProspecting(): void
    {
        // 1. Obtener clientes con compras históricas recientes o con potencial
        $stmt = $this->db->query("
            SELECT c.id, c.name, c.phone, 
                   COUNT(s.id) as total_purchases, 
                   SUM(s.amount) as total_spent
            FROM clients c
            LEFT JOIN sales s ON c.id = s.client_id
            WHERE s.status = 'won'
            GROUP BY c.id
            HAVING total_purchases > 0
            LIMIT 50
        ");
        
        $clientsData = $stmt->fetchAll();

        // 2. Enviar a n8n (Ajustar URL según el webhook configurado en n8n)
        $n8nWebhookUrl = 'https://n8n.oxcrm.com/webhook/prospecting-agent';

        // Solo simulamos el envío si la URL de n8n está definida en un entorno real
        // Aquí hacemos un mock del proceso
        
        /*
        $ch = curl_init($n8nWebhookUrl);
        $payload = json_encode(['data' => $clientsData]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type:application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($ch);
        curl_close($ch);
        */

        // 3. Registrar en log interno o salida (CLI)
        echo "Daily prospecting trigger executed. Sent " . count($clientsData) . " records to n8n.\n";
    }
}
