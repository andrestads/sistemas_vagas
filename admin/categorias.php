<?php
session_start();
include '../includes/conexao.php'; // Inclui a conexão com o BD

// 1. RESTRINGIR ACESSO
if (!isset($_SESSION['user_id']) || $_SESSION['nivel_acesso'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$mensagem = ''; // Variável para mensagens de sucesso/erro

// 2. PROCESSAMENTO: CADASTRO DE NOVA CATEGORIA
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['acao']) && $_POST['acao'] == 'cadastrar') {
    $nome_categoria = trim($_POST['nome']);

    if (!empty($nome_categoria)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO categorias (nome) VALUES (?)");
            $stmt->execute([$nome_categoria]);
            $mensagem = "<p style='color: green;'>Categoria '{$nome_categoria}' cadastrada com sucesso!</p>";
        } catch (PDOException $e) {
            // Código de erro 23000 é geralmente violação de UNIQUE (categoria já existe)
            if ($e->getCode() == 23000) {
                 $mensagem = "<p style='color: red;'>Erro: A categoria '{$nome_categoria}' já existe.</p>";
            } else {
                 $mensagem = "<p style='color: red;'>Erro ao cadastrar: " . $e->getMessage() . "</p>";
            }
        }
    } else {
        $mensagem = "<p style='color: red;'>O nome da categoria não pode ser vazio.</p>";
    }
}

// 3. PROCESSAMENTO: EXCLUSÃO DE CATEGORIA
if (isset($_GET['excluir_id'])) {
    $id_excluir = $_GET['excluir_id'];
    try {
        // Antes de excluir, é bom verificar se a categoria não está sendo usada em vagas (FOREIGN KEY)
        $stmt_vagas = $pdo->prepare("SELECT COUNT(*) FROM vagas WHERE id_categoria = ?");
        $stmt_vagas->execute([$id_excluir]);
        if ($stmt_vagas->fetchColumn() > 0) {
            $mensagem = "<p style='color: red;'>Não é possível excluir a categoria. Há vagas cadastradas nela.</p>";
        } else {
            $stmt = $pdo->prepare("DELETE FROM categorias WHERE id = ?");
            $stmt->execute([$id_excluir]);
            $mensagem = "<p style='color: green;'>Categoria excluída com sucesso!</p>";
        }
    } catch (PDOException $e) {
        $mensagem = "<p style='color: red;'>Erro ao excluir: " . $e->getMessage() . "</p>";
    }
}


// 4. LEITURA (READ): BUSCAR TODAS AS CATEGORIAS PARA LISTAGEM
$categorias = [];
try {
    $stmt = $pdo->query("SELECT id, nome FROM categorias ORDER BY nome ASC");
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $mensagem = "<p style='color: red;'>Erro ao carregar categorias: " . $e->getMessage() . "</p>";
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Categorias</title>
</head>
<body>
    <h2>Gerenciamento de Categorias</h2>
    
    <?php echo $mensagem; ?>

    <h3>Cadastrar Nova Categoria</h3>
    <form action="categorias.php" method="POST">
        <input type="hidden" name="acao" value="cadastrar">
        <label for="nome">Nome da Categoria:</label>
        <input type="text" id="nome" name="nome" required>
        <button type="submit">Cadastrar</button>
    </form>

    <hr>

    <h3>Categorias Existentes</h3>
    <?php if (count($categorias) > 0): ?>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categorias as $cat): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($cat['id']); ?></td>
                        <td><?php echo htmlspecialchars($cat['nome']); ?></td>
                        <td>
                            <a href="editar_categoria.php?id=<?php echo $cat['id']; ?>">Editar</a> |
                            <a href="categorias.php?excluir_id=<?php echo $cat['id']; ?>" 
                               onclick="return confirm('Tem certeza que deseja excluir esta categoria?');">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Nenhuma categoria cadastrada ainda.</p>
    <?php endif; ?>

    <p><a href="dashboard.php">Voltar para Dashboard</a></p>
    <p><a href="../logout.php">Sair</a></p>
</body>
</html>