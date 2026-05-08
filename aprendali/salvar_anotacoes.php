<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if ($_POST['materia_id'] && isset($_POST['anotacoes']) && $_SESSION['usuario_id']) {
    $pdo = getPDOConnection();
    
    $stmt = $pdo->prepare("INSERT INTO anotacoes_materias (materia_id, user_id, anotacoes, data_atualizacao) 
                          VALUES (?, ?, ?, NOW()) 
                          ON DUPLICATE KEY UPDATE anotacoes = VALUES(anotacoes), data_atualizacao = NOW()");
    
    if ($stmt->execute([$_POST['materia_id'], $_SESSION['usuario_id'], $_POST['anotacoes']])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao salvar']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
}
?>
