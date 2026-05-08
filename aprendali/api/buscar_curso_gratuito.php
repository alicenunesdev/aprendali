<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config.php';

$id = intval($_GET['id'] ?? 0);

try {
    $sql = "SELECT cg.*, u.nome as professor_nome 
            FROM cursos_gratuitos cg 
            LEFT JOIN usuario u ON cg.professor_id = u.id 
            WHERE cg.id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $curso = $stmt->get_result()->fetch_assoc();
    
    if (!$curso) {
        throw new Exception('Curso não encontrado');
    }
    
    // Buscar vídeos
    $sql = "SELECT * FROM videos_youtube WHERE curso_id = ? ORDER BY ordem";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $videos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    // Processar tags
    if ($curso['tags']) {
        $curso['tags'] = json_decode($curso['tags'], true);
    }
    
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
