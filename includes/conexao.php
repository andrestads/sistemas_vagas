<?php

$host = 'localhost';
$dbname = 'sistema_vagas_db'; 
$user = 'root'; 
$pass = ''; 

try {
   
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {

    die("Erro de Conexão com o Banco de Dados: " . $e->getMessage());
}
?>