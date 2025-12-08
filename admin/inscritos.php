<?php
session_start();
include '../includes/conexao.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['nivel_acesso'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$mensagem = '';
$id_vaga = $_GET['vaga_id'] ?? null;
$id_vaga = filter_var($id_vaga, FILTER_VALIDATE_INT);
$inscritos = [];
$titulo_vaga = 'Vaga Não Encontrada';

if ($id_vaga) {
    try {
        $stmt_vaga = $pdo->prepare("SELECT titulo FROM vagas WHERE id = ?");
        $stmt_vaga->execute([$id_vaga]);
        $vaga = $stmt_vaga->fetch(PDO::FETCH_ASSOC);

        if ($vaga) {
            $titulo_vaga = htmlspecialchars($vaga['titulo']);

            $sql = "SELECT c.nome, c.email, c.foto_path, c.linkedin_url, ca.data_candidatura 
                    FROM candidaturas ca
                    JOIN candidatos c ON ca.id_candidato = c.id
                    WHERE ca.id_vaga = ?
                    ORDER BY ca.data_candidatura DESC";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_vaga]);
            $inscritos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        } else {
            $mensagem = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> Vaga com ID {$id_vaga} não existe.</div>";
        }

    } catch (PDOException $e) {
        $mensagem = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> " . $e->getMessage() . "</div>";
    }
} else {
    $mensagem = "<div class='alert-modern alert-danger-modern'><strong>❌ Erro:</strong> ID da vaga não fornecido.</div>";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscritos em <?php echo $titulo_vaga; ?></title>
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
            <h1>👥 Candidatos Inscritos</h1>
            <p>Vaga: <strong><?php echo $titulo_vaga; ?></strong></p>
        </div>
        
        <?php echo $mensagem; ?>

        <?php if ($id_vaga && empty($mensagem)): ?>
            <?php if (count($inscritos) > 0): ?>
                <div class="card-modern fade-in">
                    <div class="card-header-custom">
                        <h3>📊 Total de Candidatos</h3>
                        <span class="badge-modern badge-success"><?php echo count($inscritos); ?> candidatos</span>
                    </div>
                    
                    <div class="table-modern">
                        <table>
                            <thead>
                                <tr>
                                    <th>Foto</th>
                                    <th>Nome</th>
                                    <th>E-mail</th>
                                    <th>LinkedIn</th>
                                    <th>Data Candidatura</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($inscritos as $candidato): ?>
                                    <tr>
                                        <td>
                                            <?php if ($candidato['foto_path']): ?>
                                                <img src="../<?php echo htmlspecialchars($candidato['foto_path']); ?>" 
                                                     alt="Foto" 
                                                     style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid var(--border-color);">
                                            <?php else: ?>
                                                <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-color) 0%, #1d4ed8 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                                                    <?php echo strtoupper(substr($candidato['nome'], 0, 1)); ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><strong><?php echo htmlspecialchars($candidato['nome']); ?></strong></td>
                                        <td>
                                            <a href="mailto:<?php echo htmlspecialchars($candidato['email']); ?>" 
                                               style="color: var(--primary-color); text-decoration: none;">
                                                <?php echo htmlspecialchars($candidato['email']); ?>
                                            </a>
                                        </td>
                                        <td>
                                            <?php if ($candidato['linkedin_url']): ?>
                                                <a href="<?php echo htmlspecialchars($candidato['linkedin_url']); ?>" 
                                                   target="_blank" 
                                                   class="btn-modern btn-secondary-modern" 
                                                   style="padding: 0.4rem 0.8rem; font-size: 0.75rem;">
                                                    🔗 Ver Perfil
                                                </a>
                                            <?php else: ?>
                                                <span style="color: var(--text-secondary); font-size: 0.875rem;">Não Informado</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span style="color: var(--text-secondary);">
                                                📅 <?php echo date('d/m/Y', strtotime($candidato['data_candidatura'])); ?>
                                                <br>
                                                <small>⏰ <?php echo date('H:i', strtotime($candidato['data_candidatura'])); ?></small>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-modern fade-in" style="animation-delay: 0.1s;">
                    <h4 style="color: var(--text-primary); margin-bottom: 1rem;">💡 Dicas para seleção:</h4>
                    <ul style="color: var(--text-secondary); line-height: 1.8; margin: 0;">
                        <li>Clique no e-mail para enviar uma mensagem diretamente ao candidato</li>
                        <li>Acesse o LinkedIn para ver a experiência profissional completa</li>
                        <li>Organize os candidatos por data de inscrição para priorizar</li>
                        <li>Entre em contato rapidamente com os candidatos mais promissores</li>
                    </ul>
                </div>
            <?php else: ?>
                <div class="card-modern fade-in">
                    <div style="text-align: center; padding: 3rem;">
                        <div style="font-size: 4rem; margin-bottom: 1rem;">😔</div>
                        <h3 style="color: var(--text-primary); margin-bottom: 0.5rem;">Nenhuma candidatura ainda</h3>
                        <p style="color: var(--text-secondary); margin: 0;">
                            Esta vaga ainda não recebeu candidaturas. Continue divulgando!
                        </p>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div style="margin-top: 2rem; display: flex; gap: 1rem;">
            <a href="vagas.php" class="btn-modern btn-outline-modern">
                ← Voltar para Vagas
            </a>
            <a href="dashboard.php" class="btn-modern btn-outline-modern">
                🏠 Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>