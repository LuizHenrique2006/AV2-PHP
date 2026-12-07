CREATE DATABASE minimismo_albergue CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE minimismo_albergue;

CREATE TABLE quartos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(10) NOT NULL UNIQUE,
    banheiro BOOLEAN NOT NULL DEFAULT FALSE
);

CREATE TABLE vagas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quarto_id INT NOT NULL,
    cama VARCHAR(30) NOT NULL,
    posicao VARCHAR(20) NOT NULL,
    perto_porta BOOLEAN NOT NULL DEFAULT FALSE,
    perto_janela BOOLEAN NOT NULL DEFAULT FALSE,
    sol_manha BOOLEAN NOT NULL DEFAULT FALSE,
    FOREIGN KEY (quarto_id) REFERENCES quartos(id) ON DELETE CASCADE
);

CREATE TABLE reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vaga_id INT NOT NULL,
    nome_cliente VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    data_inicio DATE NOT NULL,
    data_fim DATE NOT NULL,
    forma_pagamento VARCHAR(30) NOT NULL DEFAULT 'Cartao de credito',
    status VARCHAR(20) NOT NULL DEFAULT 'Pendente',
    criada_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vaga_id) REFERENCES vagas(id),
    CHECK (data_fim > data_inicio)
);

-- Exemplos de quartos e vagas para testar. Cada vaga representa uma cama.
INSERT INTO quartos (numero, banheiro) VALUES ('101', TRUE), ('102', FALSE), ('103', TRUE);

-- Quarto 101: 4 vagas
INSERT INTO vagas (quarto_id, cama, posicao, perto_porta, perto_janela, sol_manha)
VALUES (1,'Beliche','Superior',TRUE,FALSE,FALSE),
       (1,'Beliche','Inferior',TRUE,FALSE,FALSE),
       (1,'Beliche','Superior',FALSE,TRUE,TRUE),
       (1,'Beliche','Inferior',FALSE,TRUE,TRUE);

-- Quarto 102: 8 vagas
INSERT INTO vagas (quarto_id, cama, posicao, perto_porta, perto_janela, sol_manha)
VALUES (2,'Beliche','Superior',TRUE,FALSE,FALSE), (2,'Beliche','Inferior',TRUE,FALSE,FALSE),
       (2,'Beliche','Superior',FALSE,TRUE,TRUE), (2,'Beliche','Inferior',FALSE,TRUE,TRUE),
       (2,'Beliche','Superior',FALSE,FALSE,FALSE), (2,'Beliche','Inferior',FALSE,FALSE,FALSE),
       (2,'Beliche','Superior',FALSE,TRUE,FALSE), (2,'Beliche','Inferior',FALSE,TRUE,FALSE);

-- Quarto 103: 12 vagas
INSERT INTO vagas (quarto_id, cama, posicao, perto_porta, perto_janela, sol_manha)
VALUES (3,'Beliche','Superior',TRUE,FALSE,FALSE), (3,'Beliche','Inferior',TRUE,FALSE,FALSE),
       (3,'Beliche','Superior',FALSE,TRUE,TRUE), (3,'Beliche','Inferior',FALSE,TRUE,TRUE),
       (3,'Beliche','Superior',FALSE,FALSE,FALSE), (3,'Beliche','Inferior',FALSE,FALSE,FALSE),
       (3,'Beliche','Superior',FALSE,TRUE,FALSE), (3,'Beliche','Inferior',FALSE,TRUE,FALSE),
       (3,'Beliche','Superior',FALSE,FALSE,TRUE), (3,'Beliche','Inferior',FALSE,FALSE,TRUE),
       (3,'Beliche','Superior',TRUE,FALSE,FALSE), (3,'Beliche','Inferior',TRUE,FALSE,FALSE);
