-- Base de datos para el sistema de vinculación CBTIS 258
CREATE DATABASE IF NOT EXISTS vin_prot CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vin_prot;

-- Tabla de usuarios (jueces y administradores)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'juez') NOT NULL DEFAULT 'juez',
    especialidad VARCHAR(100),
    activo BOOLEAN DEFAULT TRUE,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de tipos de prototipos
CREATE TABLE IF NOT EXISTS tipos_prototipos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    color VARCHAR(7) DEFAULT '#3B82F6',
    activo BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de prototipos
CREATE TABLE IF NOT EXISTS prototipos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    tipo_id INT NOT NULL,
    objetivo TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('pendiente', 'en_evaluacion', 'evaluado', 'finalizado') DEFAULT 'pendiente',
    FOREIGN KEY (tipo_id) REFERENCES tipos_prototipos(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de integrantes
CREATE TABLE IF NOT EXISTS integrantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prototipo_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    rol VARCHAR(50),
    email VARCHAR(100),
    telefono VARCHAR(20),
    FOREIGN KEY (prototipo_id) REFERENCES prototipos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de asignación de jueces a prototipos
CREATE TABLE IF NOT EXISTS asignaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prototipo_id INT NOT NULL,
    juez_id INT NOT NULL,
    fecha_asignacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (prototipo_id) REFERENCES prototipos(id) ON DELETE CASCADE,
    FOREIGN KEY (juez_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    UNIQUE KEY unique_asignacion (prototipo_id, juez_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de evaluaciones (simplificada - un puntaje por juez)
CREATE TABLE IF NOT EXISTS evaluaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prototipo_id INT NOT NULL,
    juez_id INT NOT NULL,
    puntaje DECIMAL(5,2) NOT NULL,
    comentarios TEXT,
    fecha_evaluacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (prototipo_id) REFERENCES prototipos(id) ON DELETE CASCADE,
    FOREIGN KEY (juez_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    UNIQUE KEY unique_evaluacion (prototipo_id, juez_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar tipos de prototipos
INSERT INTO tipos_prototipos (nombre, descripcion, color) VALUES
('Prototipo tecnológico', 'Desarrollo de soluciones tecnológicas innovadoras', '#3B82F6'),
('Prototipo didáctico', 'Herramientas y materiales para la enseñanza', '#10B981'),
('Prototipo desarrollo de software', 'Aplicaciones y sistemas de software', '#8B5CF6'),
('Emprendedor verde', 'Proyectos sustentables y ecológicos', '#22C55E'),
('Emprendedor social', 'Iniciativas de impacto social', '#F59E0B'),
('Emprendedor en tecnologías', 'Startups y negocios tecnológicos', '#EF4444');

-- Insertar usuario administrador por defecto (password: admin123)
INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Administrador', 'admin@cbtis258.edu.mx', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
