
DROP DATABASE IF EXISTS barberia;
CREATE DATABASE barberia;
USE barberia;


CREATE TABLE servicios (
    id_servicio INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL
);

CREATE TABLE barberos (
    id_barbero INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    email VARCHAR(100),
    -- Añadido para guardar el costo base de un barbero
    costo_base DECIMAL(10, 2) NOT NULL DEFAULT 0.00
);

CREATE TABLE clientes (
    id_cliente INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    email VARCHAR(100)
);

CREATE TABLE informacion_contacto (
    id_info INT PRIMARY KEY AUTO_INCREMENT,
    direccion VARCHAR(255),
    telefono VARCHAR(20),
    email VARCHAR(100),
    horario TEXT
);



ALTER TABLE informacion_contacto
ADD COLUMN id_barbero INT,
ADD CONSTRAINT uc_informacion_contacto_id_barbero UNIQUE (id_barbero),
ADD FOREIGN KEY (id_barbero) REFERENCES barberos(id_barbero);

CREATE TABLE barberos_servicios (
    id_barbero_servicio INT PRIMARY KEY AUTO_INCREMENT,
    id_barbero INT NOT NULL,
    id_servicio INT NOT NULL,
    FOREIGN KEY (id_barbero) REFERENCES barberos(id_barbero),
    FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio)
);

CREATE TABLE galeria (
    id_foto INT PRIMARY KEY AUTO_INCREMENT,
    url_imagen VARCHAR(255) NOT NULL,
    descripcion VARCHAR(255),
    id_barbero INT,
    FOREIGN KEY (id_barbero) REFERENCES barberos(id_barbero)
);

CREATE TABLE galeria_servicios (
    id_galeria_servicio INT PRIMARY KEY AUTO_INCREMENT,
    id_servicio INT NOT NULL,
    url_imagen VARCHAR(255) NOT NULL,
    descripcion VARCHAR(255),
    FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio)
);

CREATE TABLE citas (
    id_cita INT PRIMARY KEY AUTO_INCREMENT,
    id_cliente INT NOT NULL,
    id_barbero INT NOT NULL,
    id_servicio INT NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    estado VARCHAR(20) DEFAULT 'pendiente' CHECK (estado IN ('pendiente', 'confirmada', 'cancelada', 'completada')),
    -- Nuevo campo para registrar el costo del barbero en la cita
    costo_barbero DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
    FOREIGN KEY (id_barbero) REFERENCES barberos(id_barbero),
    FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio)
);


INSERT INTO servicios (nombre, descripcion, precio) VALUES
('Corte Clásico', 'Corte de cabello con tijera y máquina.', 20.00),
('Arreglo de Barba', 'Recorte, perfilado y afeitado con navaja.', 15.50),
('Corte + Arreglo de Barba', 'Paquete completo de corte y arreglo de barba.', 30.00);

INSERT INTO barberos (nombre, apellido, telefono, email, costo_base) VALUES
('Juan', 'Pérez', '555-111-2222', 'juan.perez@barberia.com', 10.00),
('Carlos', 'Gómez', '555-333-4444', 'carlos.gomez@barberia.com', 12.00);

INSERT INTO clientes (nombre, apellido, telefono, email) VALUES
('Ana', 'López', '555-987-6543', 'ana.lopez@email.com');

INSERT INTO informacion_contacto (direccion, telefono, email, horario, id_barbero) VALUES
('Calle de la Barbería, 123, Ciudad', '555-123-4567', 'info_juan@barberia.com', 'Lunes a Sábado: 9:00 - 19:00', 1),
('Avenida Principal, 456, Ciudad', '555-765-4321', 'info_carlos@barberia.com', 'Martes a Domingo: 10:00 - 20:00', 2);

INSERT INTO barberos_servicios (id_barbero, id_servicio) VALUES
(1, 1), (1, 2), (2, 1);

INSERT INTO galeria (url_imagen, descripcion, id_barbero) VALUES
('https://misitio.com/img/foto1.jpg', 'Corte de cabello de Juan.', 1),
('https://misitio.com/img/foto2.jpg', 'Arreglo de barba de Juan.', 1),
('https://misitio.com/img/foto3.jpg', 'Corte de Carlos.', 2);

INSERT INTO galeria_servicios (id_servicio, url_imagen, descripcion) VALUES
(1, 'https://misitio.com/img/servicio1.jpg', 'Galería de cortes clásicos.'),
(2, 'https://misitio.com/img/servicio2.jpg', 'Galería de arreglos de barba.'),
(3, 'https://misitio.com/img/servicio3.jpg', 'Galería del paquete de corte y barba.');


INSERT INTO citas (id_cliente, id_barbero, id_servicio, fecha, hora, estado, costo_barbero) VALUES
(1, 1, 1, '2025-09-20', '10:00:00', 'confirmada', (SELECT costo_base FROM barberos WHERE id_barbero = 1));


CREATE USER IF NOT EXISTS 'barber_admin'@'localhost' IDENTIFIED BY 'MiContraseñaSegura';
GRANT ALL PRIVILEGES ON barberia.* TO 'barber_admin'@'localhost';
FLUSH PRIVILEGES;