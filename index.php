<?php
session_start();
include 'includes/conexao.php';


$filtro_categoria_id = $_GET['cat'] ?? null;
$filtro_categoria_id = filter_var($filtro_categoria_id, FILTER_VALIDATE_INT);

$mensagem_candidatura = '';


if (isset($_GET['candidatar_id'])) {
    $candidato_email = $_SESSION['candidato_email'] ?? null; 
    $id_vaga = filter_var($_GET['candidatar_id'], FILTER_VALIDATE_INT);

    if (empty($candidato_email) || $id_vaga === false) {
        $mensagem_candidatura = "<div class='alert-modern alert-warning-modern'><strong>⚠️ Atenção:</strong> Você deve se cadastrar/logar como candidato para se candidatar à vaga.</div>";
    } else {
        try {
            $stmt_cand = $pdo->prepare("SELECT id FROM candidatos WHERE email = ?");
            $stmt_cand->execute([$candidato_email]);
            $candidato = $stmt_cand->fetch(PDO::FETCH_ASSOC);

            if ($candidato) {
                $id_candidato = $candidato['id'];
                $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM candidaturas WHERE id_vaga = ? AND id_candidato = ?");
                $stmt_check->execute([$id_vaga, $id_candidato]);

                if ($stmt_check->fetchColumn() > 0) {
                    $mensagem_candidatura = "<div class='alert-modern alert-warning-modern'><strong>📌 Info:</strong> Você já se candidatou a esta vaga!</div>";
                } else {
                    $stmt = $pdo->prepare("INSERT INTO candidaturas (id_vaga, id_candidato) VALUES (?, ?)");
                    $stmt->execute([$id_vaga, $id_candidato]);
                    $mensagem_candidatura = "<div class='alert-modern alert-success-modern'><strong>✅ Sucesso!</strong> Candidatura realizada com sucesso!</div>";
                }
            } else {
                 $mensagem_candidatura = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> Candidato não encontrado.</div>";
            }
        } catch (PDOException $e) {
            $mensagem_candidatura = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> " . $e->getMessage() . "</div>";
        }
    }
}

$categorias = [];
try {
    $stmt = $pdo->query("SELECT id, nome FROM categorias ORDER BY nome ASC");
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    
}



$vagas = [];
$sql = "SELECT v.*, c.nome AS categoria_nome 
        FROM vagas v 
        JOIN categorias c ON v.id_categoria = c.id
        WHERE v.ativa = 1";

$params = [];
if ($filtro_categoria_id) {
    $sql .= " AND v.id_categoria = ?";
    $params[] = $filtro_categoria_id;
}

$sql .= " ORDER BY v.data_criacao DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $vagas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $mensagem_candidatura = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> " . $e->getMessage() . "</div>";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ofertas de Vagas de Emprego</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
   
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <span>💼</span> Portal de Vagas
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Vagas</a>
                    </li>
                    <?php if (!isset($_SESSION['candidato_email'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="candidato_cadastro.php">Cadastre-se</a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Área Administrativa</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-container">
       
        <div class="page-header fade-in">
            <h1>🎯 Oportunidades de Emprego</h1>
            <p>Encontre a vaga ideal para sua carreira</p>
        </div>

        
        <?php echo $mensagem_candidatura; ?>

        
        <?php if (isset($_SESSION['candidato_email'])): ?>
            <div class="user-session fade-in">
                <span>👤 Logado como: <strong><?php echo htmlspecialchars($_SESSION['candidato_email']); ?></strong></span>
                <a href="logout_candidato.php">Sair</a>
            </div>
        <?php else: ?>
            <div class="alert-modern alert-info-modern fade-in">
                <strong>ℹ️ Dica:</strong> Ainda não é candidato? 
                <a href="candidato_cadastro.php" style="color: inherit; font-weight: 600;">Cadastre-se aqui</a>
            </div>
        <?php endif; ?>
        
        <!-- FILTRO -->
        <div class="filter-section fade-in">
            <form action="index.php" method="GET">
                <div class="form-group-modern">
                    <label for="cat">🔍 Filtrar por Categoria:</label>
                    <select id="cat" name="cat" class="form-control-modern" onchange="this.form.submit()">
                        <option value="">Todas as Categorias</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat['id']); ?>"
                                <?php echo ($filtro_categoria_id == $cat['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['nome']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
        </div>

        
        <?php if (count($vagas) > 0): ?>
            <?php foreach ($vagas as $vaga): ?>
                <div class="vaga-card fade-in">
                    <div class="vaga-header">
                        <div style="flex: 1;">
                            <h2 class="vaga-title"><?php echo htmlspecialchars($vaga['titulo']); ?></h2>
                            <span class="badge-modern badge-info"><?php echo htmlspecialchars($vaga['categoria_nome']); ?></span>
                        </div>
                        <?php if ($vaga['imagem_path']): ?>
                            <img src="<?php echo htmlspecialchars($vaga['imagem_path']); ?>" alt="Logo" class="vaga-logo">
                        <?php endif; ?>
                    </div>
                    
                    <p class="vaga-description"><?php echo nl2br(htmlspecialchars($vaga['descricao'])); ?></p>
                    
                    <div class="vaga-footer">
                        <div>
                            <small style="color: var(--text-secondary);">
                                📧 Contato: <strong><?php echo htmlspecialchars($vaga['contato']); ?></strong>
                            </small>
                        </div>
                        
                        <?php if (isset($_SESSION['candidato_email'])): ?>
                            <a href="index.php?candidatar_id=<?php echo htmlspecialchars($vaga['id']); ?>" 
                               onclick="return confirm('Deseja realmente se candidatar a esta vaga?');"
                               class="btn-modern btn-success-modern">
                               ✓ Candidatar-se
                            </a>
                        <?php else: ?>
                            <a href="candidato_cadastro.php" class="btn-modern btn-primary-modern">
                                Cadastre-se para se candidatar
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card-modern">
                <p style="text-align: center; color: var(--text-secondary); margin: 0;">
                    😔 Nenhuma vaga ativa encontrada na categoria selecionada.
                </p>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>