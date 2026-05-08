<?php
// Desabilitar TODOS os erros para garantir JSON limpo
error_reporting(0);
ini_set('display_errors', 0);
ini_set('log_errors', 0);

// Headers obrigatórios ANTES de qualquer output
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Tratar OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Buffer de saída para capturar qualquer output indesejado
ob_start();

try {
    // Verificar método
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método não permitido');
    }
    
    // Incluir conexão
    require_once 'db.php';
    
    // Verificar se conexão existe
    if (!isset($conn)) {
        throw new Exception('Falha na conexão com banco de dados');
    }
    
    // Obter dados JSON
    $inputRaw = file_get_contents('php://input');
    if (empty($inputRaw)) {
        throw new Exception('Dados não recebidos');
    }
    
    $input = json_decode($inputRaw, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('JSON inválido: ' . json_last_error_msg());
    }
    
    // Validações
    if (empty($input['titulo'])) {
        throw new Exception('Título é obrigatório');
    }
    
    if (empty($input['categoria'])) {
        throw new Exception('Categoria é obrigatória');
    }
    
    if (empty($input['descricao'])) {
        throw new Exception('Descrição é obrigatória');
    }
    
    // Iniciar transação
    $conn->autocommit(false);
    
    // Preparar dados
    $titulo = trim($input['titulo']);
    $descricao = trim($input['descricao']);
    $categoria = $input['categoria'];
    $nivel = $input['nivel'] ?? 'basico';
    $professorId = !empty($input['professor_id']) ? (int)$input['professor_id'] : null;
    $thumbnail = $input['thumbnail'] ?? '';
    $tags = $input['tags'] ?? '';
    $totalAulas = count($input['videos'] ?? []);
    
    // SQL para inserir curso
    $sql = "INSERT INTO cursos_gratuitos (titulo, descricao, categoria, nivel, professor_id, thumbnail, tags, total_aulas, ativo, criado_em) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, NOW())";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception('Erro ao preparar statement: ' . $conn->error);
    }
    
    // Bind parameters baseado se professor_id é null
    if ($professorId === null) {
        $stmt->bind_param('ssssssi', $titulo, $descricao, $categoria, $nivel, $thumbnail, $tags, $totalAulas);
    } else {
        $stmt->bind_param('ssssissi', $titulo, $descricao, $categoria, $nivel, $professorId, $thumbnail, $tags, $totalAulas);
    }
    
    if (!$stmt->execute()) {
        throw new Exception('Erro ao salvar curso: ' . $stmt->error);
    }
    
    $cursoId = $conn->insert_id;
    $stmt->close();
    
    // Processar vídeos se existirem
    $videosSalvos = 0;
    $exerciciosSalvos = 0;
    
    if (!empty($input['videos']) && is_array($input['videos'])) {
        foreach ($input['videos'] as $video) {
            if (empty($video['titulo']) || empty($video['video_id'])) {
                continue;
            }
            
            $sqlVideo = "INSERT INTO curso_videos (curso_id, titulo, descricao, url_youtube, video_id, duracao, ordem, thumbnail, resumo, pontos_principais, ativo, criado_em) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, NOW())";
            
            $stmtVideo = $conn->prepare($sqlVideo);
            if ($stmtVideo) {
                $stmtVideo->bind_param(
                    'issssiisss',
                    $cursoId,
                    $video['titulo'],
                    $video['descricao'] ?? '',
                    $video['url_youtube'] ?? '',
                    $video['video_id'],
                    $video['duracao'] ?? '',
                    (int)($video['ordem'] ?? 1),
                    $video['thumbnail'] ?? '',
                    $video['resumo'] ?? '',
                    $video['pontos_principais'] ?? ''
                );
                
                if ($stmtVideo->execute()) {
                    $videoId = $conn->insert_id;
                    $videosSalvos++;
                    
                    // Processar exercícios
                    if (!empty($video['exercicios']) && is_array($video['exercicios'])) {
                        foreach ($video['exercicios'] as $exercicio) {
                            if (empty($exercicio['questao']) || empty($exercicio['resposta_correta'])) {
                                continue;
                            }
                            
                            $sqlEx = "INSERT INTO video_exercicios (video_id, questao, opcao_a, opcao_b, opcao_c, opcao_d, opcao_e, resposta_correta, explicacao, ordem, gerado_ia, criado_em) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
                            
                            $stmtEx = $conn->prepare($sqlEx);
                            if ($stmtEx) {
                                $stmtEx->bind_param(
                                    'issssssssii',
                                    $videoId,
                                    $exercicio['questao'],
                                    $exercicio['opcao_a'] ?? '',
                                    $exercicio['opcao_b'] ?? '',
                                    $exercicio['opcao_c'] ?? '',
                                    $exercicio['opcao_d'] ?? '',
                                    $exercicio['opcao_e'] ?? '',
                                    $exercicio['resposta_correta'],
                                    $exercicio['explicacao'] ?? '',
                                    (int)($exercicio['ordem'] ?? 1),
                                    (int)($exercicio['gerado_ia'] ?? 1)
                                );
                                
                                if ($stmtEx->execute()) {
                                    $exerciciosSalvos++;
                                }
                                $stmtEx->close();
                            }
                        }
                    }
                }
                $stmtVideo->close();
            }
        }
    }
    
    // Confirmar transação
    $conn->commit();
    
    // Limpar buffer de saída
    ob_clean();
    
    // Resposta JSON
    echo json_encode([
        'success' => true,
        'message' => 'Curso salvo com sucesso!',
        'data' => [
            'curso_id' => $cursoId,
            'titulo' => $titulo,
            'videos_salvos' => $videosSalvos,
            'exercicios_salvos' => $exerciciosSalvos,
            'total_aulas' => $totalAulas
        ],
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    // Rollback
    if (isset($conn)) {
        $conn->rollback();
    }
    
    // Limpar buffer
    ob_clean();
    
    // Retornar erro como JSON
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'debug' => [
            'timestamp' => date('Y-m-d H:i:s'),
            'file' => __FILE__,
            'line' => __LINE__
        ]
    ], JSON_UNESCAPED_UNICODE);
    
} finally {
    // Restaurar autocommit
    if (isset($conn)) {
        $conn->autocommit(true);
    }
}

// Finalizar buffer
ob_end_flush();
?>
