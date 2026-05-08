<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config.php';
mysqli_set_charset($conn, "utf8mb4");

try {
    $metodo = $_SERVER['REQUEST_METHOD'];
    
    switch ($metodo) {
        case 'GET':
            listarCursos($conn);
            break;
        case 'POST':
            if (isset($_POST['action'])) {
                switch ($_POST['action']) {
                    case 'toggle_status':
                        toggleStatus($conn);
                        break;
                    case 'delete':
                        deletarCurso($conn);
                        break;
                    default:
                        throw new Exception('Ação não reconhecida');
                }
            } else {
                throw new Exception('Ação não especificada');
            }
            break;
        default:
            throw new Exception('Método não permitido');
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

function listarCursos($conn) {
    $sql = "SELECT 
                cg.id,
                cg.titulo,
                cg.descricao,
                cg.categoria,
                cg.nivel,
                cg.thumbnail,
                cg.total_aulas,
                cg.duracao_total,
                cg.tags,
                cg.ativo,
                cg.data_criacao,
                u.nome as professor_nome,
                COUNT(vy.id) as videos_count,
                SEC_TO_TIME(SUM(TIME_TO_SEC(COALESCE(vy.duracao, '00:00:00')))) as duracao_calculada
            FROM cursos_gratuitos cg
            LEFT JOIN usuario u ON cg.professor_id = u.id
            LEFT JOIN videos_youtube vy ON cg.id = vy.curso_id AND vy.ativo = 1
            GROUP BY cg.id
            ORDER BY cg.data_criacao DESC";
    
    $result = $conn->query($sql);
    
    if (!$result) {
        throw new Exception('Erro na consulta: ' . $conn->error);
    }
    
    $cursos = [];
    while ($row = $result->fetch_assoc()) {
        // Decodificar tags JSON
        if ($row['tags']) {
            $row['tags'] = json_decode($row['tags'], true);
        }
        
        // Atualizar total de aulas se necessário
        if ($row['total_aulas'] != $row['videos_count']) {
            $updateSql = "UPDATE cursos_gratuitos SET total_aulas = ? WHERE id = ?";
            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->bind_param('ii', $row['videos_count'], $row['id']);
            $updateStmt->execute();
            $row['total_aulas'] = $row['videos_count'];
        }
        
        $cursos[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'data' => $cursos,
        'total' => count($cursos)
    ]);
}

function toggleStatus($conn) {
    $id = intval($_POST['id'] ?? 0);
    
    if (!$id) {
        throw new Exception('ID do curso não informado');
    }
    
    $sql = "UPDATE cursos_gratuitos SET ativo = NOT ativo WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    
    if (!$stmt->execute()) {
        throw new Exception('Erro ao alterar status: ' . $stmt->error);
    }
    
    // Buscar novo status
    $sql = "SELECT ativo FROM cursos_gratuitos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    echo json_encode([
        'success' => true,
        'message' => 'Status alterado com sucesso',
        'novo_status' => $result['ativo']
    ]);
}

function deletarCurso($conn) {
    $id = intval($_POST['id'] ?? 0);
    
    if (!$id) {
        throw new Exception('ID do curso não informado');
    }
    
    // Verificar se o curso existe
    $sql = "SELECT titulo FROM cursos_gratuitos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $curso = $stmt->get_result()->fetch_assoc();
    
    if (!$curso) {
        throw new Exception('Curso não encontrado');
    }
    
    // Deletar curso (CASCADE irá deletar vídeos e resumos automaticamente)
    $sql = "DELETE FROM cursos_gratuitos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    
    if (!$stmt->execute()) {
        throw new Exception('Erro ao deletar curso: ' . $stmt->error);
    }
    
    echo json_encode([
        'success' => true,
        'message' => "Curso '{$curso['titulo']}' deletado com sucesso"
    ]);
}
?>
