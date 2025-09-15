-- Esquema base para sistema de aerolínea simple
CREATE DATABASE IF NOT EXISTS backend_mvc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE backend_mvc;

-- Desactivar llaves foráneas para permitir DROP en orden seguro
SET FOREIGN_KEY_CHECKS=0;

-- Eliminar tablas en orden: hijos -> padres
DROP TABLE IF EXISTS reserva_pasajeros;
DROP TABLE IF EXISTS reservas;
DROP TABLE IF EXISTS vuelos;
DROP TABLE IF EXISTS aviones;
DROP TABLE IF EXISTS aeropuertos;
DROP TABLE IF EXISTS usuarios;

-- Usuarios (admin/cliente)
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  rol ENUM('admin','cliente') NOT NULL DEFAULT 'cliente',
  estado TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Aeropuertos
DROP TABLE IF EXISTS aeropuertos;
CREATE TABLE aeropuertos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  codigo_iata CHAR(3) NOT NULL UNIQUE,
  nombre VARCHAR(120) NOT NULL,
  ciudad VARCHAR(120) NOT NULL,
  pais VARCHAR(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Reactivar llaves foráneas tras crear el esquema
SET FOREIGN_KEY_CHECKS=1;

-- Aviones
DROP TABLE IF EXISTS aviones;
CREATE TABLE aviones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  matricula VARCHAR(20) NOT NULL UNIQUE,
  modelo VARCHAR(80) NOT NULL,
  asientos INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Vuelos
DROP TABLE IF EXISTS vuelos;
CREATE TABLE vuelos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  codigo VARCHAR(10) NOT NULL UNIQUE,
  origen_id INT NOT NULL,
  destino_id INT NOT NULL,
  avion_id INT NOT NULL,
  salida DATETIME NOT NULL,
  llegada DATETIME NOT NULL,
  precio DECIMAL(12,2) NOT NULL,
  cupo_total INT NOT NULL,
  cupo_disponible INT NOT NULL,
  estado ENUM('programado','cancelado') NOT NULL DEFAULT 'programado',
  FOREIGN KEY (origen_id) REFERENCES aeropuertos(id) ON DELETE RESTRICT,
  FOREIGN KEY (destino_id) REFERENCES aeropuertos(id) ON DELETE RESTRICT,
  FOREIGN KEY (avion_id) REFERENCES aviones(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Reservas
DROP TABLE IF EXISTS reservas;
CREATE TABLE reservas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  localizador CHAR(6) NOT NULL UNIQUE,
  usuario_id INT NOT NULL,
  vuelo_id INT NOT NULL,
  pasajeros INT NOT NULL,
  total DECIMAL(12,2) NOT NULL,
  estado ENUM('confirmada','cancelada') NOT NULL DEFAULT 'confirmada',
  creada_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (vuelo_id) REFERENCES vuelos(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Pasajeros por reserva (opcional, por pasajero)
DROP TABLE IF EXISTS reserva_pasajeros;
CREATE TABLE reserva_pasajeros (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reserva_id INT NOT NULL,
  nombre VARCHAR(120) NOT NULL,
  documento VARCHAR(50) NOT NULL,
  contacto VARCHAR(120) NOT NULL,
  FOREIGN KEY (reserva_id) REFERENCES reservas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seeds: usuarios
INSERT INTO usuarios (nombre,email,password,rol,estado) VALUES
('Admin','admin@example.com', '$2y$10$examplehashreemplazar', 'admin', 1);

-- Seeds: aeropuertos
INSERT INTO aeropuertos (codigo_iata,nombre,ciudad,pais) VALUES
('BOG','El Dorado','Bogotá','Colombia'),
('MDE','José María Córdova','Medellín','Colombia'),
('CTG','Rafael Núñez','Cartagena','Colombia');

-- Seeds: aviones
INSERT INTO aviones (matricula,modelo,asientos) VALUES
('HK-101','Airbus A320',180),
('HK-202','Boeing 737-800',189);

-- Seeds: vuelos (precios y cupos inventados)
INSERT INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
VALUES
('AV1001', 1, 2, 1, '2025-10-01 08:00:00','2025-10-01 09:10:00', 250000.00, 180, 180, 'programado'),
('AV1002', 2, 1, 2, '2025-10-01 18:00:00','2025-10-01 19:10:00', 240000.00, 189, 189, 'programado'),
('AV2001', 1, 3, 1, '2025-10-02 07:00:00','2025-10-02 08:30:00', 280000.00, 180, 180, 'programado');

-- Nota: Reemplazar la contraseña seed del admin por un hash real de password_hash()
