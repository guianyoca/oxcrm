<?php

namespace App\Modules\Webhooks;

use App\Core\Database;
use PDO;

class MockController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Simula la respuesta de n8n con una sugerencia de prospección
     */
    public function simulateProspecting(): void
    {
        header('Content-Type: application/json');
        
        // Obtener un cliente y un producto aleatorio
        $clientStmt = $this->db->query("SELECT id FROM clients ORDER BY RAND() LIMIT 1");
        $client = $clientStmt->fetch();

        $productStmt = $this->db->query("SELECT id FROM products ORDER BY RAND() LIMIT 1");
        $product = $productStmt->fetch();

        if (!$client || !$product) {
            http_response_code(400);
            echo json_encode(['error' => 'Se requiere al menos 1 cliente y 1 producto para simular.']);
            return;
        }

        // Insertar recomendación mock
        $stmt = $this->db->prepare("
            INSERT INTO ai_prospects (client_id, suggested_product_id, strategy, probability_score)
            VALUES (:client_id, :product_id, :strategy, :score)
        ");

        $strategies = [
            "Ofrecer demo gratuita enfocada en automatización.",
            "Contactar por WhatsApp mencionando el descuento de temporada.",
            "Enviar caso de estudio de éxito similar a su rubro."
        ];

        $stmt->execute([
            'client_id' => $client['id'],
            'product_id' => $product['id'],
            'strategy' => $strategies[array_rand($strategies)],
            'score' => rand(75, 99) + (rand(0, 99) / 100)
        ]);

        echo json_encode(['status' => 'success', 'message' => 'Simulación de prospección inyectada.']);
    }
}
