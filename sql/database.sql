-- ============================================================
--  BusTrails Centroamérica - Script de Base de Datos
-- ============================================================

CREATE DATABASE IF NOT EXISTS bustrails CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bustrails;

-- ------------------------------------------------------------
-- Tabla: usuarios
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(150) NOT NULL,
    pasaporte VARCHAR(50) NOT NULL UNIQUE,
    nacionalidad VARCHAR(80) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    telefono VARCHAR(30) NOT NULL,
    tarjeta VARCHAR(20) NOT NULL,
    ccv VARCHAR(4) NOT NULL,
    fecha_vencimiento DATE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabla: rutas
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS rutas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    origen VARCHAR(100) NOT NULL,
    destino VARCHAR(100) NOT NULL,
    codigo VARCHAR(20) NOT NULL,
    horario TIME NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    activo TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabla: tiquetes
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS tiquetes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    ruta_id INT NOT NULL,
    fecha_viaje DATE NOT NULL,
    codigo_tiquete VARCHAR(20) NOT NULL UNIQUE,
    monto DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (ruta_id) REFERENCES rutas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Datos precargados: rutas (según el examen)
-- ------------------------------------------------------------
INSERT INTO rutas (origen, destino, codigo, horario, precio) VALUES
('Costa Rica', 'Nicaragua',   'CR-NI',  '03:00:00',  80.00),
('Costa Rica', 'El Salvador', 'CR-ES',  '06:00:00', 120.00),
('Costa Rica', 'Guatemala',   'CR-GUA', '06:00:00', 140.00),
('Costa Rica', 'Nicaragua',   'CR-NI',  '06:00:00',  80.00),
('Costa Rica', 'Honduras',    'CR-HN',  '06:00:00', 110.00),
('Costa Rica', 'Panamá',      'CR-PN',  '05:00:00',  80.00),
('Panamá',     'Costa Rica',  'PN-CR',  '08:00:00',  80.00),
('Guatemala',  'Costa Rica',  'GUA-CR', '05:00:00', 140.00),
('Guatemala',  'El Salvador', 'GUA-ES', '05:00:00',  80.00),
('Guatemala',  'Honduras',    'GUA-HN', '05:00:00', 110.00),
('Guatemala',  'Nicaragua',   'GUA-NI', '05:00:00', 120.00),
('Nicaragua',  'Costa Rica',  'NI-CR',  '03:00:00',  80.00),
('Nicaragua',  'Costa Rica',  'NI-CR',  '06:00:00',  80.00);

-- ------------------------------------------------------------
-- Datos precargados: usuarios de prueba
-- password: Test1234! (hash bcrypt)
-- ------------------------------------------------------------
INSERT INTO usuarios (nombre, apellidos, pasaporte, nacionalidad, correo, telefono, tarjeta, ccv, fecha_vencimiento, password) VALUES
('Carlos',  'Rodríguez Mora',   'CR123456', 'Costarricense', 'carlos@mail.com',  '88001234', '4111111111111111', '123', '2028-06-30', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Sofía',   'González Pérez',   'GT987654', 'Guatemalteca',  'sofia@mail.com',   '77889900', '4222222222222222', '456', '2027-12-31', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Miguel',  'López Hernández',  'NI456789', 'Nicaragüense',  'miguel@mail.com',  '55667788', '4333333333333333', '789', '2029-03-31', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
-- Contraseña de prueba para todos: password
