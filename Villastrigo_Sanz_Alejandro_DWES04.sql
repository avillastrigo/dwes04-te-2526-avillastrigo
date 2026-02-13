CREATE DATABASE IF NOT EXISTS Villastrigo_Sanz_Alejandro_DWES04;
USE Villastrigo_Sanz_Alejandro_DWES04;

-- Tabla 1: Actividades del gimnasio
CREATE TABLE clases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_actividad VARCHAR(100) NOT NULL UNIQUE,
    instructor VARCHAR(100) NOT NULL,
    horario TIME NOT NULL,              
    capacidad_max INT DEFAULT 20,        
    nivel ENUM('Iniciacion', 'Intermedio', 'Avanzado') DEFAULT 'Iniciación' 
) ENGINE=InnoDB;

-- Tabla 2: Registro de reservas
CREATE TABLE reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_nombre VARCHAR(100) NOT NULL,
    cliente_email VARCHAR(100) NOT NULL,  
    clase_id INT NOT NULL,
    fecha_reserva TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_clase 
        FOREIGN KEY (clase_id) 
        REFERENCES clases(id) 
        ON DELETE CASCADE              
) ENGINE=InnoDB;


INSERT INTO clases (nombre_actividad, instructor, horario, capacidad_max, nivel) VALUES 
('Yoga Flow', 'Elena Martinez', '09:30:00', 15, 'Iniciacion'),
('Cross Training', 'Marc Robledo', '19:00:00', 10, 'Avanzado'),
('Pilates Core', 'Sonia Sanz', '11:00:00', 20, 'Intermedio');

INSERT INTO reservas (cliente_nombre, cliente_email, clase_id) VALUES 
('Carlos Gomez', 'carlos@mail.com', 1),
('Lucía Fer', 'lucia@mail.com', 2);