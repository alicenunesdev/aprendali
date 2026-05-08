<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

$post_id = intval($_GET['post_id'] ?? 0);

if ($post_id && isset($_SESSION['usuario_id'])) {
    // Buscar usuários que comentaram (únicos)
    $stmt = $conn->prepare("
        SELECT DISTINCT u.nome, u.perfil, 
               COUNT(fc.id) as total_comentarios,
               MAX(fc.data_criacao) as ultimo_comentario
        FROM forum_comentarios fc
        JOIN usuario u ON fc.user_id = u.id
        WHERE fc.post_id = ? AND fc.ativo = 1
        GROUP BY u.id, u.nome, u.perfil
        ORDER BY ultimo_comentario DESC
    ");
    $stmt->bind_param("i", $post_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $comentaristas = $result->fetch_all(MYSQLI_ASSOC);
    
    echo json_encode([
        'success' => true,
        'comentaristas' => $comentaristas,
        'total' => count($comentaristas)
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
}
?>
