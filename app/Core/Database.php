<?php

namespace App\Core;

use PDO;
use PDOException;

/**
 * Clase Database (Patrón Singleton)
 * Maneja la conexión a la base de datos MySQL mediante PDO.
 */
class Database
{
    private static ?Database $instance = null;
    private ?PDO $connection = null;

    /**
     * Constructor privado para evitar instanciación directa.
     */
    private function __construct()
    {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // Importante para la seguridad (Previene inyecciones de segundo orden)
        ];

        try {
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // En producción, no mostrar el error detallado, solo registrarlo
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }

    /**
     * Prevenir clonación de la instancia.
     */
    private function __clone() {}

    /**
     * Prevenir unserialize de la instancia.
     */
    public function __wakeup()
    {
        throw new \Exception("Cannot unserialize singleton");
    }

    /**
     * Obtener la instancia única de la base de datos.
     * 
     * @return Database
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Obtener el objeto PDO de la conexión.
     * 
     * @return PDO
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
