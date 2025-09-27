# Creamos la base de datos y la tabla de contactos para guardar los datos

CREATE DATABASE IF NOT EXISTS emprendimiento_detalles_y_mas;
USE emprendimiento_detalles_y_mas;

CREATE TABLE IF NOT EXISTS contactos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

