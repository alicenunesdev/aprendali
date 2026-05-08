<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config.php';

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        throw new Exception('Dados não recebidos');
    }
    
    $curso_id = intval($data['curso_id']);
    $titulo = trim($data['titulo']);
    $url_youtube = trim($data['url_youtube']);
    $ordem = intval($data['ordem']) ?: 1;
    $duracao = trim($data['duracao'] ?? '');
    $descricao = trim($data['descricao'] ?? '');
    $resumo = trim($data['resumo'] ?? '');
    $pontos_principais = trim($data['pontos_principais'] ?? '');
    $exercicios = $data['exercicios'] ?? [];
    
    if (!$curso_id || !$titulo || !$url_youtube) {
        throw new Exception('Campos obrigatórios ausentes');
    }
    
    // Extrair ID do YouTube
    preg_match('/(?:v=|\/)([\w-]{11})/', $url_youtube, $matches);
    $youtube_id = $matches[1] ?? null;
    
    $conn->begin_transaction();
    
    // 1. SALVAR VÍDEO
    $sql = "INSERT INTO videos_youtube (curso_id, titulo, url_youtube, video_id, ordem, duracao, descricao, ativo) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 1)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('isssiss', $curso_id, $titulo, $url_youtube, $youtube_id, $ordem, $duracao, $descricao);
    $stmt->execute();
    $video_id = $conn->insert_id;
    
    // 2. SALVAR RESUMO (se preenchido)
    if ($resumo || $pontos_principais) {
        $sql = "INSERT INTO resumos_videos (video_id, curso_id, resumo_texto, pontos_principais) 
                VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('iiss', $video_id, $curso_id, $resumo, $pontos_principais);
        $stmt->execute();
    }
    
    // 3. SALVAR EXERCÍCIOS (se existirem)
    if (!empty($exercicios)) {
        $sql = "INSERT INTO exercicios_videos (video_id, curso_id, questao, opcao_a, opcao_b, opcao_c, opcao_d, resposta_correta, explicacao, ordem) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        foreach ($exercicios as $i => $ex) {
            if (empty($ex['questao']) || empty($ex['resposta_correta'])) continue;
            
            $stmt->bind_param('iissssssi', 
                $video_id,
                $curso_id,
                $ex['questao'],
                $ex['opcao_a'],
                $ex['opcao_b'], 
                $ex['opcao_c'],
                $ex['opcao_d'],
                $ex['resposta_correta'],
                $ex['explicacao'],
                $i + 1
            );
            $stmt->execute();
        }
    }
    
    $conn->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Vídeo salvo com sucesso!',
        'video_id' => $video_id
    ]);
    
} catch (Exception $e) {
    if ($conn->in_transaction) $conn->rollback();
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
