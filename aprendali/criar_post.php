<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (isset($_POST['conteudo'], $_POST['curso_id']) && $_SESSION['usuario_id']) {
    $conteudo = trim($_POST['conteudo']);
    $curso_id = intval($_POST['curso_id']);
    $tipo = $_POST['tipo'] ?? 'texto';
    $user_id = $_SESSION['usuario_id'];
    
    // Validar dados
    if (empty($conteudo)) {
        echo json_encode(['success' => false, 'message' => 'Conteúdo não pode estar vazio']);
        exit;
    }
    
    if ($curso_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Curso inválido']);
        exit;
    }
    
    // Validar tipos permitidos
    $tipos_permitidos = ['texto', 'pergunta', 'link', 'anuncio'];
    if (!in_array($tipo, $tipos_permitidos)) {
        echo json_encode(['success' => false, 'message' => 'Tipo de post inválido']);
        exit;
    }
    
    // Verificar se o usuário tem acesso ao curso
    $perfil = $_SESSION['perfil'] ?? $_SESSION['usuario_perfil'] ?? 'aluno';
    
    if ($perfil === 'professor') {
        $stmt = $conn->prepare("SELECT id FROM cursos WHERE id = ? AND professor_id = ?");
        $stmt->bind_param("ii", $curso_id, $user_id);
    } else {
        $stmt = $conn->prepare("SELECT c.id FROM cursos c 
                               JOIN aluno_cursos ac ON c.id = ac.curso_id 
                               WHERE c.id = ? AND ac.aluno_id = ? AND ac.ativo = 1");
        $stmt->bind_param("ii", $curso_id, $user_id);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Você não tem acesso a este curso']);
        exit;
    }
    
    // Verificar se apenas professores podem criar anúncios
    if ($tipo === 'anuncio' && $perfil !== 'professor') {
        echo json_encode(['success' => false, 'message' => 'Apenas professores podem criar anúncios']);
        exit;
    }
    
    // Inserir o post
    $stmt = $conn->prepare("INSERT INTO forum_posts (user_id, curso_id, conteudo, tipo, data_criacao) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("iiss", $user_id, $curso_id, $conteudo, $tipo);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true, 
            'message' => 'Post criado com sucesso',
            'tipo' => $tipo
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao criar post: ' . $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos ou sessão expirada']);
}
?>
