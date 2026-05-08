<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config.php';

try {
    $curso_id = !empty($_POST['curso_id']) ? intval($_POST['curso_id']) : null;
    $titulo = trim($_POST['titulo'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $nivel = trim($_POST['nivel'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    
    if (!$titulo || !$categoria || !$nivel) {
        throw new Exception('Campos obrigatórios: título, categoria e nível');
    }
    
    if ($curso_id) {
        // Atualizar curso existente
        $sql = "UPDATE cursos_gratuitos SET titulo = ?, categoria = ?, nivel = ?, descricao = ?, updated_at = NOW() 
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssssi', $titulo, $categoria, $nivel, $descricao, $curso_id);
        $stmt->execute();
        
        $mensagem = 'Curso atualizado com sucesso!';
    } else {
        // Inserir novo curso
        $sql = "INSERT INTO cursos_gratuitos (titulo, categoria, nivel, descricao, ativo, created_at) 
                VALUES (?, ?, ?, ?, 1, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssss', $titulo, $categoria, $nivel, $descricao);
        $stmt->execute();
        
        $curso_id = $conn->insert_id;
        $mensagem = 'Curso criado com sucesso!';
    }
    
    echo json_encode([
        'success' => true,
        'message' => $mensagem,
        'curso_id' => $curso_id
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
