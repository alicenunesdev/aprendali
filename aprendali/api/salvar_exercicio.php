<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config.php';

try {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!$data) {
        throw new Exception('Dados não recebidos');
    }
    
    // Validações obrigatórias
    $required_fields = ['curso_id', 'pergunta', 'opcao_a', 'opcao_b', 'opcao_c', 'opcao_d', 'resposta_correta'];
    
    foreach ($required_fields as $field) {
        if (empty($data[$field])) {
            throw new Exception("Campo '$field' é obrigatório");
        }
    }
    
    $curso_id = intval($data['curso_id']);
    $video_id = !empty($data['video_id']) ? intval($data['video_id']) : null;
    $pergunta = trim($data['pergunta']);
    $opcao_a = trim($data['opcao_a']);
    $opcao_b = trim($data['opcao_b']);
    $opcao_c = trim($data['opcao_c']);
    $opcao_d = trim($data['opcao_d']);
    $resposta_correta = strtolower(trim($data['resposta_correta']));
    $explicacao = !empty($data['explicacao']) ? trim($data['explicacao']) : null;
    $dificuldade = $data['dificuldade'] ?? 'medio';
    
    // Validar resposta correta
    if (!in_array($resposta_correta, ['a', 'b', 'c', 'd'])) {
        throw new Exception('Resposta correta deve ser a, b, c ou d');
    }
    
    // Verificar se o curso existe
    $sql_check = "SELECT id FROM cursos_gratuitos WHERE id = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param('i', $curso_id);
    $stmt_check->execute();
    
    if ($stmt_check->get_result()->num_rows === 0) {
        throw new Exception('Curso não encontrado');
    }
    
    // Inserir exercício
    $sql = "INSERT INTO exercicios (curso_id, video_id, pergunta, opcao_a, opcao_b, opcao_c, opcao_d, resposta_correta, explicacao, dificuldade, ativo) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('iissssssss', $curso_id, $video_id, $pergunta, $opcao_a, $opcao_b, $opcao_c, $opcao_d, $resposta_correta, $explicacao, $dificuldade);
    
    if (!$stmt->execute()) {
        throw new Exception('Erro ao salvar exercício: ' . $stmt->error);
    }
    
    $exercicio_id = $conn->insert_id;
    
    echo json_encode([
        'success' => true,
        'message' => 'Exercício salvo com sucesso!',
        'exercicio_id' => $exercicio_id
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
