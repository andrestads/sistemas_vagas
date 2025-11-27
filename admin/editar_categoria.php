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
        $mensagem = "<p style='color: red;'>Categoria não encontrada.</p>";
        $id_categoria = null;
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id']) && isset($_POST['nome'])) {
    $id_para_atualizar = $_POST['id'];
    $novo_nome = trim($_POST['nome']);

    if (!empty($novo_nome)) {
        try {
            $stmt = $pdo->prepare("UPDATE categorias SET nome = ? WHERE id = ?");
            $stmt->execute([$novo_nome, $id_para_atualizar]);
            $mensagem = "<p style='color: green;'>Categoria atualizada para '{$novo_nome}' com sucesso!</p>";
            

            $stmt = $pdo->prepare("SELECT id, nome FROM categorias WHERE id = ?");
            $stmt->execute([$id_para_atualizar]);
            $categoria_atual = $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
             if ($e->getCode() == 23000) {
                 $mensagem = "<p style='color: red;'>Erro: A categoria '{$novo_nome}' já existe.</p>";
            } else {
                 $mensagem = "<p style='color: red;'>Erro ao atualizar: " . $e->getMessage() . "</p>";
            }
        }
    } else {
        $mensagem = "<p style='color: red;'>O nome da categoria não pode ser vazio.</p>";
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Categoria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link rel="stylesheet" href="../css/style.css">
    
</head>
<body>
    <h2>Editar Categoria</h2>
    
    <?php echo $mensagem; ?>

    <?php if ($categoria_atual): ?>
        <form action="editar_categoria.php" method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($categoria_atual['id']); ?>">
            
            <label for="nome">Nome da Categoria:</label>
            <input type="text" id="nome" name="nome" 
                   value="<?php echo htmlspecialchars($categoria_atual['nome']); ?>" required>
            <button type="submit">Salvar Edição</button>
        </form>
    <?php elseif ($id_categoria): ?>
        <p>Categoria com ID <?php echo htmlspecialchars($id_categoria); ?> não pode ser carregada para edição.</p>
    <?php endif; ?>

    <p><a href="categorias.php">Voltar para Gerenciar Categorias</a></p>
    <p><a href="dashboard.php">Voltar para Dashboard</a></p>
</body>
</html>