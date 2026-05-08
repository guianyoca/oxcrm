<?php

namespace App\Modules\Clients;

use App\Core\Database;
use PDO;

/**
 * Modelo de Cliente
 */
class Client
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtener todos los clientes
     */
    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM clients ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    /**
     * Obtener un cliente por ID
     */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM clients WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $client = $stmt->fetch();
        return $client ?: null;
    }

    /**
     * Crear un nuevo cliente
     */
    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO clients (name, email, phone, source) 
            VALUES (:name, :email, :phone, :source)
        ");
        $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'source' => $data['source'] ?? 'manual'
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Actualizar un cliente
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE clients 
            SET name = :name, email = :email, phone = :phone, source = :source
            WHERE id = :id
        ");
        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'source' => $data['source'] ?? 'manual'
        ]);
    }

    /**
     * Eliminar un cliente
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM clients WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
