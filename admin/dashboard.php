<?php
session_start();
// Verifica se está logado E se é administrador
if (!isset($_SESSION['user_id']) || $_SESSION['nivel_acesso'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
</head>
<body>
    <h2>Bem-vindo, Administrador <?php echo htmlspecialchars($_SESSION['user_nome']); ?>!</h2>
    <p>O que você deseja gerenciar hoje?</p>
    
    <ul>
        <li><a href="categorias.php">Gerenciar Categorias (Criar e Gerenciar)</a></li>
        <li><a href="vagas.php">Gerenciar Vagas (Criar, Desabilitar/Ativar)</a></li>
        <li>Visualizar Inscritos das Vagas</li>
    </ul>

    <p><a href="../logout.php">Sair (Logout)</a></p>
</body>
</html>