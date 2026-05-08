<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config.php';

try {
    $curso_id = intval($_GET['curso_id'] ?? 0);
    
    if (!$curso_id) {
        throw new Exception('ID do curso não informado');
    }
    
    // Buscar resumos
    $sql_resumos = "SELECT r.*, v.titulo as video_titulo 
                    FROM resumos_ia r 
                    LEFT JOIN videos_youtube v ON r.video_id = v.id 
                    WHERE r.curso_id = ? AND r.ativo = 1 
                    ORDER BY r.data_criacao DESC";
    
    $stmt_resumos = $conn->prepare($sql_resumos);
    $stmt_resumos->bind_param('i', $curso_id);
    $stmt_resumos->execute();
    $resumos = $stmt_resumos->get_result()->fetch_all(MYSQLI_ASSOC);
    
    // Buscar exercícios
    $sql_exercicios = "SELECT e.*, v.titulo as video_titulo 
                       FROM exercicios e 
                       LEFT JOIN videos_youtube v ON e.video_id = v.id 
                       WHERE e.curso_id = ? AND e.ativo = 1 
                       ORDER BY e.data_criacao DESC";
    
    $stmt_exercicios = $conn->prepare($sql_exercicios);
    $stmt_exercicios->bind_param('i', $curso_id);
    $stmt_exercicios->execute();
    $exercicios = $stmt_exercicios->get_result()->fetch_all(MYSQLI_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => [
            'resumos' => $resumos,
            'exercicios' => $exercicios
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
