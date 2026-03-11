CREATE DATABASE mvc_php;



CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100)
);


CREATE TABLE clientes (
    id SERIAL PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    fecha_primera_compra DATE,
    direccion VARCHAR(255),
    edad INT,
    monto_gastado NUMERIC(12,2),
    numero_compras INT,
    numero_puntos_socio INT
);