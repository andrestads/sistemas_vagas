<?php
// Configurações do Banco de Dados
$host = 'localhost';
$dbname = 'sistema_vagas_db'; // Nome do banco que criamos
$user = 'root'; 
$pass = ''; // Geralmente vazia no XAMPP/WAMP

try {
    // Conexão usando PDO (PHP Data Objects)
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    
    // Define o modo de erro para exceções
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    // Interrompe a execução e mostra o erro
    die("Erro de Conexão com o Banco de Dados: " . $e->getMessage());
}
?>