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
        $mensagem = "<p style='color: green;'>Vaga {$id_vaga} {$acao} com sucesso!</p>";
        // Redireciona para limpar o GET da URL após a ação
        header("Location: vagas.php");
        exit();
    } catch (PDOException $e) {
        $mensagem = "<p style='color: red;'>Erro ao mudar status: " . $e->getMessage() . "</p>";
    }
}


// 3. PROCESSAMENTO: CADASTRO DE NOVA VAGA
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
            $mensagem = "<p style='color: red;'>Erro ao mover o arquivo de imagem. Verifique as permissões da pasta 'uploads'.</p>";
        }
    }

    if (!empty($titulo) && !empty($descricao) && !empty($id_categoria) && empty($mensagem)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO vagas (titulo, descricao, id_categoria, contato, imagem_path, ativa) 
                                   VALUES (?, ?, ?, ?, ?, 1)");
            $stmt->execute([$titulo, $descricao, $id_categoria, $contato, $imagem_path]);
            $mensagem = "<p style='color: green;'>Vaga '{$titulo}' cadastrada com sucesso!</p>";
        } catch (PDOException $e) {
            $mensagem = "<p style='color: red;'>Erro ao cadastrar vaga: " . $e->getMessage() . "</p>";
        }
    } else if (empty($mensagem)) {
         $mensagem = "<p style='color: red;'>Por favor, preencha todos os campos obrigatórios (Título, Descrição e Categoria).</p>";
    }
}
$categorias = [];
try {
    $stmt = $pdo->query("SELECT id, nome FROM categorias ORDER BY nome ASC");
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $mensagem .= "<p style='color: red;'>Erro ao carregar categorias: " . $e->getMessage() . "</p>";
}
$vagas = [];
try {
    $stmt = $pdo->query("SELECT v.id, v.titulo, v.ativa, c.nome AS categoria_nome 
                         FROM vagas v 
                         JOIN categorias c ON v.id_categoria = c.id
                         ORDER BY v.data_criacao DESC");
    $vagas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $mensagem .= "<p style='color: red;'>Erro ao carregar vagas: " . $e->getMessage() . "</p>";
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Vagas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Gerenciamento de Vagas</h2>
    
    <?php echo $mensagem; ?>
    
    <h3>Cadastrar Nova Vaga</h3>
    
    <?php if (count($categorias) == 0): ?>
        <p style='color: orange;'>⚠️ Você precisa cadastrar categorias antes de criar uma vaga. 
        <a href="categorias.php">Clique aqui para ir para as categorias.</a></p>
    <?php else: ?>
    
    <form action="vagas.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="acao" value="cadastrar_vaga">
        
        <label for="titulo">Título da Vaga:</label>
        <input type="text" id="titulo" name="titulo" required><br><br>

        <label for="descricao">Descrição:</label><br>
        <textarea id="descricao" name="descricao" rows="5" cols="50" required></textarea><br><br>
        
        <label for="id_categoria">Categoria:</label>
        <select id="id_categoria" name="id_categoria" required>
            <option value="">Selecione uma categoria</option>
            <?php foreach ($categorias as $cat): ?>
                <option value="<?php echo htmlspecialchars($cat['id']); ?>">
                    <?php echo htmlspecialchars($cat['nome']); ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>
        
        <label for="contato">Contato/E-mail de Referência:</label>
        <input type="text" id="contato" name="contato"><br><br>
        
        <label for="imagem">Imagem (Logo da Empresa, etc.):</label>
        <input type="file" id="imagem" name="imagem" accept="image/*"><br><br>
        
        <button type="submit">Cadastrar Vaga</button>
    </form>
    
    <?php endif; ?>

    <hr>
    
    <h3>Vagas Cadastradas (Gerenciar)</h3>
    
    <?php if (count($vagas) > 0): ?>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Categoria</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vagas as $vaga): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($vaga['id']); ?></td>
                        <td><?php echo htmlspecialchars($vaga['titulo']); ?></td>
                        <td><?php echo htmlspecialchars($vaga['categoria_nome']); ?></td>
                        <td>
                            <?php if ($vaga['ativa']): ?>
                                <span style="color: green;">Ativa</span>
                            <?php else: ?>
                                <span style="color: red;">Desabilitada</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($vaga['ativa']): ?>
                                <a href="vagas.php?mudar_status_id=<?php echo $vaga['id']; ?>&status=desativar"
                                   onclick="return confirm('Desabilitar esta vaga?');">Desabilitar</a>
                            <?php else: ?>
                                <a href="vagas.php?mudar_status_id=<?php echo $vaga['id']; ?>&status=ativar"
                                   onclick="return confirm('Ativar esta vaga?');">Ativar</a>
                            <?php endif; ?>
                            <br>
                            <a href="inscritos.php?vaga_id=<?php echo $vaga['id']; ?>">Ver Inscritos</a>
                            </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Nenhuma vaga cadastrada ainda.</p>
    <?php endif; ?>

    <p><a href="dashboard.php">Voltar para Dashboard</a></p>
    <p><a href="../logout.php">Sair</a></p>
</body>
</html>