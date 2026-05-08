<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config.php';
mysqli_set_charset($conn, "utf8mb4");

try {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!$data || !$data['curso_id']) {
        throw new Exception('ID do curso não informado');
    }
    
    $id = intval($data['curso_id']);
    $titulo = trim($data['titulo']);
    $descricao = trim($data['descricao']);
    $categoria = trim($data['categoria']);
    $nivel = trim($data['nivel']);
    $professor_id = !empty($data['professor_id']) ? intval($data['professor_id']) : null;
    $thumbnail = !empty($data['thumbnail']) ? trim($data['thumbnail']) : null;
    $tags = !empty($data['tags']) ? trim($data['tags']) : null;
    $videos = $data['videos'] ?? [];
    $total_aulas = count($videos);
    
    $conn->begin_transaction();
    
    // Atualizar curso
    $sql = "UPDATE cursos_gratuitos SET titulo = ?, descricao = ?, categoria = ?, nivel = ?, 
            professor_id = ?, thumbnail = ?, tags = ?, total_aulas = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssssissii', $titulo, $descricao, $categoria, $nivel, $professor_id, $thumbnail, $tags, $total_aulas, $id);
    $stmt->execute();
    
    // Deletar vídeos antigos
    $sql = "DELETE FROM videos_youtube WHERE curso_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    
    // Inserir novos vídeos
    foreach ($videos as $video) {
        $sql_video = "INSERT INTO videos_youtube (curso_id, titulo, url_youtube, video_id, ordem, duracao, descricao, thumbnail, ativo) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)";
        $stmt_video = $conn->prepare($sql_video);
        $stmt_video->bind_param('isssssss', 
            $id, $video['titulo'], $video['url_youtube'], $video['video_id'],
            $video['ordem'], $video['duracao'], $video['descricao'], $video['thumbnail']
        );
        $stmt_video->execute();
    }
    
    $conn->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Curso atualizado com sucesso!'
    ]);
    
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
