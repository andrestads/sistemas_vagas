<?php
session_start();
include '../includes/conexao.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['nivel_acesso'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$mensagem = '';
$upload_dir = '../uploads_new/';

if (isset($_GET['mudar_status_id'])) {
    $id_vaga = $_GET['mudar_status_id'];
    $novo_status = $_GET['status'] == 'ativar' ? 1 : 0;
    
    try {
        $stmt = $pdo->prepare("UPDATE vagas SET ativa = ? WHERE id = ?");
        $stmt->execute([$novo_status, $id_vaga]);
        $acao = ($novo_status == 1) ? 'ativada' : 'desabilitada';
        $mensagem = "<div class='alert-modern alert-success-modern'><strong>✅ Sucesso!</strong> Vaga {$id_vaga} {$acao} com sucesso!</div>";
        header("Location: vagas.php");
        exit();
    } catch (PDOException $e) {
        $mensagem = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> " . $e->getMessage() . "</div>";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['acao']) && $_POST['acao'] == 'cadastrar_vaga') {
    
    $titulo = $_POST['titulo'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $id_categoria = $_POST['id_categoria'] ?? '';
    $contato = $_POST['contato'] ?? '';

    $imagem_path = null;
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['imagem']['tmp_name'];
        $file_name = uniqid() . '_' . basename($_FILES['imagem']['name']); 
        $dest_path = $upload_dir . $file_name;

        if (move_uploaded_file($file_tmp_path, $dest_path)) {
            $imagem_path = 'uploads_new/' . $file_name;
        } else {
            $mensagem = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> Erro ao mover o arquivo de imagem. Verifique as permissões da pasta 'uploads_new'.</div>";
        }
    }

    if (!empty($titulo) && !empty($descricao) && !empty($id_categoria) && empty($mensagem)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO vagas (titulo, descricao, id_categoria, contato, imagem_path, ativa) 
                                   VALUES (?, ?, ?, ?, ?, 1)");
            $stmt->execute([$titulo, $descricao, $id_categoria, $contato, $imagem_path]);
            $mensagem = "<div class='alert-modern alert-success-modern'><strong>✅ Sucesso!</strong> Vaga '{$titulo}' cadastrada com sucesso!</div>";
        } catch (PDOException $e) {
            $mensagem = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> " . $e->getMessage() . "</div>";
        }
    } else if (empty($mensagem)) {
         $mensagem = "<div class='alert-modern alert-warning-modern'><strong>⚠️ Atenção:</strong> Por favor, preencha todos os campos obrigatórios (Título, Descrição e Categoria).</div>";
    }
}

$categorias = [];
try {
    $stmt = $pdo->query("SELECT id, nome FROM categorias ORDER BY nome ASC");
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $mensagem .= "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> " . $e->getMessage() . "</div>";
}

$vagas = [];
try {
    $stmt = $pdo->query("SELECT v.id, v.titulo, v.ativa, c.nome AS categoria_nome 
                         FROM vagas v 
                         JOIN categorias c ON v.id_categoria = c.id
                         ORDER BY v.data_criacao DESC");
    $vagas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $mensagem .= "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> " . $e->getMessage() . "</div>";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Vagas</title>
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
                        <a class="nav-link" href="../logout.php">Sair</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="page-header fade-in">
            <h1>💼 Gerenciamento de Vagas</h1>
            <p>Crie e gerencie as oportunidades de emprego</p>
        </div>
        
        <?php echo $mensagem; ?>
        
        <?php if (count($categorias) == 0): ?>
            <div class="alert-modern alert-warning-modern fade-in">
                <strong>⚠️ Atenção:</strong> Você precisa cadastrar categorias antes de criar uma vaga. 
                <a href="categorias.php" style="color: inherit; font-weight: 600;">Clique aqui para ir para as categorias.</a>
            </div>
        <?php else: ?>
        
        <div class="card-modern fade-in">
            <div class="card-header-custom">
                <h3>➕ Cadastrar Nova Vaga</h3>
            </div>
            
            <form action="vagas.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="acao" value="cadastrar_vaga">
                
                <div class="form-group-modern">
                    <label for="titulo">Título da Vaga: *</label>
                    <input type="text" id="titulo" name="titulo" class="form-control-modern" required placeholder="Ex: Desenvolvedor Full Stack">
                </div>

                <div class="form-group-modern">
                    <label for="descricao">Descrição: *</label>
                    <textarea id="descricao" name="descricao" class="form-control-modern" rows="6" required placeholder="Descreva a vaga, requisitos, benefícios..."></textarea>
                </div>
                
                <div class="form-group-modern">
                    <label for="id_categoria">Categoria: *</label>
                    <select id="id_categoria" name="id_categoria" class="form-control-modern" required>
                        <option value="">Selecione uma categoria</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat['id']); ?>">
                                <?php echo htmlspecialchars($cat['nome']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group-modern">
                    <label for="contato">Contato/E-mail de Referência:</label>
                    <input type="text" id="contato" name="contato" class="form-control-modern" placeholder="contato@empresa.com">
                </div>
                
                <div class="form-group-modern">
                    <label for="imagem">Imagem (Logo da Empresa):</label>
                    <input type="file" id="imagem" name="imagem" class="form-control-modern" accept="image/*">
                    <small style="color: var(--text-secondary); font-size: 0.875rem;">
                        Formatos aceitos: JPG, PNG (máx. 5MB)
                    </small>
                </div>
                
                <button type="submit" class="btn-modern btn-success-modern">
                    ✓ Cadastrar Vaga
                </button>
            </form>
        </div>
        
        <?php endif; ?>
        
        <div class="card-modern fade-in" style="animation-delay: 0.1s;">
            <div class="card-header-custom">
                <h3>📋 Vagas Cadastradas</h3>
                <span class="badge-modern badge-info"><?php echo count($vagas); ?> vagas</span>
            </div>
            
            <?php if (count($vagas) > 0): ?>
                <div class="table-modern">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Categoria</th>
                                <th>Status</th>
                                <th style="text-align: right;">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($vagas as $vaga): ?>
                                <tr>
                                    <td><strong>#<?php echo htmlspecialchars($vaga['id']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($vaga['titulo']); ?></td>
                                    <td><span class="badge-modern badge-info"><?php echo htmlspecialchars($vaga['categoria_nome']); ?></span></td>
                                    <td>
                                        <?php if ($vaga['ativa']): ?>
                                            <span class="badge-modern badge-success">✓ Ativa</span>
                                        <?php else: ?>
                                            <span class="badge-modern badge-danger">✗ Desabilitada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align: right;">
                                        <?php if ($vaga['ativa']): ?>
                                            <a href="vagas.php?mudar_status_id=<?php echo $vaga['id']; ?>&status=desativar"
                                               onclick="return confirm('Desabilitar esta vaga?');"
                                               class="btn-modern btn-danger-modern" style="padding: 0.5rem 1rem; font-size: 0.8rem;">
                                                🔴 Desabilitar
                                            </a>
                                        <?php else: ?>
                                            <a href="vagas.php?mudar_status_id=<?php echo $vaga['id']; ?>&status=ativar"
                                               onclick="return confirm('Ativar esta vaga?');"
                                               class="btn-modern btn-success-modern" style="padding: 0.5rem 1rem; font-size: 0.8rem;">
                                                🟢 Ativar
                                            </a>
                                        <?php endif; ?>
                                        <a href="inscritos.php?vaga_id=<?php echo $vaga['id']; ?>" 
                                           class="btn-modern btn-secondary-modern" style="padding: 0.5rem 1rem; font-size: 0.8rem;">
                                            👥 Ver Inscritos
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="text-align: center; color: var(--text-secondary); padding: 2rem; margin: 0;">
                    😔 Nenhuma vaga cadastrada ainda.
                </p>
            <?php endif; ?>
        </div>

        <div style="margin-top: 2rem; display: flex; gap: 1rem;">
            <a href="dashboard.php" class="btn-modern btn-outline-modern">
                ← Voltar para Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>