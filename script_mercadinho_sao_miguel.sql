-- Cria o banco de dados e seleciona para uso
CREATE DATABASE IF NOT EXISTS mercadinho_sao_miguel;
USE mercadinho_sao_miguel;

-- ==========================================
-- TABELAS PRINCIPAIS
-- ==========================================

CREATE TABLE Cliente (
    id_cliente INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(15),
    pontos_acumulados DECIMAL(10,2) NOT NULL,
    cpf VARCHAR(11) UNIQUE NOT NULL
);

CREATE TABLE Venda (
    id_venda INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    data_venda DATETIME NOT NULL,
    valor_total DECIMAL(10,2) NOT NULL,
    pontos_ganhos_total DECIMAL(10,2),
    fk_Cliente_id_cliente INTEGER UNSIGNED NOT NULL,
    fk_Funcionario_id_funcionario INTEGER UNSIGNED NOT NULL
);

CREATE TABLE Produto (
    id_produto INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao VARCHAR(250),
    preco_venda DECIMAL(10,2) NOT NULL,
    codigo_barras VARCHAR(15) UNIQUE NOT NULL,
    qtd_minima INTEGER UNSIGNED NOT NULL,
    qtd_atual INTEGER UNSIGNED NOT NULL,
    preco_custo DECIMAL(10,2) NOT NULL
);

CREATE TABLE Fornecedor (
    id_fornecedor INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    telefone VARCHAR(15),
    logradouro VARCHAR(100) NOT NULL,
    bairro VARCHAR(100) NOT NULL,
    cidade VARCHAR(150) NOT NULL,
    numero SMALLINT NOT NULL,
    cep VARCHAR(10) NOT NULL,
    uf CHAR(2) NOT NULL,
    segmento VARCHAR(100) NOT NULL,
    cnpj VARCHAR(20) UNIQUE NOT NULL,
    nome VARCHAR(100) NOT NULL
);

CREATE TABLE Pagamento (
    id_pagamento INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    data DATETIME NOT NULL,
    tipo ENUM('PIX', 'CARTAO_CREDITO', 'CARTAO_DEBITO', 'DINHEIRO') NOT NULL,
    valor DECIMAL(10,2) NOT NULL,
    fk_Venda_id_venda INTEGER UNSIGNED NOT NULL
);

CREATE TABLE Campanha (
    id_campanha INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    data_inicio DATETIME NOT NULL,
    data_termino DATETIME NOT NULL
);

CREATE TABLE Entrada (
    id_entrega INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    data_entrada DATETIME NOT NULL,
    valor_total DECIMAL(10,2) NOT NULL,
    fk_Fornecedor_id_fornecedor INTEGER UNSIGNED NOT NULL
);

CREATE TABLE Funcionario (
    id_funcionario INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cpf VARCHAR(11) UNIQUE NOT NULL,
    cargo VARCHAR(50) NOT NULL,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(15)
);

CREATE TABLE Resgate (
    id_resgate INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    data_resgate DATETIME NOT NULL,
    pontos_usados_total DECIMAL(10,2) NOT NULL,
    fk_Cliente_id_cliente INTEGER UNSIGNED NOT NULL
);

-- ==========================================
-- TABELAS ASSOCIATIVAS (N:M)
-- ==========================================

CREATE TABLE Itens_Saida (
    fk_Produto_id_produto INTEGER UNSIGNED NOT NULL,
    fk_Venda_id_venda INTEGER UNSIGNED NOT NULL,
    quantidade INTEGER UNSIGNED NOT NULL,
    preco_unitario DECIMAL(10,2) NOT NULL,
    desconto DECIMAL(10,2),
    PRIMARY KEY (fk_Venda_id_venda, fk_Produto_id_produto)
);

CREATE TABLE Itens_Entrada (
    fk_Produto_id_produto INTEGER UNSIGNED NOT NULL,
    fk_Entrada_id_entrega INTEGER UNSIGNED NOT NULL,
    quantidade INTEGER UNSIGNED NOT NULL,
    valor DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (fk_Produto_id_produto, fk_Entrada_id_entrega)
);

CREATE TABLE disponivel (
    fk_Produto_id_produto INTEGER UNSIGNED NOT NULL,
    fk_Campanha_id_campanha INTEGER UNSIGNED NOT NULL,
    pontos_resgate_min DECIMAL(10,2),
    PRIMARY KEY (fk_Produto_id_produto, fk_Campanha_id_campanha)
);

CREATE TABLE Itens_Resgate (
    fk_Resgate_id_resgate INTEGER UNSIGNED NOT NULL,
    fk_Produto_id_produto INTEGER UNSIGNED NOT NULL,
    quantidade INTEGER UNSIGNED NOT NULL,
    pontos_usados_unit DECIMAL(10,2),
    PRIMARY KEY (fk_Produto_id_produto, fk_Resgate_id_resgate)
);

-- ==========================================
-- CHAVES ESTRANGEIRAS
-- ==========================================

ALTER TABLE Venda ADD CONSTRAINT FK_Venda_2
    FOREIGN KEY (fk_Cliente_id_cliente) REFERENCES Cliente (id_cliente) ON DELETE RESTRICT;
    
ALTER TABLE Venda ADD CONSTRAINT FK_Venda_3
    FOREIGN KEY (fk_Funcionario_id_funcionario) REFERENCES Funcionario (id_funcionario) ON DELETE RESTRICT;

ALTER TABLE Pagamento ADD CONSTRAINT FK_Pagamento_2
    FOREIGN KEY (fk_Venda_id_venda) REFERENCES Venda (id_venda) ON DELETE CASCADE;

ALTER TABLE Entrada ADD CONSTRAINT FK_Entrada_2
    FOREIGN KEY (fk_Fornecedor_id_fornecedor) REFERENCES Fornecedor (id_fornecedor) ON DELETE RESTRICT;

ALTER TABLE Resgate ADD CONSTRAINT FK_Resgate_2
    FOREIGN KEY (fk_Cliente_id_cliente) REFERENCES Cliente (id_cliente) ON DELETE RESTRICT;

ALTER TABLE Itens_Saida ADD CONSTRAINT FK_Itens_Saida_1
    FOREIGN KEY (fk_Produto_id_produto) REFERENCES Produto (id_produto) ON DELETE RESTRICT;
    
ALTER TABLE Itens_Saida ADD CONSTRAINT FK_Itens_Saida_2
    FOREIGN KEY (fk_Venda_id_venda) REFERENCES Venda (id_venda) ON DELETE CASCADE;

ALTER TABLE Itens_Entrada ADD CONSTRAINT FK_Itens_Entrada_1
    FOREIGN KEY (fk_Produto_id_produto) REFERENCES Produto (id_produto) ON DELETE RESTRICT;
    
ALTER TABLE Itens_Entrada ADD CONSTRAINT FK_Itens_Entrada_2
    FOREIGN KEY (fk_Entrada_id_entrega) REFERENCES Entrada (id_entrega) ON DELETE CASCADE;

ALTER TABLE disponivel ADD CONSTRAINT FK_disponivel_1
    FOREIGN KEY (fk_Produto_id_produto) REFERENCES Produto (id_produto) ON DELETE RESTRICT;
    
ALTER TABLE disponivel ADD CONSTRAINT FK_disponivel_2
    FOREIGN KEY (fk_Campanha_id_campanha) REFERENCES Campanha (id_campanha) ON DELETE CASCADE;

ALTER TABLE Itens_Resgate ADD CONSTRAINT FK_Itens_Resgate_1
    FOREIGN KEY (fk_Resgate_id_resgate) REFERENCES Resgate (id_resgate) ON DELETE CASCADE;
    
ALTER TABLE Itens_Resgate ADD CONSTRAINT FK_Itens_Resgate_2
    FOREIGN KEY (fk_Produto_id_produto) REFERENCES Produto (id_produto) ON DELETE RESTRICT;

-- ==========================================
-- Valores
-- ==========================================

USE mercadinho_sao_miguel;

INSERT INTO Fornecedor (telefone, logradouro, bairro, cidade, numero, cep, uf, segmento, cnpj, nome) VALUES
    ('(77) 3421-1020', 'Av. Brumado', 'Brasil', 'Vitória da Conquista', 450, '45051-000', 'BA', 'Mercearia', '12.345.678/0001-90', 'Atacadão Sudoeste Alimentos'),
    ('(77) 3422-3344', 'Rua dos Laticínios', 'Recreio', 'Vitória da Conquista', 120, '45020-100', 'BA', 'Laticínios', '98.765.432/0001-10', 'Laticínios Serra Verde'),
    ('(71) 3310-8899', 'Rod. BR-324', 'Valéria', 'Salvador', 1800, '41300-500', 'BA', 'Limpeza', '45.678.912/0001-55', 'Distribuidora LimpaMais Bahia');

INSERT INTO Produto (nome, descricao, preco_venda, codigo_barras, qtd_minima, qtd_atual, preco_custo) VALUES
    ('Arroz Branco Tipo 1 5kg', 'Pacote 5kg grãos longos selecionados', 26.90, '7891000100011', 10, 28, 19.50),
    ('Feijão Carioca 1kg', 'Pacote 1kg safra nova', 8.49, '7891000100028', 15, 12, 5.80),
    ('Café Torrado e Moído 500g', 'Embalagem almofada tradicional', 16.50, '7891000100035', 8, 22, 11.20),
    ('Leite Integral UHT 1L', 'Caixa longa vida 1 litro', 5.29, '7891000100042', 24, 18, 3.95),
    ('Detergente Líquido Neutro 500ml', 'Frasco 500ml biodegradável', 2.75, '7891000100059', 20, 45, 1.60);