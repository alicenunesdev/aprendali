<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if ($_POST['materia_id'] && $_POST['curso_id'] && $_SESSION['usuario_id']) {
    try {
        $pdo = getPDOConnection();
        
        // Inserir na tabela materias_concluidas com curso_id
        $stmt = $pdo->prepare("INSERT IGNORE INTO materias_concluidas (user_id, materia_id, curso_id, data_conclusao) 
                              VALUES (?, ?, ?, NOW())");
        
        if ($stmt->execute([$_SESSION['usuario_id'], $_POST['materia_id'], $_POST['curso_id']])) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao inserir no banco']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
}
?>
