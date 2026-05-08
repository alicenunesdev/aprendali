<?php
// api/listar_professores.php
header('Content-Type: application/json; charset=utf-8');
require_once '../config.php';

try {
    // Verificar se existe coluna 'tipo' na tabela usuario
    $result = $conn->query("SHOW COLUMNS FROM usuario LIKE 'tipo'");
    
    if ($result->num_rows > 0) {
        // Se existe coluna tipo
        $sql = "SELECT id, nome FROM usuario WHERE tipo = 'professor' AND ativo = 1 ORDER BY nome";
    } else {
        // Se não existe, buscar todos os usuários ativos
        $sql = "SELECT id, nome FROM usuario WHERE ativo = 1 ORDER BY nome";
    }
    
    $result = $conn->query($sql);
    $professores = [];
    
    while ($row = $result->fetch_assoc()) {
        $professores[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'data' => $professores
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
