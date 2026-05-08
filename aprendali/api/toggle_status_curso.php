<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config.php';

try {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!isset($data['curso_id'])) {
        throw new Exception('ID do curso não informado');
    }
    
    $curso_id = intval($data['curso_id']);
    
    // Buscar status atual
    $sql = "SELECT ativo FROM cursos_gratuitos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $curso_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    if (!$result) {
        throw new Exception('Curso não encontrado');
    }
    
    // Inverter status
    $novo_status = $result['ativo'] == 1 ? 0 : 1;
    
    // Atualizar
    $sql = "UPDATE cursos_gratuitos SET ativo = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $novo_status, $curso_id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'novo_status' => $novo_status,
            'message' => 'Status alterado com sucesso'
        ]);
    } else {
        throw new Exception('Erro ao atualizar');
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
