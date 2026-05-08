<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config.php';

try {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    $id = intval($data['id'] ?? 0);
    
    if (!$id) {
        throw new Exception('ID não informado');
    }
    
    $conn->begin_transaction();
    
    // Deletar vídeos primeiro (CASCADE deve fazer isso automaticamente, mas garantindo)
    $sql = "DELETE FROM videos_youtube WHERE curso_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    
    // Deletar curso
    $sql = "DELETE FROM cursos_gratuitos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    
    $conn->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Curso excluído com sucesso'
    ]);
    
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
