<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config.php';

try {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!$data) {
        throw new Exception('Dados não recebidos');
    }
    
    // Validações
    if (empty($data['curso_id'])) {
        throw new Exception('ID do curso é obrigatório');
    }
    
    if (empty($data['conteudo'])) {
        throw new Exception('Conteúdo do resumo é obrigatório');
    }
    
    $curso_id = intval($data['curso_id']);
    $video_id = !empty($data['video_id']) ? intval($data['video_id']) : null;
    $conteudo = trim($data['conteudo']);
    $tipo = $data['tipo'] ?? 'manual';
    
    // Verificar se o curso existe
    $sql_check = "SELECT id FROM cursos_gratuitos WHERE id = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param('i', $curso_id);
    $stmt_check->execute();
    
    if ($stmt_check->get_result()->num_rows === 0) {
        throw new Exception('Curso não encontrado');
    }
    
    // Inserir resumo
    $sql = "INSERT INTO resumos_ia (curso_id, video_id, conteudo, tipo, ativo) VALUES (?, ?, ?, ?, 1)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('iiss', $curso_id, $video_id, $conteudo, $tipo);
    
    if (!$stmt->execute()) {
        throw new Exception('Erro ao salvar resumo: ' . $stmt->error);
    }
    
    $resumo_id = $conn->insert_id;
    
    echo json_encode([
        'success' => true,
        'message' => 'Resumo salvo com sucesso!',
        'resumo_id' => $resumo_id
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
