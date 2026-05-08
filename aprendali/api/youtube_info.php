<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

// Função para extrair informações do YouTube sem API Key
function getYouTubeInfo($videoId) {
    try {
        // Método 1: Usar oEmbed do YouTube (mais confiável)
        $oembedUrl = "https://www.youtube.com/oembed?url=https://www.youtube.com/watch?v={$videoId}&format=json";
        
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => [
                    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
                ],
                'timeout' => 10
            ]
        ]);
        
        $response = @file_get_contents($oembedUrl, false, $context);
        
        if ($response) {
            $data = json_decode($response, true);
            if ($data && isset($data['title'])) {
                return [
                    'title' => $data['title'],
                    'duration' => 'N/A', // oEmbed não fornece duração
                    'thumbnail' => "https://img.youtube.com/vi/{$videoId}/maxresdefault.jpg"
                ];
            }
        }
        
        // Método 2: Fallback - dados básicos
        return [
            'title' => 'Vídeo do YouTube',
            'duration' => 'N/A',
            'thumbnail' => "https://img.youtube.com/vi/{$videoId}/maxresdefault.jpg"
        ];
        
    } catch (Exception $e) {
        throw new Exception('Erro ao buscar informações do vídeo');
    }
}

try {
    $videoId = $_GET['video_id'] ?? '';
    
    if (empty($videoId)) {
        throw new Exception('ID do vídeo não fornecido');
    }
    
    if (!preg_match('/^[a-zA-Z0-9_-]{11}$/', $videoId)) {
        throw new Exception('ID do vídeo inválido');
    }
    
    $info = getYouTubeInfo($videoId);
    
    echo json_encode([
        'success' => true,
        'title' => $info['title'],
        'duration' => $info['duration'],
        'thumbnail' => $info['thumbnail'],
        'video_id' => $videoId
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
