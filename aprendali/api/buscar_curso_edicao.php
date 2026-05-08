<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config.php';

$id = intval($_GET['id'] ?? 0);

try {
    if (!$id) {
        throw new Exception('ID do curso não informado');
    }
    
    // Buscar curso
    $sql = "SELECT *, 
            CASE WHEN tags IS NOT NULL THEN 
                REPLACE(REPLACE(REPLACE(tags, '[', ''), ']', ''), '\"', '') 
            ELSE '' END as tags_string
            FROM cursos_gratuitos 
            WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $curso = $stmt->get_result()->fetch_assoc();
    
    if (!$curso) {
        throw new Exception('Curso não encontrado');
    }
    
    // Buscar vídeos
    $sql = "SELECT * FROM videos_youtube WHERE curso_id = ? ORDER BY ordem ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $videos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    $curso['videos'] = $videos;
    
    echo json_encode([
        'success' => true,
        'data' => $curso
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
