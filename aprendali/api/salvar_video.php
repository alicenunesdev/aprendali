<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config.php';

try {
    // Dados básicos do vídeo
    $curso_id = intval($_POST['curso_id']);
    $video_id = intval($_POST['video_id']) ?: null;
    $titulo = trim($_POST['titulo']);
    $url_youtube = trim($_POST['url_youtube']);
    $ordem = intval($_POST['ordem']) ?: 1;
    $duracao = trim($_POST['duracao']);
    $descricao = trim($_POST['descricao']);
    
    // Dados de resumo
    $resumo = trim($_POST['resumo']);
    $pontos_principais = trim($_POST['pontos_principais']);
    
    // Dados de exercícios
    $exercicios = $_POST['exercicios'] ?? [];
    
    if (!$curso_id || !$titulo || !$url_youtube) {
        throw new Exception('Campos obrigatórios não preenchidos');
    }
    
    $conn->begin_transaction();
    
    try {
        if ($video_id) {
            // Atualizar vídeo existente
            $sql = "UPDATE videos_youtube SET titulo = ?, url_youtube = ?, ordem = ?, duracao = ?, descricao = ? 
                    WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('ssissi', $titulo, $url_youtube, $ordem, $duracao, $descricao, $video_id);
            $stmt->execute();
        } else {
            // Inserir novo vídeo
            $sql = "INSERT INTO videos_youtube (curso_id, titulo, url_youtube, ordem, duracao, descricao, ativo) 
                    VALUES (?, ?, ?, ?, ?, ?, 1)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('ississ', $curso_id, $titulo, $url_youtube, $ordem, $duracao, $descricao);
            $stmt->execute();
            $video_id = $conn->insert_id;
        }
        
        // Salvar/atualizar resumo
        if ($resumo || $pontos_principais) {
            $sql_resumo = "INSERT INTO resumos_videos (video_id, curso_id, resumo_texto, pontos_principais) 
                          VALUES (?, ?, ?, ?) 
                          ON DUPLICATE KEY UPDATE 
                          resumo_texto = VALUES(resumo_texto), 
                          pontos_principais = VALUES(pontos_principais),
                          data_atualizacao = NOW()";
            $stmt_resumo = $conn->prepare($sql_resumo);
            $stmt_resumo->bind_param('iiss', $video_id, $curso_id, $resumo, $pontos_principais);
            $stmt_resumo->execute();
        }
        
        // Remover exercícios antigos e inserir novos
        if (!empty($exercicios)) {
            $sql_delete = "DELETE FROM exercicios_videos WHERE video_id = ?";
            $stmt_delete = $conn->prepare($sql_delete);
            $stmt_delete->bind_param('i', $video_id);
            $stmt_delete->execute();
            
            // Inserir novos exercícios
            $sql_exercicio = "INSERT INTO exercicios_videos 
                             (video_id, curso_id, questao, opcao_a, opcao_b, opcao_c, opcao_d, opcao_e, resposta_correta, explicacao, ordem) 
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt_exercicio = $conn->prepare($sql_exercicio);
            
            foreach ($exercicios as $ordem => $exercicio) {
                if (empty($exercicio['questao'])) continue;
                
                $stmt_exercicio->bind_param('iissssssssi',
                    $video_id,
                    $curso_id,
                    $exercicio['questao'],
                    $exercicio['opcao_a'],
                    $exercicio['opcao_b'],
                    $exercicio['opcao_c'],
                    $exercicio['opcao_d'],
                    $exercicio['opcao_e'],
                    $exercicio['resposta_correta'],
                    $exercicio['explicacao'],
                    $ordem
                );
                $stmt_exercicio->execute();
            }
        }
        
        $conn->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Vídeo, resumo e exercícios salvos com sucesso!',
            'video_id' => $video_id
        ]);
        
    } catch (Exception $e) {
        $conn->rollback();
        throw $e;
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
