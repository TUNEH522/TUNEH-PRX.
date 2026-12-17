CREATE DATABASE IF NOT EXISTS tuneh_prx_db
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE tuneh_prx_db;

CREATE TABLE IF NOT EXISTS proxy_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL,
    proxy_type ENUM('Residential', 'Datacenter', 'Mobile') NOT NULL,
    location VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    duration INT NOT NULL,
    purpose TEXT NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
