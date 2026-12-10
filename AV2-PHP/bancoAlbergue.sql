
CREATE DATABASE albergue;

USE albergue;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100),
    senha VARCHAR(255),
    tipo VARCHAR(20)
);

CREATE TABLE quartos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero INT,
    camas INT,
    banheiro BOOLEAN,
    disponivel BOOLEAN
);

CREATE TABLE reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    quarto_id INT NOT NULL,
    data_entrada DATE NOT NULL,
    data_saida DATE NOT NULL,
    quantidade_camas INT NOT NULL,
    status VARCHAR(30) DEFAULT 'Pendente',

    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (quarto_id) REFERENCES quartos(id)
);

CREATE TABLE pagamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reserva_id INT,
    valor DECIMAL(10,2),
    metodo VARCHAR(50),
    status VARCHAR(30),
    FOREIGN KEY (reserva_id) REFERENCES reservas(id)
);

