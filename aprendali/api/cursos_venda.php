<?php
// Definir headers antes de qualquer saída
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Responder a requisições OPTIONS
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Incluir configuração do banco
$config_path = '../config.php';
if (!file_exists($config_path)) {
    echo json_encode([
        'success' => false,
        'error' => 'Arquivo config.php não encontrado',
        'path' => $config_path
    ]);
    exit;
}

require_once $config_path;

try {
    // Verificar conexão
    if (!isset($conn) || !$conn) {
        throw new Exception('Conexão com banco de dados não estabelecida');
    }

    // Query simplificada para teste
    $sql = "SELECT 
                pc.id,
                pc.nome,
                pc.descricao,
                pc.preco,
                pc.data_criacao
            FROM produtos_cursos pc 
            WHERE pc.ativo = 1
            ORDER BY pc.data_criacao DESC";
    
    $result = $conn->query($sql);
    
    if (!$result) {
        throw new Exception("Erro na consulta SQL: " . $conn->error);
    }
    
    $cursos = [];
    
    while ($row = $result->fetch_assoc()) {
        $cursos[] = [
            'id' => (int)$row['id'],
            'nome' => $row['nome'],
            'descricao' => $row['descricao'],
            'preco' => (float)$row['preco'],
            'professor_nome' => 'Professor Especialista',
            'total_materias' => 5,
            'total_alunos' => 0,
            'total_simulados' => 3,
            'carga_horaria' => 40,
            'data_criacao' => $row['data_criacao']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'data' => $cursos,
        'total' => count($cursos),
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'data' => []
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}
?>
