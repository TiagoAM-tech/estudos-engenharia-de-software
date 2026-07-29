-- -------------------------------------------------------------------
-- DATABASE: EcoDrive_Veiculos
-- Script de Criação de Estrutura de Banco de Dados (DDL)
-- **Versão Corrigida: Removidos Dados de Exemplo de Cliente, Funcionario e Venda.**
-- -------------------------------------------------------------------

-- 1. Criação do Banco de Dados
CREATE DATABASE IF NOT EXISTS EcoDrive_Veiculos
DEFAULT CHARACTER SET utf8
DEFAULT COLLATE utf8_general_ci;

USE EcoDrive_Veiculos;

-- 2. Tabela MARCA (Tesla, BYD, etc.)
CREATE TABLE IF NOT EXISTS marca (
    id_marca INT PRIMARY KEY AUTO_INCREMENT,
    nome_marca VARCHAR(100) NOT NULL UNIQUE,
    descricao_marca TEXT
);

-- 3. Tabela MODELO (Os Carros - Catálogo)
CREATE TABLE IF NOT EXISTS modelo (
    id_modelo INT PRIMARY KEY AUTO_INCREMENT,
    id_marca INT NOT NULL,
    nome_modelo VARCHAR(150) NOT NULL,
    ano YEAR NOT NULL,
    cor VARCHAR(50) NOT NULL,
    preco DECIMAL(10, 2) NOT NULL,
    transmissao ENUM('Automático', 'Manual') NOT NULL DEFAULT 'Automático',
    estoque ENUM('Disponível', 'Vendido', 'Reservado') NOT NULL DEFAULT 'Disponível',
    descricao_completa TEXT,
    imagem_path VARCHAR(255),

    FOREIGN KEY (id_marca) REFERENCES marca(id_marca)
);

-- 4. Tabela CLIENTE (Começa vazia, dependente do seu cadastro)
CREATE TABLE IF NOT EXISTS cliente (
    id_cliente INT PRIMARY KEY AUTO_INCREMENT,
    nome_cliente VARCHAR(200) NOT NULL,
    cpf_cliente VARCHAR(14) NOT NULL UNIQUE, 
    email_cliente VARCHAR(150) UNIQUE,
    telefone_cliente VARCHAR(20),
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 5. Tabela FUNCIONARIO (Começa vazia, dependente do seu cadastro)
CREATE TABLE IF NOT EXISTS funcionario (
    id_funcionario INT PRIMARY KEY AUTO_INCREMENT,
    nome_funcionario VARCHAR(200) NOT NULL,
    matricula VARCHAR(50) UNIQUE,
    cargo VARCHAR(100),
    data_contratacao DATE
);

-- 6. Tabela VENDA (Começa vazia, dependente das transações)
CREATE TABLE IF NOT EXISTS venda (
    id_venda INT PRIMARY KEY AUTO_INCREMENT,
    id_modelo INT NOT NULL,
    id_cliente INT NOT NULL,
    id_funcionario INT NOT NULL,
    data_venda DATETIME DEFAULT CURRENT_TIMESTAMP,
    valor_final DECIMAL(10, 2) NOT NULL,
    forma_pagamento VARCHAR(100),

    FOREIGN KEY (id_modelo) REFERENCES modelo(id_modelo),
    -- ON DELETE RESTRICT: Impede a exclusão de um cliente ou funcionário que já tenha feito uma venda.
    FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente) ON DELETE RESTRICT, 
    FOREIGN KEY (id_funcionario) REFERENCES funcionario(id_funcionario) ON DELETE RESTRICT
);

-- -------------------------------------------------------------------
-- 7. Dados de Catálogo e Estrutura (DML - Mantidos)
-- -------------------------------------------------------------------

-- Inserindo Marcas (Catálogo)
INSERT INTO marca (nome_marca) VALUES 
('Tesla'), 
('BYD'),

-- Inserindo Modelos (Catálogo)
-- Tesla (ID 1)
INSERT INTO modelo (id_marca, nome_modelo, ano, cor, preco, transmissao, imagem_path) VALUES
(1, 'Model 3', 2024, 'Vermelho', 350000.00, 'Automático', 'imagens/model3.png'),
(1, 'Cybertruck', 2025, 'Cinza', 800000.00, 'Automático', 'imagens/cibertruck.png');

-- BYD (ID 2)
INSERT INTO modelo (id_marca, nome_modelo, ano, cor, preco, transmissao, imagem_path) VALUES
(2, 'Seal', 2024, 'Azul', 290000.00, 'Automático', 'imagens/seal.png'),
(2, 'Dolphin', 2023, 'Cinza', 150000.00, 'Automático', 'imagens/dolphin.png');

-- -------------------------------------------------------------------
-- FIM DO SCRIPT
-- -------------------------------------------------------------------