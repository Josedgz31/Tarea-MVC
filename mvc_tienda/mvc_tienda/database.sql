CREATE DATABASE IF NOT EXISTS tienda;
USE tienda;

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO productos (nombre, descripcion, precio, stock) VALUES
('Laptop', 'Laptop básica', 500.00, 10),
('Mouse', 'Mouse inalámbrico', 15.50, 50),
('Teclado', 'Teclado mecánico', 45.00, 20),
('Monitor', 'Monitor 24 pulgadas', 150.00, 5),
('Audífonos', 'Audífonos con micrófono', 25.00, 30);
