<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once '../config.php';

$curso_id = $_GET['id'] ?? 0;

if (!$curso_id) {
    echo json_encode(['success' => false, 'error' => 'ID do curso não informado']);
    exit;
}

try {
    // Verificar se o produto existe
    $sql = "SELECT 
                pc.id,
                pc.nome,
                pc.descricao,
                pc.preco,
                pc.curso_id,
                pc.professor_id,
                c.nome as curso_nome,
                u.nome as professor_nome,
                u.email as professor_email
            FROM produtos_cursos pc 
            LEFT JOIN cursos c ON pc.curso_id = c.id 
            LEFT JOIN usuario u ON pc.professor_id = u.id 
            WHERE pc.id = ? AND pc.ativo = 1";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $curso_id);
    $stmt->execute();
    $curso = $stmt->get_result()->fetch_assoc();
    
    if (!$curso) {
        echo json_encode(['success' => false, 'error' => 'Curso não encontrado']);
        exit;
    }
    
    // Buscar estatísticas do curso
    $total_materias = 0;
    if ($curso['curso_id']) {
        $sqlMaterias = "SELECT COUNT(*) as total FROM materias WHERE curso_id = ?";
        $stmtMaterias = $conn->prepare($sqlMaterias);
        $stmtMaterias->bind_param('i', $curso['curso_id']);
        $stmtMaterias->execute();
        $result = $stmtMaterias->get_result();
        $total_materias = $result->fetch_assoc()['total'] ?? 0;
    }
    
    // Retornar dados completos
    echo json_encode([
        'success' => true,
        'id' => (int)$curso['id'],
        'nome' => $curso['nome'] ?? 'Curso sem nome',
        'descricao' => $curso['descricao'] ?? 'Sem descrição',
        'preco' => (float)$curso['preco'],
        'professor_nome' => $curso['professor_nome'] ?? 'Professor não informado',
        'professor_email' => $curso['professor_email'] ?? '',
        'total_materias' => (int)$total_materias,
        'carga_horaria' => 40,
        'curso_nome' => $curso['curso_nome'] ?? 'Curso'
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
