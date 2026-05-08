<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, PUT');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config.php';

// Configurar UTF-8
mysqli_set_charset($conn, "utf8mb4");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

try {
    // Receber dados
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = floatval($_POST['preco'] ?? 0);
    $professor_id = !empty($_POST['professor_id']) ? intval($_POST['professor_id']) : null;
    $curso_id = !empty($_POST['curso_id']) ? intval($_POST['curso_id']) : null;
    $ativo = isset($_POST['ativo']) ? intval($_POST['ativo']) : 1;

    // Validações
    if (empty($nome)) {
        throw new Exception('Nome do produto é obrigatório');
    }
    
    if ($preco < 0) {
        throw new Exception('Preço deve ser maior ou igual a zero');
    }

    // Verificar se professor existe (se fornecido)
    if ($professor_id) {
        $stmt = $conn->prepare("SELECT id FROM usuario WHERE id = ? AND tipo = 'professor'");
        $stmt->bind_param('i', $professor_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            throw new Exception('Professor não encontrado');
        }
    }

    // Verificar se curso existe (se fornecido)
    if ($curso_id) {
        $stmt = $conn->prepare("SELECT id FROM cursos WHERE id = ? AND ativo = 1");
        $stmt->bind_param('i', $curso_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            throw new Exception('Curso não encontrado');
        }
    }

    // Inserir produto
    $sql = "INSERT INTO produtos_cursos (nome, descricao, preco, professor_id, curso_id, ativo, data_criacao) 
            VALUES (?, ?, ?, ?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception('Erro ao preparar query: ' . $conn->error);
    }

    $stmt->bind_param('ssdiii', $nome, $descricao, $preco, $professor_id, $curso_id, $ativo);
    
    if (!$stmt->execute()) {
        throw new Exception('Erro ao salvar: ' . $stmt->error);
    }

    $produto_id = $conn->insert_id;

    echo json_encode([
        'success' => true,
        'message' => 'Produto salvo com sucesso!',
        'produto_id' => $produto_id
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'debug' => [
            'sql_error' => $conn->error ?? null,
            'post_data' => $_POST
        ]
    ]);
}
?>
