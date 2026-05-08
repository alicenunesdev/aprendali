<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config.php';

try {
    $sql = "SELECT c.*, 
                   COUNT(v.id) as total_aulas,
                   (SELECT COUNT(*) FROM resumos_videos r WHERE r.curso_id = c.id) as total_resumos,
                   (SELECT COUNT(*) FROM exercicios_videos e WHERE e.curso_id = c.id) as total_exercicios
            FROM cursos_gratuitos c
            LEFT JOIN videos_youtube v ON c.id = v.curso_id AND v.ativo = 1
            WHERE c.ativo = 1
            GROUP BY c.id
            ORDER BY c.created_at DESC";
    
    $result = $conn->query($sql);
    $cursos = $result->fetch_all(MYSQLI_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => $cursos
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
