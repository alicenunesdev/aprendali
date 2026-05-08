<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config.php';

try {
    $video_id = intval($_GET['video_id'] ?? 0);
    
    if (!$video_id) {
        throw new Exception('ID do vídeo não informado');
    }
    
    // Buscar resumo do vídeo
    $sql_resumo = "SELECT resumo_texto, pontos_principais FROM resumos_videos 
                   WHERE video_id = ? AND ativo = 1 LIMIT 1";
    $stmt_resumo = $conn->prepare($sql_resumo);
    $stmt_resumo->bind_param('i', $video_id);
    $stmt_resumo->execute();
    $resumo = $stmt_resumo->get_result()->fetch_assoc();
    
    // Buscar exercícios do vídeo
    $sql_exercicios = "SELECT id, questao, opcao_a, opcao_b, opcao_c, opcao_d, 
                              resposta_correta, explicacao, ordem 
                       FROM exercicios_videos 
                       WHERE video_id = ? AND ativo = 1 
                       ORDER BY ordem ASC";
    $stmt_exercicios = $conn->prepare($sql_exercicios);
    $stmt_exercicios->bind_param('i', $video_id);
    $stmt_exercicios->execute();
    $exercicios = $stmt_exercicios->get_result()->fetch_all(MYSQLI_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => [
            'resumo' => $resumo,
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
