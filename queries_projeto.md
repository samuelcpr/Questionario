# Queries do Projeto Questionário

## Criação do Banco de Dados

``` sql
CREATE DATABASE IF NOT EXISTS banco_questionario;
USE banco_questionario;
```

## Tabela: disciplinas

``` sql
CREATE TABLE disciplinas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL
);
```

## Tabela: perguntas

``` sql
CREATE TABLE perguntas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    disciplina_id INT,
    pergunta TEXT NOT NULL,
    resumo TEXT,
    FOREIGN KEY (disciplina_id) REFERENCES disciplinas(id) ON DELETE CASCADE
);
```

## Tabela: alternativas

``` sql
CREATE TABLE alternativas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pergunta_id INT,
    texto VARCHAR(255) NOT NULL,
    correta BOOLEAN DEFAULT 0,
    FOREIGN KEY (pergunta_id) REFERENCES perguntas(id) ON DELETE CASCADE
);
```

## Inserindo uma disciplina

``` sql
INSERT INTO disciplinas (nome) VALUES ('Fundamentos da Computação');
```

## Inserindo uma pergunta

``` sql
INSERT INTO perguntas (disciplina_id, pergunta, resumo) VALUES 
(1, 'Qual é a função da ULA (Unidade Lógica e Aritmética)?', 'Executa operações matemáticas e lógicas no processador.');
```

## Inserindo alternativas para a pergunta

``` sql
INSERT INTO alternativas (pergunta_id, texto, correta) VALUES
(1, 'Controlar o fluxo de dados na memória', 0),
(1, 'Executar operações matemáticas e lógicas', 1),
(1, 'Gerenciar dispositivos de entrada e saída', 0),
(1, 'Armazenar instruções do processador', 0);
```
