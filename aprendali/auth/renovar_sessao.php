<?php
/**
 * ===============================================
 * RENOVAR_SESSAO.PHP - SISTEMA APRENDALI
 * ===============================================
 * Script para renovar a sessão do usuário
 */

session_start();

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Responder a requisições OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit();
}

// Verificar método
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit();
}

require_once 'db.php';

try {
    // Verificar se o usuário está logado
    if (!isset($_SESSION['logado']) || !$_SESSION['logado']) {
        echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
        exit();
    }

    if (!isset($_SESSION['usuario_id'])) {
        echo json_encode(['success' => false, 'message' => 'Sessão inválida']);
        exit();
    }

    // Obter dados da requisição
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    if (!$data || !isset($data['action']) || $data['action'] !== 'renew') {
        echo json_encode(['success' => false, 'message' => 'Ação inválida']);
        exit();
    }

    // Renovar sessão
    $_SESSION['last_activity'] = time();

    // Atualizar no banco de dados
    $pdo = getPDOConnection();
    $stmt = $pdo->prepare("
        UPDATE sessoes_ativas 
        SET data_ultima_atividade = NOW() 
        WHERE usuario_id = ? AND ativo = 1
    ");
    $stmt->execute([$_SESSION['usuario_id']]);

    // Verificar se a sessão foi atualizada
    if ($stmt->rowCount() === 0) {
        // Sessão não encontrada no banco, pode ter expirado
        echo json_encode(['success' => false, 'message' => 'Sessão não encontrada']);
        exit();
    }

    // Calcular tempo restante
    $tempo_restante = 900 - (time() - $_SESSION['last_activity']); // 15 minutos

    echo json_encode([
        'success' => true,
        'message' => 'Sessão renovada com sucesso',
        'tempo_restante' => max(0, $tempo_restante),
        'nova_expiracao' => date('H:i:s', time() + $tempo_restante),
        'timestamp' => time()
    ]);

} catch (Exception $e) {
    error_log("Erro ao renovar sessão: " . $e->getMessage());
    
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno do servidor'
    ]);
}
?>