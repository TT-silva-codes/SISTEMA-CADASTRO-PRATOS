CREATE DATABASE cadastro_pratos_ottoM2;
USE cadastro_pratos_ottoM2;

CREATE TABLE user (
    id INT AUTO_INCREMENT PRIMARY KEY, 
    nome VARCHAR(200) NOT NULL,
    email VARCHAR(200) NOT NULL
);

CREATE TABLE pratos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(200) NOT NULL,
    decricao VARCHAR(200) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    id_user INT,

    FOREIGN KEY (id_user) REFERENCES user(id) 

);

