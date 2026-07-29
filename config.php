<?php
// ARQUIVO: config.php

// Variáveis de Conexão com o Banco de Dados
$servidor = 'localhost';          // Geralmente 'localhost' em ambientes XAMPP/WAMP
$usuario = 'root';                // Seu usuário padrão do MySQL (mude se for ambiente de produção)
$senha = '';                      // Sua senha do MySQL (geralmente vazia no XAMPP/WAMP)
$banco = 'livraria_online';       // O nome do seu banco de dados CORRIGIDO

try {
    // Cria uma nova instância de PDO para conexão
    // O charset=utf8mb4 é recomendado para suportar todos os caracteres, incluindo emojis
    $conn = new PDO("mysql:host=$servidor;dbname=$banco;charset=utf8mb4", $usuario, $senha);

    // Define o modo de erro para EXCEPTIONs
    // Isso faz com que erros de SQL sejam lançados como exceções PHP, facilitando o tratamento
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Define o modo de obtenção padrão como objeto (PDO::FETCH_OBJ)
    // Isso torna mais fácil acessar os dados como $registro->nome
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
} catch (PDOException $e) {
    // Em caso de erro na conexão, interrompe o script e exibe a mensagem de erro
    die("❌ ERRO FATAL: Falha na conexão com o banco de dados ($banco). Verifique o config.php e o MySQL. Detalhe: " . $e->getMessage());
}
// Se a conexão for bem-sucedida, a variável $conn está disponível para os outros arquivos PHP.
