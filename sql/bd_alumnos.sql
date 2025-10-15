CREATE DATABASE bd_alumnos CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE bd_alumnos;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE alumnos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100),
  apellido VARCHAR(100),
  edad INT,
  email VARCHAR(100)
);