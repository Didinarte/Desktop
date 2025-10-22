-- Script de inicialización para PostgreSQL
-- Base de datos: bodega_db
-- Crea la tabla de productos y agrega algunos registros de ejemplo

CREATE TABLE IF NOT EXISTS productos (
    id SERIAL PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    categoria VARCHAR(100),
    cantidad INT NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar datos de ejemplo
INSERT INTO productos (nombre, categoria, cantidad) VALUES
('Arroz', 'Granos Básicos', 50),
('Frijoles', 'Granos Básicos', 30),
('Aceite', 'Abarrotes', 20),
('Azúcar', 'Granos Básicos', 40),
('Café', 'Bebidas', 25);
INSERT INTO productos (nombre, categoria, cantidad) VALUES
('Leche', 'Lácteos', 15),
('Pan', 'Panadería', 60),
('Huevos', 'Lácteos', 100),
('Jabón', 'Aseo Personal', 80),
('Pasta', 'Granos Básicos', 45);