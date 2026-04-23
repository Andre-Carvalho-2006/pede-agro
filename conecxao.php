<?php

define('DB_HOST', '127.0.0.1'); 
define('DB_NAME', 'pede-usuarios'); // Nome do  banco de dados 
define('DB_USER', 'root');     // usuário do banco de dados
define('DB_PASS', '');         // senha do banco de dados

try {
    // Cria uma nova instância de PDO para a conexão
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
        DB_USER,
        DB_PASS,
        
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Lança exceções em caso de erro
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Retorna resultados como array associativo
            PDO::ATTR_EMULATE_PREPARES => false, // Desativa a emulação de prepared statements (melhor segurança)
        ]
    );

} catch (PDOException $e) {
    die("Erro de Conexão com o Banco de Dados: " . $e->getMessage());
}
?>