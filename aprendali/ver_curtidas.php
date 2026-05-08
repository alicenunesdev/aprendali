<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

$post_id = intval($_GET['post_id'] ?? 0);

if ($post_id && isset($_SESSION['usuario_id'])) {
    // Buscar usuários que curtiram
    $stmt = $conn->prepare("
        SELECT u.nome, u.perfil, fc.data_criacao
        FROM forum_curtidas fc
        JOIN usuario u ON fc.user_id = u.id
        WHERE fc.post_id = ?
        ORDER BY fc.data_criacao DESC
    ");
    $stmt->bind_param("i", $post_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $curtidas = $result->fetch_all(MYSQLI_ASSOC);
    
    echo json_encode([
        'success' => true,
        'curtidas' => $curtidas,
        'total' => count($curtidas)
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
}
?>
