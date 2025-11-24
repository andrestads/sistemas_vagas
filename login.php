<?php
// ATIVAR EXIBIÇÃO DE ERROS (Adicionei para ajudar no debug, pode remover depois)
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// Inclui a conexão com o banco de dados
// No seu login.php, encontre a linha de inclusão e substitua por esta:
include __DIR__ . '/includes/conexao.php';

$erro_login = ''; // Variável para armazenar a mensagem de erro

// Verifica se o formulário foi submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $senha_digitada = $_POST['senha'] ?? '';

    // 1. Prepara a consulta
    $stmt = $pdo->prepare("SELECT id, nome, senha, nivel_acesso FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. Verifica usuário e senha (usa password_verify com a hash do BD)
    if ($usuario && password_verify($senha_digitada, $usuario['senha'])) {
        
        // Login bem-sucedido
        $_SESSION['user_id'] = $usuario['id'];
        $_SESSION['user_nome'] = $usuario['nome'];
        $_SESSION['nivel_acesso'] = $usuario['nivel_acesso'];

        // 3. Redireciona
        if ($usuario['nivel_acesso'] === 'admin') {
            header("Location: admin/dashboard.php");
        } else {
            // Futuramente para Usuário Comum
            header("Location: index.php"); 
        }
        exit();

    } else {
        // Falha no login
        $erro_login = "E-mail ou senha incorretos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Vagas</title>
</head>
<body>
    <h2>Acesso ao Sistema</h2>
    
    <?php if (!empty($erro_login)): ?>
        <p style="color: red; border: 1px solid red; padding: 10px;"><?php echo $erro_login; ?></p>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required><br><br>
        
        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required><br><br>
        
        <button type="submit">Entrar</button>
    </form>
    
    <p>Use: admin@sistema.com / admin123</p>
</body>
</html>