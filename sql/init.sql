CREATE TABLE IF NOT EXISTS coches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marca VARCHAR(50) NOT NULL,
    modelo VARCHAR(50) NOT NULL,
    precio DECIMAL(10, 2) NOT NULL
);

INSERT INTO coches (marca, modelo, precio) VALUES
('Toyota', 'Corolla', 24500.00),
('Ford', 'Mustang', 55000.00),
('Tesla', 'Model 3', 49990.00),
('BMW', 'Serie 3', 45500.00),
('Seat', 'Ibiza', 18900.00);
