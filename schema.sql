-- (base de datos: prueba_tecnica)
CREATE DATABASE IF NOT EXISTS prueba_tecnica
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE prueba_tecnica;

-- tabla
CREATE TABLE IF NOT EXISTS empleados (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,             
  correo VARCHAR(150) NOT NULL,             
  descripcion TEXT NOT NULL,                
  area VARCHAR(50) NOT NULL,               
  sexo ENUM('M','F','O') NOT NULL,          
  boletin TINYINT(1) NOT NULL DEFAULT 0,    
  habilidades VARCHAR(255) DEFAULT NULL,    
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
