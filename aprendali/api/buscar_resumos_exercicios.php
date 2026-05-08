<?php
// Desabilitar exibição de erros para evitar HTML no output
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

// Incluir SUA conexão existente
require_once 'db.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        throw new Exception('Método não permitido');
    }
    
    $videoId = $_GET['video_id'] ?? '';
    
    if (empty($videoId) || !is_numeric($videoId)) {
        throw new Exception('ID do vídeo inválido');
    }
    
    // 1. BUSCAR DADOS DO VÍDEO E RESUMO
    $sqlVideo = "
        SELECT 
            v.id,
            v.titulo,
            v.descricao,
            v.resumo,
            v.pontos_principais,
            v.duracao,
            v.ordem,
            v.video_id,
            v.thumbnail,
            c.titulo as curso_titulo,
            c.categoria,
            c.nivel
        FROM curso_videos v
        INNER JOIN cursos_gratuitos c ON v.curso_id = c.id
        WHERE v.id = ? AND v.ativo = 1
    ";
    
    $stmtVideo = $conn->prepare($sqlVideo);
    if (!$stmtVideo) {
        throw new Exception('Erro ao preparar consulta do vídeo: ' . $conn->error);
    }
    
    $stmtVideo->bind_param('i', $videoId);
    $stmtVideo->execute();
    $resultVideo = $stmtVideo->get_result();
    $video = $resultVideo->fetch_assoc();
    
    if (!$video) {
        throw new Exception('Vídeo não encontrado ou inativo');
    }
    
    // 2. BUSCAR EXERCÍCIOS DO VÍDEO
    $sqlExercicios = "
        SELECT 
            id,
            questao,
            opcao_a,
            opcao_b,
            opcao_c,
            opcao_d,
            opcao_e,
            resposta_correta,
            explicacao,
            ordem,
            gerado_ia,
            criado_em
        FROM video_exercicios 
        WHERE video_id = ? 
        ORDER BY ordem ASC, id ASC
    ";
    
    $stmtExercicios = $conn->prepare($sqlExercicios);
    if (!$stmtExercicios) {
        throw new Exception('Erro ao preparar consulta dos exercícios: ' . $conn->error);
    }
    
    $stmtExercicios->bind_param('i', $videoId);
    $stmtExercicios->execute();
    $resultExercicios = $stmtExercicios->get_result();
    
    $exercicios = [];
    while ($row = $resultExercicios->fetch_assoc()) {
        // Limpar campos vazios
        if (empty($row['opcao_e'])) {
            unset($row['opcao_e']);
        }
        $exercicios[] = $row;
    }
    
    // 3. PREPARAR DADOS DE RESPOSTA COM MELHOR ESTRUTURA
    $resumoData = null;
    if (!empty($video['resumo']) || !empty($video['pontos_principais'])) {
        $resumoData = [
            'resumo_texto' => $video['resumo'] ?? '',
            'pontos_principais' => $video['pontos_principais'] ?? '',
            'video_titulo' => $video['titulo'],
            'curso_titulo' => $video['curso_titulo'],
            'categoria' => $video['categoria'],
            'nivel' => $video['nivel'],
            'tem_resumo' => !empty($video['resumo']),
            'tem_pontos' => !empty($video['pontos_principais'])
        ];
    }
    
    // 4. ESTATÍSTICAS DETALHADAS
    $totalExercicios = count($exercicios);
    $exerciciosIA = count(array_filter($exercicios, function($ex) { return $ex['gerado_ia'] == 1; }));
    $exerciciosManuais = $totalExercicios - $exerciciosIA;
    $temResumo = !empty($video['resumo']);
    $temPontos = !empty($video['pontos_principais']);
    
    // 5. PROCESSAR PONTOS PRINCIPAIS PARA LISTA
    $pontosArray = [];
    if (!empty($video['pontos_principais'])) {
        $pontosArray = array_filter(
            array_map('trim', explode("\n", $video['pontos_principais'])),
            function($ponto) { return !empty($ponto); }
        );
    }
    
    // 6. RESPOSTA FINAL ESTRUTURADA
    echo json_encode([
        'success' => true,
        'data' => [
            'video' => [
                'id' => (int)$video['id'],
                'titulo' => $video['titulo'],
                'descricao' => $video['descricao'],
                'duracao' => $video['duracao'],
                'ordem' => (int)$video['ordem'],
                'video_id' => $video['video_id'],
                'thumbnail' => $video['thumbnail'],
                'curso_titulo' => $video['curso_titulo']
            ],
            'resumo' => $resumoData,
            'pontos_lista' => $pontosArray,
            'exercicios' => $exercicios,
            'estatisticas' => [
                'total_exercicios' => $totalExercicios,
                'exercicios_ia' => $exerciciosIA,
                'exercicios_manuais' => $exerciciosManuais,
                'tem_resumo' => $temResumo,
                'tem_pontos' => $temPontos,
                'pontos_quantidade' => count($pontosArray),
                'conteudo_completo' => $temResumo && $temPontos && $totalExercicios > 0,
                'percentual_ia' => $totalExercicios > 0 ? round(($exerciciosIA / $totalExercicios) * 100) : 0
            ],
            'metadata' => [
                'fonte' => 'Smart AI',
                'versao_api' => '2.0',
                'cache_valido_ate' => date('Y-m-d H:i:s', strtotime('+1 hour'))
            ]
        ],
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    
} catch (Exception $e) {
    http_response_code(200);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'debug' => [
            'video_id' => $_GET['video_id'] ?? null,
            'request_method' => $_SERVER['REQUEST_METHOD'],
            'timestamp' => date('Y-m-d H:i:s'),
            'erro_mysql' => isset($conn) ? $conn->error : 'Conexão não estabelecida'
        ]
    ]);
} finally {
    // Fechar statements se existirem
    if (isset($stmtVideo)) $stmtVideo->close();
    if (isset($stmtExercicios)) $stmtExercicios->close();
}
?>
