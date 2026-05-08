<?php

namespace App\Modules\Webhooks;

use App\Core\Database;
use App\Modules\Clients\Client;
use PDO;

class WebhookController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Recibe la prospección generada por la IA desde n8n
     */
    public function receiveProspecting(): void
    {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method Not Allowed']);
            return;
        }

        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if (!$data || !isset($data['prospects']) || !is_array($data['prospects'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Bad Request: Missing prospects array']);
            return;
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO ai_prospects (client_id, suggested_product_id, strategy, probability_score)
                VALUES (:client_id, :product_id, :strategy, :score)
            ");

            foreach ($data['prospects'] as $p) {
                if (isset($p['client_id'], $p['product_id'], $p['strategy'], $p['score'])) {
                    $stmt->execute([
                        'client_id' => $p['client_id'],
                        'product_id' => $p['product_id'],
                        'strategy' => $p['strategy'],
                        'score' => $p['score']
                    ]);
                }
            }

            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'AI Prospects saved successfully']);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Internal Server Error', 'details' => $e->getMessage()]);
        }
    }

    /**
     * Recibe el Webhook desde n8n con el análisis de la IA
     */
    public function receiveAILog(): void
    {
        header('Content-Type: application/json');
        
        // Solo aceptar POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method Not Allowed']);
            return;
        }

        // Leer payload JSON
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if (!$data || !isset($data['client_id'], $data['source'], $data['summary'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Bad Request: Missing required fields']);
            return;
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO ai_logs (client_id, source, summary, sentiment, result, raw_json)
                VALUES (:client_id, :source, :summary, :sentiment, :result, :raw_json)
            ");

            $stmt->execute([
                'client_id' => $data['client_id'],
                'source' => $data['source'],
                'summary' => $data['summary'],
                'sentiment' => $data['sentiment'] ?? 'neutral',
                'result' => $data['result'] ?? '',
                'raw_json' => $input
            ]);

            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'AI Log saved successfully']);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Internal Server Error', 'details' => $e->getMessage()]);
        }
    }
}
