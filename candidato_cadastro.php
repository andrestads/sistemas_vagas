<?php
include 'includes/conexao.php';

$mensagem = '';
$upload_dir = 'uploads_new/';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $linkedin_url = $_POST['linkedin_url'] ?? '';

    $foto_path = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['foto']['tmp_name'];
        $file_name = uniqid() . '_' . basename($_FILES['foto']['name']);
        $dest_path = $upload_dir . $file_name;

        if (move_uploaded_file($file_tmp_path, $dest_path)) {
            $foto_path = $upload_dir . $file_name;
        } else {
            $mensagem = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> Erro ao carregar a foto.</div>";
        }
    }

    if (!empty($nome) && !empty($email) && empty($mensagem)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO candidatos (nome, email, foto_path, linkedin_url) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nome, $email, $foto_path, $linkedin_url]);
            session_start();
            $_SESSION['candidato_email'] = $email;
            $mensagem = "<div class='alert-modern alert-success-modern'><strong>✅ Sucesso!</strong> Cadastro realizado! Você já pode se candidatar às vagas. <a href='index.php' style='color: inherit; font-weight: 600;'>Clique aqui para ver as vagas</a></div>";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                 $mensagem = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> Este e-mail já está cadastrado como candidato.</div>";
            } else {
                 $mensagem = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> " . $e->getMessage() . "</div>";
            }
        }
    } else if (empty($mensagem)) {
         $mensagem = "<div class='alert-modern alert-warning-modern'><strong>⚠️ Atenção:</strong> Nome e E-mail são obrigatórios.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Candidato</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <span>💼</span> Portal de Vagas
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Vagas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Área Administrativa</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="page-header fade-in">
            <h1>📝 Cadastro de Candidato</h1>
            <p>Crie sua conta para se candidatar às vagas disponíveis</p>
        </div>
        
        <?php echo $mensagem; ?>


        <div class="card-modern fade-in" style="max-width: 600px; margin: 0 auto;">
            <div class="card-header-custom">
                <h3>👤 Seus Dados</h3>
            </div>
            
            <form action="candidato_cadastro.php" method="POST" enctype="multipart/form-data">
                <div class="form-group-modern">
                    <label for="nome">Nome Completo: *</label>
                    <input type="text" 
                           id="nome" 
                           name="nome" 
                           class="form-control-modern" 
                           required
                           placeholder="João da Silva">
                </div>
                
                <div class="form-group-modern">
                    <label for="email">E-mail: *</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           class="form-control-modern" 
                           required
                           placeholder="joao@email.com">
                </div>

                <div class="form-group-modern">
                    <label for="linkedin_url">Link do LinkedIn:</label>
                    <input type="url" 
                           id="linkedin_url" 
                           name="linkedin_url" 
                           class="form-control-modern"
                           placeholder="https://www.linkedin.com/in/seu-perfil">
                    <small style="color: var(--text-secondary); font-size: 0.875rem;">
                        Opcional - Ajuda os recrutadores a conhecerem seu perfil
                    </small>
                </div>
                
                <div class="form-group-modern">
                    <label for="foto">Foto de Perfil:</label>
                    <input type="file" 
                           id="foto" 
                           name="foto" 
                           class="form-control-modern" 
                           accept="image/*">
                    <small style="color: var(--text-secondary); font-size: 0.875rem;">
                        Opcional - Formatos aceitos: JPG, PNG (máx. 5MB)
                    </small>
                </div>
                
                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="submit" class="btn-modern btn-success-modern" style="flex: 1;">
                        ✓ Criar Minha Conta
                    </button>
                    <a href="index.php" class="btn-modern btn-outline-modern">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>


        <div class="card-modern fade-in" style="max-width: 600px; margin: 2rem auto 0; animation-delay: 0.1s;">
            <h4 style="color: var(--text-primary); margin-bottom: 1rem;">ℹ️ Por que me cadastrar?</h4>
            <ul style="color: var(--text-secondary); line-height: 1.8;">
                <li>Candidate-se rapidamente às vagas que te interessam</li>
                <li>Seu perfil fica salvo para futuras candidaturas</li>
                <li>Empresas podem visualizar seus dados e LinkedIn</li>
                <li>Receba atualizações sobre novas vagas (em breve)</li>
            </ul>
        </div>


        <div style="text-align: center; margin-top: 2rem;">
            <p style="color: var(--text-secondary);">
                Já tem cadastro? 
                <a href="index.php" style="color: var(--primary-color); font-weight: 600; text-decoration: none;">
                    Ver vagas disponíveis
                </a>
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>