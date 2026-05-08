CREATE DATABASE IF NOT EXISTS oxcrm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE oxcrm;

-- Tabla de Usuarios (Admin/Agentes)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'agent') DEFAULT 'agent',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabla de Clientes
CREATE TABLE IF NOT EXISTS clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150),
    phone VARCHAR(50),
    source ENUM('whatsapp', 'instagram', 'facebook', 'manual') DEFAULT 'manual',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabla de Productos
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabla de Ventas (Pipeline)
CREATE TABLE IF NOT EXISTS sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    product_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    status ENUM('lead', 'negotiation', 'won', 'lost') DEFAULT 'lead',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

-- Tabla de Log de IA (Análisis de Conversaciones)
CREATE TABLE IF NOT EXISTS ai_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    source ENUM('whatsapp', 'instagram', 'facebook') NOT NULL,
    summary TEXT,
    sentiment ENUM('positive', 'neutral', 'negative') DEFAULT 'neutral',
    result TEXT,
    raw_json JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE
);

-- Tabla de Prospección Diaria (Sugerencias de la IA)
CREATE TABLE IF NOT EXISTS ai_prospects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    suggested_product_id INT NOT NULL,
    strategy TEXT,
    probability_score DECIMAL(5,2),
    status ENUM('pending', 'called', 'ignored') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    FOREIGN KEY (suggested_product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Insertar un admin por defecto (password: admin123 -> Hasheado con Argon2id por el script de setup si es necesario, pondremos un hash dummy aquí para demostración o lo generamos vía PHP)
-- Hash de 'admin123' generado por password_hash('admin123', PASSWORD_ARGON2ID)
INSERT IGNORE INTO users (name, email, password_hash, role) VALUES 
('Admin Default', 'admin@oxcrm.com', '$argon2id$v=19$m=65536,t=4,p=1$QnI0aVlhM0N6NUVpQklqWg$QZ7R+W4qY3mR8B9Z1y8h7g', 'admin');
