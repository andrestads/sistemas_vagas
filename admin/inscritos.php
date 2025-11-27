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
            $mensagem = "<p style='color: red;'>Vaga com ID {$id_vaga} não existe.</p>";
        }

    } catch (PDOException $e) {
        $mensagem = "<p style='color: red;'>Erro ao carregar inscritos: " . $e->getMessage() . "</p>";
    }
} else {
    $mensagem = "<p style='color: red;'>ID da vaga não fornecido.</p>";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscritos em <?php echo $titulo_vaga; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Inscritos na Vaga: <?php echo $titulo_vaga; ?></h2>
    
    <?php echo $mensagem; ?>

    <?php if ($id_vaga && empty($mensagem)): ?>
        <?php if (count($inscritos) > 0): ?>
            <p>Total de Candidatos: **<?php echo count($inscritos); ?>**</p>
            
            <table border="1" cellpadding="10" cellspacing="0">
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
                                         alt="Foto" style="max-width: 50px; max-height: 50px;">
                                <?php else: ?>
                                    Sem Foto
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($candidato['nome']); ?></td>
                            <td><?php echo htmlspecialchars($candidato['email']); ?></td>
                            <td>
                                <?php if ($candidato['linkedin_url']): ?>
                                    <a href="<?php echo htmlspecialchars($candidato['linkedin_url']); ?>" target="_blank">Ver Perfil</a>
                                <?php else: ?>
                                    Não Informado
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($candidato['data_candidatura'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Nenhum candidato se inscreveu nesta vaga ainda.</p>
        <?php endif; ?>
    <?php endif; ?>

    <p><a href="vagas.php">Voltar para Gerenciar Vagas</a></p>
    <p><a href="dashboard.php">Voltar para Dashboard</a></p>
</body>
</html>