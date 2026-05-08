<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (isset($_POST['post_id']) && $_SESSION['usuario_id']) {
    $post_id = intval($_POST['post_id']);
    $user_id = $_SESSION['usuario_id'];
    
    if ($post_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Post inválido']);
        exit;
    }
    
    // Verificar se já curtiu
    $stmt = $conn->prepare("SELECT id FROM forum_curtidas WHERE user_id = ? AND post_id = ?");
    $stmt->bind_param("ii", $user_id, $post_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Remover curtida
        $stmt = $conn->prepare("DELETE FROM forum_curtidas WHERE user_id = ? AND post_id = ?");
        $stmt->bind_param("ii", $user_id, $post_id);
        $stmt->execute();
        $curtiu = false;
    } else {
        // Adicionar curtida
        $stmt = $conn->prepare("INSERT INTO forum_curtidas (user_id, post_id, data_criacao) VALUES (?, ?, NOW())");
        $stmt->bind_param("ii", $user_id, $post_id);
        $stmt->execute();
        $curtiu = true;
    }
    
    // Contar total de curtidas
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM forum_curtidas WHERE post_id = ?");
    $stmt->bind_param("i", $post_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $total = $result->fetch_assoc()['total'];
    
    echo json_encode([
        'success' => true,
        'curtiu' => $curtiu,
        'total_curtidas' => $total
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
}
?>
