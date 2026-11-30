# Modelagem de Banco de Dados - Sistema TechOS

Este documento apresenta o modelo relacional (DER lógico) e os scripts de criação de tabelas (DDL) para o banco de dados MySQL do sistema **TechOS**.

## 1. Dicionário de Dados e Tabelas

### Tabela: `usuarios` (Administradores e Técnicos)
Armazena os dados de acesso dos colaboradores ao sistema.
* `id` (INT, PK, Auto Increment)
* `nome` (VARCHAR(100), Not Null)
* `email` (VARCHAR(100), Unique, Not Null)
* `senha` (VARCHAR(255), Not Null — armazenada com hash)
* `perfil` (ENUM('admin', 'tecnico'), Not Null)

### Tabela: `clientes`
Armazena as informações dos clientes que contratam o serviço.
* `id` (INT, PK, Auto Increment)
* `nome_razao_social` (VARCHAR(150), Not Null)
* `cpf_cnpj` (VARCHAR(20), Unique, Not Null)
* `telefone` (VARCHAR(20), Not Null)
* `email` (VARCHAR(100))
* `endereco` (TEXT)

### Tabela: `ordens_servico` (OS)
Armazena os registros de atendimento e manutenção dos equipamentos.
* `id` (INT, PK, Auto Increment)
* `cliente_id` (INT, FK referenciando `clientes(id)`, Not Null)
* `usuario_id` (INT, FK referenciando `usuarios(id)`, Not Null — técnico responsável)
* `equipamento` (VARCHAR(100), Not Null)
* `descricao_problema` (TEXT, Not Null)
* `laudo_tecnico` (TEXT)
* `valor_servico` (DECIMAL(10,2), Default 0.00)
* `status` (ENUM('Aberta', 'Em Análise', 'Aguardando Peça', 'Concluída', 'Cancelada'), Default 'Aberta')
* `data_abertura` (TIMESTAMP, Default CURRENT_TIMESTAMP)
* `data_fechamento` (TIMESTAMP, Null)

---

## 2. Script SQL de Criação (DDL)

Você pode executar o código abaixo diretamente no **MySQL Workbench** ou phpMyAdmin (XAMPP) para criar a estrutura do banco:

```sql
CREATE DATABASE IF NOT EXISTS techos_db;
USE techos_db;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    perfil ENUM('admin', 'tecnico') NOT NULL
);

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_razao_social VARCHAR(150) NOT NULL,
    cpf_cnpj VARCHAR(20) UNIQUE NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    endereco TEXT
);

CREATE TABLE ordens_servico (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    usuario_id INT NOT NULL,
    equipamento VARCHAR(100) NOT NULL,
    descricao_problema TEXT NOT NULL,
    laudo_tecnico TEXT,
    valor_servico DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('Aberta', 'Em Análise', 'Aguardando Peça', 'Concluída', 'Cancelada') DEFAULT 'Aberta',
    data_abertura TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_fechamento TIMESTAMP NULL,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);