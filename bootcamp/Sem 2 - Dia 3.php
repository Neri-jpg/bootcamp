CREATE DATABASE bootcamp;
Use bootcamp;

CREATE TABLE Soldados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50),
    rango VARCHAR(30),
    edad INT
);

CREATE DATABASE ejercito;
Use ejercito;
CREATE TABLE Soldados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50),
    daño INT
);
