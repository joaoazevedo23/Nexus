-- -----------------------------------------------------
-- 0. CRIAÇÃO E SELEÇÃO DO BANCO DE DADOS
-- Este comando cria o banco de dados (schema) se ele não existir
-- e define que as próximas operações serão executadas dentro dele.
-- -----------------------------------------------------
CREATE DATABASE IF NOT EXISTS nexus_db;
USE nexus_db;


-- -----------------------------------------------------
-- 1. Criação da Tabela CATEGORIAS
-- Esta tabela armazena os tipos de suporte que podem ser solicitados.
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS CATEGORIAS (
    id_categoria INT PRIMARY KEY AUTO_INCREMENT,
    nome_categoria VARCHAR(50) UNIQUE NOT NULL
);

-- Inserção dos dados iniciais baseados nos protótipos do sistema
INSERT INTO CATEGORIAS (nome_categoria) VALUES
('Hardware'),
('Software'),
('Network'),
('Account')
ON DUPLICATE KEY UPDATE nome_categoria=nome_categoria; -- Evita erro se rodar o script mais de uma vez


-- -----------------------------------------------------
-- 2. Criação da Tabela USUARIOS
-- Armazena clientes internos e membros da equipe de suporte.
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS USUARIOS (
    id_usuario INT PRIMARY KEY AUTO_INCREMENT,
    nome_completo VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    senha_hash VARCHAR(255) NOT NULL, -- Armazenar a senha criptografada
    perfil ENUM('cliente_interno', 'suporte') NOT NULL,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP
);


-- -----------------------------------------------------
-- 3. Criação da Tabela CHAMADOS
-- Tabela principal para registrar todas as ocorrências de suporte.
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS CHAMADOS (
    id_chamado INT PRIMARY KEY AUTO_INCREMENT,
    
    -- Dados de registro do chamado
    titulo VARCHAR(150) NOT NULL,
    descricao_detalhada TEXT NOT NULL,
    equipamento_afetado VARCHAR(100), 
    
    -- Chaves Estrangeiras (FKs)
    id_cliente INT NOT NULL,
    id_categoria INT NOT NULL,
    
    -- Status e Prioridade (para rastreamento em tempo real)
    status ENUM('OPEN', 'IN PROGRESS', 'CLOSED') NOT NULL DEFAULT 'OPEN',
    prioridade ENUM('Low', 'Medium/High', 'High') NOT NULL,
    
    -- Datas de acompanhamento
    data_abertura DATETIME DEFAULT CURRENT_TIMESTAMP, 
    data_fechamento DATETIME NULL,
    
    -- Relacionamentos
    FOREIGN KEY (id_cliente) REFERENCES USUARIOS(id_usuario),
    FOREIGN KEY (id_categoria) REFERENCES CATEGORIAS(id_categoria)
);

-- -----------------------------------------------------
-- Exemplo de inserção de dados de teste (Opcional)
-- -----------------------------------------------------

-- Insere um usuário de teste (Cliente Interno)
INSERT IGNORE INTO USUARIOS (id_usuario, nome_completo, email, senha_hash, perfil) VALUES
(1, 'Colaborador Teste', 'teste@empresa.com.br', 'senha_hash_exemplo', 'cliente_interno');

-- Insere um chamado de teste para simular o rastreamento
INSERT INTO CHAMADOS (titulo, descricao_detalhada, equipamento_afetado, id_cliente, id_categoria, status, prioridade) VALUES
('Monitor Flickering', 'Meu monitor está piscando intermitentemente após a última atualização.', 'Monitor Dell', 1, 1, 'OPEN', 'High'),
('Email Sync Issue', 'O Outlook não sincroniza emails desde ontem.', 'Outlook/Email System', 1, 2, 'IN PROGRESS', 'Medium/High');