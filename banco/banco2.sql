CREATE DATABASE IF NOT EXISTS agenda_cultural CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE agenda_cultural;

DROP TABLE IF EXISTS imagens;
DROP TABLE IF EXISTS eventos;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS usuarios;


CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    perfil ENUM('organizador', 'curador', 'admin') NOT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(60) NOT NULL UNIQUE,
    ativa TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    organizador_id INT NOT NULL,
    categoria_id INT NOT NULL,
    curador_id INT NULL,
    nome VARCHAR(150) NOT NULL,
    descricao TEXT NOT NULL,
    inicio DATETIME NOT NULL,
    fim DATETIME NOT NULL,
    local VARCHAR(120) NOT NULL,
    endereco VARCHAR(200) NOT NULL,
    ingresso_tipo ENUM('gratuito', 'pago') NOT NULL DEFAULT 'gratuito',
    ingresso_valor DECIMAL(8,2) NOT NULL DEFAULT 0,
    status ENUM('pendente', 'aprovado', 'reprovado') NOT NULL DEFAULT 'pendente',
    motivo_reprovacao VARCHAR(300) NULL,
    destaque TINYINT(1) NOT NULL DEFAULT 0,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (organizador_id) REFERENCES usuarios(id),
    FOREIGN KEY (categoria_id) REFERENCES categorias(id),
    FOREIGN KEY (curador_id) REFERENCES usuarios(id)
);

CREATE TABLE imagens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    evento_id INT NOT NULL,
    arquivo VARCHAR(150) NOT NULL,
    ordem INT NOT NULL DEFAULT 1,
    FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE CASCADE
);

INSERT INTO usuarios (id, nome, email, senha, perfil) VALUES
(1, 'Gabriel Cavalieri', 'cavalieri2005@hotmail.com', '$2y$10$hnRm4MMO.55gNwE419b07uYmwlKQBEAyfQtDkv/I0tly./mv.j83.', 'organizador'),
(2, 'Henrique Ribeiro', 'curador@gmail.com', '$2y$10$I51GbBcQMzZJdDXX8joeB.AAiOc2vYGnqXkyXCJGT7LI3VGyNU0R.', 'curador'),
(3, 'adm', 'adm@gmail.com', '$2y$10$vtUxi3/Od.22qdRjxKG51O2Le9rBe7n.FmVY8Wk1lSXR2lJJVNa12', 'admin'),
(4, 'Joana Pereira', 'organizador@agenda.com', '$2y$10$3aheseEColeoJdspMQ//quFt6zPy0FAexFRkxp3WTKlVuspFB3r1i', 'organizador'),
(5, 'Cláudio Ferraz', 'claudio@agenda.com', '$2y$10$3aheseEColeoJdspMQ//quFt6zPy0FAexFRkxp3WTKlVuspFB3r1i', 'organizador');

INSERT INTO categorias (id, nome) VALUES
(1, 'Shows'),
(2, 'Feiras e gastronomia'),
(3, 'Festivais'),
(4, 'Exposições'),
(5, 'Turismo');

INSERT INTO eventos (id, organizador_id, categoria_id, curador_id, nome, descricao, inicio, fim, local, endereco, ingresso_tipo, ingresso_valor, status, motivo_reprovacao, destaque) VALUES
(1, 4, 3, 2, 'Festival Pantaneiro de Música', 'Três palcos com artistas de Mato Grosso do Sul, do chamamé ao rock regional, em uma noite inteira ao ar livre no parque.', TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 2 DAY), '17:00:00'), TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 2 DAY), '23:00:00'), 'Parque das Nações Indígenas', 'Av. Afonso Pena, Jardim dos Estados', 'pago', 40.00, 'aprovado', NULL, 1),
(2, 5, 2, 2, 'Noite do Sobá na Feira Central', 'Degustação de sobá, chipa e pratos da culinária sul-mato-grossense com música ao vivo nas barracas.', TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 1 DAY), '18:00:00'), TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 1 DAY), '22:00:00'), 'Feira Central', 'Rua 14 de Julho, Centro', 'gratuito', 0, 'aprovado', NULL, 1),
(3, 4, 5, 2, 'Entardecer no Bioparque Pantanal', 'Visita guiada ao fim da tarde pelos aquários e pela trilha de biodiversidade, com conversa sobre a fauna do Pantanal.', TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 4 DAY), '16:00:00'), TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 4 DAY), '19:00:00'), 'Bioparque Pantanal', 'Rua Ceará, Miguel Couto', 'pago', 35.00, 'aprovado', NULL, 0),
(4, 5, 1, 2, 'Viola de Cocho ao pôr do sol', 'Roda de viola de cocho e cururu à beira do Anhanduí, para ver o sol cair com música de raiz.', TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 6 DAY), '17:00:00'), TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 6 DAY), '20:00:00'), 'Orla Morena', 'Av. Ernesto Geisel, Orla Morena', 'gratuito', 0, 'aprovado', NULL, 0),
(5, 4, 4, 2, 'Pantanal em Foco: exposição fotográfica', 'Quarenta fotografias de fotógrafos locais sobre a cheia, a seca e os povos do Pantanal.', TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 9 DAY), '09:00:00'), TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 20 DAY), '18:00:00'), 'Parque das Nações Indígenas', 'Av. Afonso Pena, Jardim dos Estados', 'gratuito', 0, 'aprovado', NULL, 0),
(6, 5, 3, 2, 'Festival de Inverno da Feira', 'Edição anterior do festival de caldos e música de viola.', TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 12 DAY), '18:00:00'), TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 12 DAY), '22:00:00'), 'Feira Central', 'Rua 14 de Julho, Centro', 'gratuito', 0, 'aprovado', NULL, 0),
(7, 4, 1, NULL, 'Sarau na Praça Ary Coelho', 'Noite de poesia e música acústica com artistas independentes da cidade.', TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 8 DAY), '19:00:00'), TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 8 DAY), '22:00:00'), 'Praça Ary Coelho', 'Av. Afonso Pena, Centro', 'gratuito', 0, 'pendente', NULL, 0),
(8, 5, 1, 2, 'Show open air de verão', 'Show ao ar livre com bandas convidadas.', TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 12 DAY), '20:00:00'), TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 12 DAY), '23:00:00'), 'A definir', 'A definir', 'pago', 60.00, 'reprovado', 'O endereço informado não corresponde a um local de eventos. Informe o endereço completo e reenvie.', 0);

INSERT INTO imagens (evento_id, arquivo, ordem) VALUES
(1, 'nacoes.png', 1),
(2, 'feira-central.jpg', 1),
(3, 'bioparque.webp', 1),
(4, 'orla.webp', 1),
(5, 'nacoes.png', 1),
(6, 'feira-central.jpg', 1),
(7, 'orla.webp', 1),
(8, 'feira-central.jpg', 1);
