CREATE DATABASE onza_pontos;
USE onza_pontos;

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100),
    senha VARCHAR(255),
    pontos INT DEFAULT 0,
    categoria VARCHAR(20) DEFAULT 'Bronze',
    criado_em DATE
);

CREATE TABLE compras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT,
    valor DECIMAL(10,2),
    pontos INT,
    data_compra DATE
);

CREATE TABLE pontos_validade (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT,
    pontos INT,
    data_expiracao DATE
);

CREATE TABLE resgates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT,
    categoria VARCHAR(20),
    data_resgate DATE
);

-- cliente teste
INSERT INTO clientes (nome,email,senha,criado_em)
VALUES (
 'Cliente Onza',
 'cliente@onza.com',
 MD5('123456'),
 CURDATE()
);
