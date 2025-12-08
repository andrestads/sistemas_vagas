<?php
session_start();
include '../includes/conexao.php';

if (!isset($_SESSION['user_id']) || $_SESSION['nivel_acesso'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">Ver Site</a>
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
            <h1>👋 Bem-vindo, <?php echo htmlspecialchars($_SESSION['user_nome']); ?>!</h1>
            <p>Gerencie o sistema de vagas de forma eficiente</p>
        </div>

        <!-- CARDS DO DASHBOARD -->
        <div class="row">
            <div class="col-md-4 mb-4 fade-in">
                <a href="categorias.php" class="dashboard-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);">
                    <div style="font-size: 2.5rem; margin-bottom: 1rem;">📁</div>
                    <h3>Gerenciar Categorias</h3>
                    <p>Crie, edite e organize as categorias de vagas</p>
                </a>
            </div>

            <div class="col-md-4 mb-4 fade-in" style="animation-delay: 0.1s;">
                <a href="vagas.php" class="dashboard-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <div style="font-size: 2.5rem; margin-bottom: 1rem;">💼</div>
                    <h3>Gerenciar Vagas</h3>
                    <p>Adicione vagas, ative ou desative publicações</p>
                </a>
            </div>

            <div class="col-md-4 mb-4 fade-in" style="animation-delay: 0.2s;">
                <a href="vagas.php" class="dashboard-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                    <div style="font-size: 2.5rem; margin-bottom: 1rem;">👥</div>
                    <h3>Ver Candidatos</h3>
                    <p>Acesse as vagas e visualize os candidatos inscritos</p>
                </a>
            </div>
        </div>

        <!-- INFORMAÇÕES RÁPIDAS -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card-modern fade-in">
                    <div class="card-header-custom">
                        <h3>📊 Ações Rápidas</h3>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <h5 style="color: var(--text-primary); margin-bottom: 1rem;">Gerenciamento</h5>
                            <ul style="list-style: none; padding: 0;">
                                <li style="margin-bottom: 0.75rem;">
                                    <a href="categorias.php" style="color: var(--primary-color); text-decoration: none; font-weight: 500;">
                                        → Criar nova categoria
                                    </a>
                                </li>
                                <li style="margin-bottom: 0.75rem;">
                                    <a href="vagas.php" style="color: var(--primary-color); text-decoration: none; font-weight: 500;">
                                        → Publicar nova vaga
                                    </a>
                                </li>
                                <li style="margin-bottom: 0.75rem;">
                                    <a href="vagas.php" style="color: var(--primary-color); text-decoration: none; font-weight: 500;">
                                        → Ver todas as vagas
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5 style="color: var(--text-primary); margin-bottom: 1rem;">Sistema</h5>
                            <ul style="list-style: none; padding: 0;">
                                <li style="margin-bottom: 0.75rem;">
                                    <a href="../index.php" style="color: var(--primary-color); text-decoration: none; font-weight: 500;">
                                        → Visualizar site público
                                    </a>
                                </li>
                                <li style="margin-bottom: 0.75rem;">
                                    <span style="color: var(--text-secondary);">
                                        Último acesso: <?php echo date('d/m/Y H:i'); ?>
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>