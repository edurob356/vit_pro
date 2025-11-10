-- Datos de ejemplo para pruebas del sistema
-- Ejecutar DESPUÉS de schema.sql

USE vin_prot;

-- Insertar jueces de ejemplo
INSERT INTO usuarios (nombre, email, password, rol, especialidad) VALUES
('Dr. Juan Pérez García', 'juan.perez@cbtis258.edu.mx', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'juez', 'Tecnología e Innovación'),
('Ing. María López Hernández', 'maria.lopez@cbtis258.edu.mx', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'juez', 'Desarrollo de Software'),
('Mtro. Carlos Ramírez Torres', 'carlos.ramirez@cbtis258.edu.mx', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'juez', 'Educación y Didáctica'),
('Dra. Ana Martínez Silva', 'ana.martinez@cbtis258.edu.mx', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'juez', 'Sustentabilidad'),
('Ing. Roberto González Díaz', 'roberto.gonzalez@cbtis258.edu.mx', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'juez', 'Emprendimiento'),
('Lic. Laura Sánchez Ruiz', 'laura.sanchez@cbtis258.edu.mx', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'juez', 'Impacto Social');

-- Insertar prototipos de ejemplo

-- Prototipos Tecnológicos
INSERT INTO prototipos (nombre, descripcion, tipo_id, objetivo) VALUES
('Sistema de Riego Inteligente', 'Sistema automatizado de riego con sensores de humedad y control por IoT', 1, 'Optimizar el uso de agua en cultivos mediante tecnología IoT'),
('Robot Clasificador de Residuos', 'Robot autónomo capaz de clasificar residuos reciclables usando visión artificial', 1, 'Automatizar la clasificación de residuos para mejorar el reciclaje');

-- Prototipos Didácticos
INSERT INTO prototipos (nombre, descripcion, tipo_id, objetivo) VALUES
('Kit de Experimentos Químicos', 'Conjunto de materiales didácticos para enseñanza de química básica', 2, 'Facilitar el aprendizaje práctico de química en nivel medio superior'),
('Maqueta Interactiva del Sistema Solar', 'Modelo a escala con iluminación LED y movimiento automatizado', 2, 'Enseñar astronomía de forma visual e interactiva');

-- Desarrollo de Software
INSERT INTO prototipos (nombre, descripcion, tipo_id, objetivo) VALUES
('App de Control Escolar', 'Aplicación móvil para gestión de calificaciones y asistencias', 3, 'Digitalizar el control escolar y mejorar comunicación con padres'),
('Plataforma de Aprendizaje Virtual', 'Sistema LMS con gamificación para educación en línea', 3, 'Crear ambiente de aprendizaje virtual motivador y efectivo');

-- Emprendedor Verde
INSERT INTO prototipos (nombre, descripcion, tipo_id, objetivo) VALUES
('Composta Urbana Compacta', 'Sistema de compostaje para espacios reducidos en zonas urbanas', 4, 'Reducir residuos orgánicos y producir abono natural en casa'),
('Purificador de Agua Solar', 'Dispositivo de purificación de agua usando energía solar', 4, 'Proporcionar agua potable de forma sustentable');

-- Emprendedor Social
INSERT INTO prototipos (nombre, descripcion, tipo_id, objetivo) VALUES
('Red de Apoyo Comunitario', 'Plataforma web para conectar voluntarios con necesidades comunitarias', 5, 'Fortalecer lazos comunitarios y facilitar ayuda mutua'),
('Banco de Alimentos Digital', 'Sistema para gestionar donaciones y distribución de alimentos', 5, 'Reducir desperdicio de alimentos y combatir el hambre');

-- Emprendedor en Tecnologías
INSERT INTO prototipos (nombre, descripcion, tipo_id, objetivo) VALUES
('Startup de Impresión 3D', 'Servicio de impresión 3D personalizada para pequeñas empresas', 6, 'Democratizar acceso a manufactura aditiva'),
('Plataforma de Freelancers Local', 'Marketplace para conectar profesionales locales con proyectos', 6, 'Generar oportunidades de trabajo independiente en la región');

-- Insertar integrantes para los prototipos
INSERT INTO integrantes (prototipo_id, nombre, rol, email, telefono) VALUES
-- Sistema de Riego Inteligente
(1, 'Pedro Martínez López', 'Líder de Proyecto', 'pedro.martinez@estudiante.mx', '4491234567'),
(1, 'Sofia García Ruiz', 'Programadora', 'sofia.garcia@estudiante.mx', '4491234568'),
(1, 'Miguel Hernández Cruz', 'Diseñador Electrónico', 'miguel.hernandez@estudiante.mx', '4491234569'),

-- Robot Clasificador
(2, 'Andrea Torres Vega', 'Líder de Proyecto', 'andrea.torres@estudiante.mx', '4491234570'),
(2, 'Luis Ramírez Flores', 'Ingeniero Mecánico', 'luis.ramirez@estudiante.mx', '4491234571'),
(2, 'Carmen Díaz Morales', 'Programadora IA', 'carmen.diaz@estudiante.mx', '4491234572'),

-- Kit de Experimentos
(3, 'Roberto Sánchez Luna', 'Líder de Proyecto', 'roberto.sanchez@estudiante.mx', '4491234573'),
(3, 'Elena Morales Castro', 'Diseñadora Didáctica', 'elena.morales@estudiante.mx', '4491234574'),

-- Maqueta Sistema Solar
(4, 'Diego Fernández Ortiz', 'Líder de Proyecto', 'diego.fernandez@estudiante.mx', '4491234575'),
(4, 'Valeria Gómez Reyes', 'Diseñadora 3D', 'valeria.gomez@estudiante.mx', '4491234576'),
(4, 'Javier Castro Mendoza', 'Ingeniero Electrónico', 'javier.castro@estudiante.mx', '4491234577'),

-- App Control Escolar
(5, 'Daniela Rojas Vargas', 'Líder de Proyecto', 'daniela.rojas@estudiante.mx', '4491234578'),
(5, 'Fernando López Guzmán', 'Desarrollador Backend', 'fernando.lopez@estudiante.mx', '4491234579'),
(5, 'Isabel Méndez Soto', 'Desarrolladora Frontend', 'isabel.mendez@estudiante.mx', '4491234580'),

-- Plataforma LMS
(6, 'Alejandro Cruz Navarro', 'Líder de Proyecto', 'alejandro.cruz@estudiante.mx', '4491234581'),
(6, 'Mariana Silva Campos', 'Diseñadora UX/UI', 'mariana.silva@estudiante.mx', '4491234582'),

-- Composta Urbana
(7, 'Gabriel Ortega Ramos', 'Líder de Proyecto', 'gabriel.ortega@estudiante.mx', '4491234583'),
(7, 'Natalia Vega Herrera', 'Bióloga', 'natalia.vega@estudiante.mx', '4491234584'),

-- Purificador Solar
(8, 'Ricardo Flores Jiménez', 'Líder de Proyecto', 'ricardo.flores@estudiante.mx', '4491234585'),
(8, 'Paula Guerrero Ríos', 'Ingeniera Ambiental', 'paula.guerrero@estudiante.mx', '4491234586'),
(8, 'Sergio Molina Paz', 'Diseñador Industrial', 'sergio.molina@estudiante.mx', '4491234587'),

-- Red de Apoyo
(9, 'Carolina Paredes Luna', 'Líder de Proyecto', 'carolina.paredes@estudiante.mx', '4491234588'),
(9, 'Andrés Campos Vera', 'Desarrollador Web', 'andres.campos@estudiante.mx', '4491234589'),

-- Banco de Alimentos
(10, 'Mónica Reyes Aguilar', 'Líder de Proyecto', 'monica.reyes@estudiante.mx', '4491234590'),
(10, 'Héctor Núñez Salazar', 'Analista de Datos', 'hector.nunez@estudiante.mx', '4491234591'),

-- Startup Impresión 3D
(11, 'Cristina Vargas Peña', 'Líder de Proyecto', 'cristina.vargas@estudiante.mx', '4491234592'),
(11, 'Oscar Delgado Montes', 'Ingeniero Mecatrónico', 'oscar.delgado@estudiante.mx', '4491234593'),

-- Plataforma Freelancers
(12, 'Raúl Medina Cortés', 'Líder de Proyecto', 'raul.medina@estudiante.mx', '4491234594'),
(12, 'Adriana Castillo Rojas', 'Desarrolladora Full Stack', 'adriana.castillo@estudiante.mx', '4491234595'),
(12, 'Emilio Soto Fuentes', 'Especialista Marketing', 'emilio.soto@estudiante.mx', '4491234596');

-- Asignar 3 jueces a cada prototipo
-- Prototipo 1: Sistema de Riego
INSERT INTO asignaciones (prototipo_id, juez_id) VALUES (1, 2), (1, 3), (1, 5);

-- Prototipo 2: Robot Clasificador
INSERT INTO asignaciones (prototipo_id, juez_id) VALUES (2, 2), (2, 4), (2, 6);

-- Prototipo 3: Kit Experimentos
INSERT INTO asignaciones (prototipo_id, juez_id) VALUES (3, 3), (3, 4), (3, 7);

-- Prototipo 4: Maqueta Solar
INSERT INTO asignaciones (prototipo_id, juez_id) VALUES (4, 3), (4, 5), (4, 6);

-- Prototipo 5: App Control
INSERT INTO asignaciones (prototipo_id, juez_id) VALUES (5, 2), (5, 3), (5, 7);

-- Prototipo 6: Plataforma LMS
INSERT INTO asignaciones (prototipo_id, juez_id) VALUES (6, 2), (6, 4), (6, 5);

-- Prototipo 7: Composta
INSERT INTO asignaciones (prototipo_id, juez_id) VALUES (7, 4), (7, 5), (7, 6);

-- Prototipo 8: Purificador
INSERT INTO asignaciones (prototipo_id, juez_id) VALUES (8, 4), (8, 6), (8, 7);

-- Prototipo 9: Red Apoyo
INSERT INTO asignaciones (prototipo_id, juez_id) VALUES (9, 5), (9, 6), (9, 7);

-- Prototipo 10: Banco Alimentos
INSERT INTO asignaciones (prototipo_id, juez_id) VALUES (10, 3), (10, 6), (10, 7);

-- Prototipo 11: Impresión 3D
INSERT INTO asignaciones (prototipo_id, juez_id) VALUES (11, 2), (11, 5), (11, 7);

-- Prototipo 12: Freelancers
INSERT INTO asignaciones (prototipo_id, juez_id) VALUES (12, 2), (12, 4), (12, 6);

-- Insertar algunas evaluaciones de ejemplo (para demostración)
-- Sistema de Riego Inteligente
INSERT INTO evaluaciones (prototipo_id, juez_id, puntaje, comentarios) VALUES
(1, 2, 92.5, 'Excelente implementación de IoT. Muy innovador y práctico.'),
(1, 3, 88.0, 'Buen proyecto con potencial real de aplicación.'),
(1, 5, 90.0, 'Innovador y con impacto ambiental positivo.');

-- App de Control Escolar
INSERT INTO evaluaciones (prototipo_id, juez_id, puntaje, comentarios) VALUES
(5, 2, 95.0, 'Interfaz intuitiva y funcionalidades completas.'),
(5, 3, 91.5, 'Muy útil para la comunidad educativa.');

-- Composta Urbana
INSERT INTO evaluaciones (prototipo_id, juez_id, puntaje, comentarios) VALUES
(7, 4, 87.0, 'Solución práctica para el problema de residuos orgánicos.'),
(7, 5, 89.5, 'Excelente enfoque de sustentabilidad urbana.'),
(7, 6, 85.0, 'Buen diseño compacto y funcional.');

-- Red de Apoyo Comunitario
INSERT INTO evaluaciones (prototipo_id, juez_id, puntaje, comentarios) VALUES
(9, 5, 93.0, 'Gran impacto social potencial.'),
(9, 6, 90.0, 'Plataforma bien diseñada para conectar comunidades.');

-- NOTA: Contraseña para todos los usuarios de ejemplo: admin123
-- Para probar el sistema, puede iniciar sesión con cualquiera de los jueces usando su email
