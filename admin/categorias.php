<?php
session_start();
include '../includes/conexao.php';

if (!isset($_SESSION['user_id']) || $_SESSION['nivel_acesso'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$mensagem = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['acao']) && $_POST['acao'] == 'cadastrar') {
    $nome_categoria = trim($_POST['nome']);

    if (!empty($nome_categoria)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO categorias (nome) VALUES (?)");
            $stmt->execute([$nome_categoria]);
            $mensagem = "<div class='alert-modern alert-success-modern'><strong>✅ Sucesso!</strong> Categoria '{$nome_categoria}' cadastrada com sucesso!</div>";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                 $mensagem = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> A categoria '{$nome_categoria}' já existe.</div>";
            } else {
                 $mensagem = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> " . $e->getMessage() . "</div>";
            }
        }
    } else {
        $mensagem = "<div class='alert-modern alert-warning-modern'><strong>⚠️ Atenção:</strong> O nome da categoria não pode ser vazio.</div>";
    }
}

// EXCLUSÃO DE CATEGORIA
if (isset($_GET['excluir_id'])) {
    $id_excluir = $_GET['excluir_id'];
    try {
        $stmt_vagas = $pdo->prepare("SELECT COUNT(*) FROM vagas WHERE id_categoria = ?");
        $stmt_vagas->execute([$id_excluir]);
        if ($stmt_vagas->fetchColumn() > 0) {
            $mensagem = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> Não é possível excluir a categoria. Há vagas cadastradas nela.</div>";
        } else {
            $stmt = $pdo->prepare("DELETE FROM categorias WHERE id = ?");
            $stmt->execute([$id_excluir]);
            $mensagem = "<div class='alert-modern alert-success-modern'><strong>✅ Sucesso!</strong> Categoria excluída com sucesso!</div>";
        }
    } catch (PDOException $e) {
        $mensagem = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> " . $e->getMessage() . "</div>";
    }
}

// BUSCAR TODAS AS CATEGORIAS
$categorias = [];
try {
    $stmt = $pdo->query("SELECT id, nome FROM categorias ORDER BY nome ASC");
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $mensagem = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> " . $e->getMessage() . "</div>";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Categorias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <span>🔐</span> Painel Administrativo
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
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
        <!-- HEADER -->
        <div class="page-header fade-in">
            <h1>📁 Gerenciamento de Categorias</h1>
            <p>Organize as categorias das vagas de emprego</p>
        </div>
        
        <?php echo $mensagem; ?>

        <!-- FORMULÁRIO DE CADASTRO -->
        <div class="card-modern fade-in">
            <div class="card-header-custom">
                <h3>➕ Cadastrar Nova Categoria</h3>
            </div>
            <form action="categorias.php" method="POST">
                <input type="hidden" name="acao" value="cadastrar">
                <div class="form-group-modern">
                    <label for="nome">Nome da Categoria:</label>
                    <input type="text" id="nome" name="nome" class="form-control-modern" required placeholder="Ex: Tecnologia, Marketing, Vendas...">
                </div>
                <button type="submit" class="btn-modern btn-primary-modern">
                    ✓ Cadastrar Categoria
                </button>
            </form>
        </div>
        <div class="card-modern fade-in" style="animation-delay: 0.1s;">
            <div class="card-header-custom">
                <h3>📋 Categorias Existentes</h3>
                <span class="badge-modern badge-info"><?php echo count($categorias); ?> categorias</span>
            </div>
            
            <?php if (count($categorias) > 0): ?>
                <div class="table-modern">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th style="text-align: right;">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categorias as $cat): ?>
                                <tr>
                                    <td><strong>#<?php echo htmlspecialchars($cat['id']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($cat['nome']); ?></td>
                                    <td style="text-align: right;">
                                        <a href="editar_categoria.php?id=<?php echo $cat['id']; ?>" 
                                           class="btn-modern btn-secondary-modern" 
                                           style="padding: 0.5rem 1rem; font-size: 0.8rem;">
                                            ✏️ Editar
                                        </a>
                                        <a href="categorias.php?excluir_id=<?php echo $cat['id']; ?>" 
                                           onclick="return confirm('Tem certeza que deseja excluir esta categoria?');"
                                           class="btn-modern btn-danger-modern" 
                                           style="padding: 0.5rem 1rem; font-size: 0.8rem;">
                                            🗑️ Excluir
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="text-align: center; color: var(--text-secondary); padding: 2rem;">
                    😔 Nenhuma categoria cadastrada ainda.
                </p>
            <?php endif; ?>
        </div>

        <!-- BOTÕES DE NAVEGAÇÃO -->
        <div style="margin-top: 2rem; display: flex; gap: 1rem;">
            <a href="dashboard.php" class="btn-modern btn-outline-modern">
                ← Voltar para Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>