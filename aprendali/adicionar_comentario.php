<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

// Debug - Log da requisição
error_log('POST recebido: ' . print_r($_POST, true));
error_log('Sessão: ' . print_r($_SESSION, true));

if (isset($_POST['post_id'], $_POST['comentario']) && isset($_SESSION['usuario_id'])) {
    $post_id = intval($_POST['post_id']);
    $comentario = trim($_POST['comentario']);
    $user_id = $_SESSION['usuario_id'];
    
    // Validar dados
    if (empty($comentario)) {
        echo json_encode(['success' => false, 'message' => 'Comentário não pode estar vazio']);
        exit;
    }
    
    if ($post_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Post inválido']);
        exit;
    }
    
    // Verificar se o post existe
    $stmt = $conn->prepare("SELECT p.id, p.curso_id FROM forum_posts p WHERE p.id = ? AND p.ativo = 1");
    $stmt->bind_param("i", $post_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $post = $result->fetch_assoc();
    
    if (!$post) {
        echo json_encode(['success' => false, 'message' => 'Post não encontrado']);
        exit;
    }
    
    // Verificar se o usuário tem acesso ao curso
    $perfil = $_SESSION['perfil'] ?? $_SESSION['usuario_perfil'] ?? 'aluno';
    $curso_id = $post['curso_id'];
    
    $tem_acesso = false;
    
    if ($perfil === 'professor') {
        $stmt = $conn->prepare("SELECT id FROM cursos WHERE id = ? AND professor_id = ?");
        $stmt->bind_param("ii", $curso_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $tem_acesso = $result->num_rows > 0;
    } else {
        $stmt = $conn->prepare("SELECT c.id FROM cursos c 
                               JOIN aluno_cursos ac ON c.id = ac.curso_id 
                               WHERE c.id = ? AND ac.aluno_id = ? AND ac.ativo = 1");
        $stmt->bind_param("ii", $curso_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $tem_acesso = $result->num_rows > 0;
    }
    
    if (!$tem_acesso) {
        echo json_encode(['success' => false, 'message' => 'Você não tem acesso a este curso']);
        exit;
    }
    
    // Inserir comentário
    $stmt = $conn->prepare("INSERT INTO forum_comentarios (post_id, user_id, conteudo, data_criacao, ativo) VALUES (?, ?, ?, NOW(), 1)");
    $stmt->bind_param("iis", $post_id, $user_id, $comentario);
    
    if ($stmt->execute()) {
        $comentario_id = $conn->insert_id;
        
        // Log de sucesso
        error_log("Comentário inserido com sucesso. ID: $comentario_id");
        
        echo json_encode([
            'success' => true, 
            'message' => 'Comentário adicionado com sucesso',
            'comentario_id' => $comentario_id
        ]);
    } else {
        error_log('Erro SQL: ' . $conn->error);
        echo json_encode(['success' => false, 'message' => 'Erro ao salvar comentário: ' . $conn->error]);
    }
} else {
    $missing = [];
    if (!isset($_POST['post_id'])) $missing[] = 'post_id';
    if (!isset($_POST['comentario'])) $missing[] = 'comentario';
    if (!isset($_SESSION['usuario_id'])) $missing[] = 'usuario_id na sessão';
    
    echo json_encode([
        'success' => false, 
        'message' => 'Dados inválidos ou sessão expirada. Faltando: ' . implode(', ', $missing)
    ]);
}
?>
