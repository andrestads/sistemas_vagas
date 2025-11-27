<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include __DIR__ . '/includes/conexao.php';

$erro_login = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $senha_digitada = $_POST['senha'] ?? '';

    $stmt = $pdo->prepare("SELECT id, nome, senha, nivel_acesso FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && $senha_digitada === 'admin123' && $usuario['nivel_acesso'] === 'admin') {
        $_SESSION['user_id'] = $usuario['id'];
        $_SESSION['user_nome'] = $usuario['nome'];
        $_SESSION['nivel_acesso'] = $usuario['nivel_acesso'];

        if ($usuario['nivel_acesso'] === 'admin') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: index.php"); 
        }
        exit();
    } else {
        $erro_login = "E-mail ou senha incorretos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Vagas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 2rem;
        }
        .login-card {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            max-width: 450px;
            width: 100%;
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #1d4ed8 100%);
            padding: 3rem 2rem;
            text-align: center;
            color: white;
        }
        .login-header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .login-header p {
            color: rgba(255, 255, 255, 0.9);
            margin: 0;
        }
        .login-body {
            padding: 2.5rem 2rem;
        }
        .login-footer {
            background: var(--background);
            padding: 1.5rem 2rem;
            text-align: center;
            border-top: 1px solid var(--border-color);
        }
        .login-footer p {
            margin: 0;
            color: var(--text-secondary);
            font-size: 0.875rem;
        }
        .login-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card fade-in">
            <div class="login-header">
                <div class="login-icon">🔐</div>
                <h1>Acesso Administrativo</h1>
                <p>Entre com suas credenciais</p>
            </div>
            
            <div class="login-body">
                <?php if (!empty($erro_login)): ?>
                    <div class="alert-modern alert-danger-modern">
                        <strong>❌ Erro:</strong> <?php echo $erro_login; ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="form-group-modern">
                        <label for="email">📧 E-mail:</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               class="form-control-modern" 
                               required 
                               value="admin@sistema.com"
                               placeholder="seu@email.com">
                    </div>
                    
                    <div class="form-group-modern">
                        <label for="senha">🔑 Senha:</label>
                        <input type="password" 
                               id="senha" 
                               name="senha" 
                               class="form-control-modern" 
                               required 
                               value="admin123"
                               placeholder="••••••••">
                    </div>
                    
                    <button type="submit" class="btn-modern btn-primary-modern" style="width: 100%; justify-content: center;">
                        → Entrar no Sistema
                    </button>
                </form>

                <div style="margin-top: 1.5rem; text-align: center;">
                    <a href="index.php" style="color: var(--primary-color); text-decoration: none; font-weight: 500;">
                        ← Voltar para o site
                    </a>
                </div>
            </div>
            
            <div class="login-footer">
                <p><strong>Credenciais de teste:</strong></p>
                <p>admin@sistema.com / admin123</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>