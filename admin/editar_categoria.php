<?php
session_start();
include '../includes/conexao.php';

if (!isset($_SESSION['user_id']) || $_SESSION['nivel_acesso'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$mensagem = '';
$categoria_atual = null;
$id_categoria = $_REQUEST['id'] ?? null;


if ($id_categoria) {
    $stmt = $pdo->prepare("SELECT id, nome FROM categorias WHERE id = ?");
    $stmt->execute([$id_categoria]);
    $categoria_atual = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$categoria_atual) {
        $mensagem = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> Categoria não encontrada.</div>";
        $id_categoria = null;
    }
}

// ATUALIZAÇÃO (UPDATE)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id']) && isset($_POST['nome'])) {
    $id_para_atualizar = $_POST['id'];
    $novo_nome = trim($_POST['nome']);

    if (!empty($novo_nome)) {
        try {
            $stmt = $pdo->prepare("UPDATE categorias SET nome = ? WHERE id = ?");
            $stmt->execute([$novo_nome, $id_para_atualizar]);
            $mensagem = "<div class='alert-modern alert-success-modern'><strong>✅ Sucesso!</strong> Categoria atualizada para '{$novo_nome}' com sucesso!</div>";
            
            // Recarrega os dados
            $stmt = $pdo->prepare("SELECT id, nome FROM categorias WHERE id = ?");
            $stmt->execute([$id_para_atualizar]);
            $categoria_atual = $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
             if ($e->getCode() == 23000) {
                 $mensagem = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> A categoria '{$novo_nome}' já existe.</div>";
            } else {
                 $mensagem = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> " . $e->getMessage() . "</div>";
            }
        }
    } else {
        $mensagem = "<div class='alert-modern alert-warning-modern'><strong>⚠️ Atenção:</strong> O nome da categoria não pode ser vazio.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Categoria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <span>🔐</span> Painel Administrativo
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categorias.php">Categorias</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="vagas.php">Vagas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">Sair</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="page-header fade-in">
            <h1>✏️ Editar Categoria</h1>
            <p>Atualize as informações da categoria</p>
        </div>
        
        <?php echo $mensagem; ?>

        <?php if ($categoria_atual): ?>
            <div class="card-modern fade-in" style="max-width: 600px; margin: 0 auto;">
                <div class="card-header-custom">
                    <h3>📝 Dados da Categoria</h3>
                    <span class="badge-modern badge-info">ID: #<?php echo htmlspecialchars($categoria_atual['id']); ?></span>
                </div>
                
                <form action="editar_categoria.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($categoria_atual['id']); ?>">
                    
                    <div class="form-group-modern">
                        <label for="nome">Nome da Categoria:</label>
                        <input type="text" 
                               id="nome" 
                               name="nome" 
                               class="form-control-modern"
                               value="<?php echo htmlspecialchars($categoria_atual['nome']); ?>" 
                               required
                               placeholder="Ex: Tecnologia, Marketing...">
                    </div>
                    
                    <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                        <button type="submit" class="btn-modern btn-success-modern" style="flex: 1;">
                            ✓ Salvar Alterações
                        </button>
                        <a href="categorias.php" class="btn-modern btn-secondary-modern">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        <?php elseif ($id_categoria): ?>
            <div class="card-modern">
                <p style="text-align: center; color: var(--text-secondary); margin: 0;">
                    😔 Categoria com ID <?php echo htmlspecialchars($id_categoria); ?> não pode ser carregada para edição.
                </p>
            </div>
        <?php endif; ?>

        <?php if ($categoria_atual): ?>
        <div class="card-modern fade-in" style="max-width: 600px; margin: 2rem auto 0; animation-delay: 0.1s;">
            <h4 style="color: var(--text-primary); margin-bottom: 1rem;">💡 Dicas:</h4>
            <ul style="color: var(--text-secondary); line-height: 1.8; margin: 0;">
                <li>Use nomes descritivos e claros para as categorias</li>
                <li>Evite criar categorias muito específicas</li>
                <li>Mantenha um padrão de nomenclatura consistente</li>
            </ul>
        </div>
        <?php endif; ?>

        <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: center;">
            <a href="categorias.php" class="btn-modern btn-outline-modern">
                ← Voltar para Categorias
            </a>
            <a href="dashboard.php" class="btn-modern btn-outline-modern">
                🏠 Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>