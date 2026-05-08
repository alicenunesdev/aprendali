<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if ($_POST['materia_id'] && $_SESSION['usuario_id']) {
    $pdo = getPDOConnection();
    $stmt = $pdo->prepare("SELECT anotacoes FROM anotacoes_materias WHERE materia_id = ? AND user_id = ?");
    $stmt->execute([$_POST['materia_id'], $_SESSION['usuario_id']]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'anotacoes' => $result['anotacoes'] ?? ''
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
}
?>
