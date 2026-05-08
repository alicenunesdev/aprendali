<?php
// Ativar logs de erro para debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Headers JSON
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

// Função de log para debug
function logDebug($message) {
    error_log(date('[Y-m-d H:i:s] ') . "CURSOS_GRATUITOS: " . $message);
}

try {
    logDebug('API iniciada');
    
    // Verificar se config.php existe
    $configPath = '../config.php';
    if (!file_exists($configPath)) {
        throw new Exception('Arquivo config.php não encontrado no caminho: ' . $configPath);
    }
    
    // Incluir configuração
    require_once $configPath;
    logDebug('Config carregado');
    
    // Verificar conexão
    if (!isset($conn)) {
        throw new Exception('Variável $conn não foi definida no config.php');
    }
    
    if ($conn->connect_error) {
        throw new Exception('Erro de conexão MySQL: ' . $conn->connect_error);
    }
    
    logDebug('Conexão MySQL OK');
    
    // Definir charset
    $conn->set_charset('utf8mb4');
    
    // Primeiro, verificar a estrutura da tabela
    $checkTable = "DESCRIBE cursos_gratuitos";
    $tableResult = $conn->query($checkTable);
    
    if (!$tableResult) {
        throw new Exception('Tabela cursos_gratuitos não existe: ' . $conn->error);
    }
    
    $columns = [];
    while ($row = $tableResult->fetch_assoc()) {
        $columns[] = $row['Field'];
    }
    
    logDebug('Colunas disponíveis: ' . implode(', ', $columns));
    
    // Query adaptada baseada nas colunas existentes
    $sql = "SELECT 
                cg.id,
                cg.titulo,
                cg.descricao,
                cg.categoria,
                cg.nivel,
                cg.thumbnail,
                cg.total_aulas,
                COALESCE(u.nome, 'Professor') as professor_nome,
                u.id as professor_id
            FROM cursos_gratuitos cg
            LEFT JOIN usuario u ON cg.professor_id = u.id
            WHERE cg.ativo = 1
            ORDER BY cg.id DESC
            LIMIT 50";
    
    logDebug('Executando query adaptada...');
    
    $result = $conn->query($sql);
    
    if (!$result) {
        throw new Exception('Erro na query SQL: ' . $conn->error);
    }
    
    logDebug('Query executada com sucesso');
    
    $cursos = [];
    while ($row = $result->fetch_assoc()) {
        // Validar thumbnail
        $thumbnail = null;
        if (!empty($row['thumbnail']) && filter_var($row['thumbnail'], FILTER_VALIDATE_URL)) {
            $thumbnail = $row['thumbnail'];
        }
        
        $cursos[] = [
            'id' => (int)$row['id'],
            'titulo' => $row['titulo'] ?? 'Curso sem título',
            'nome' => $row['titulo'] ?? 'Curso sem título',
            'descricao' => $row['descricao'] ?? 'Descrição não disponível',
            'categoria' => $row['categoria'] ?? 'geral',
            'nivel' => $row['nivel'] ?? 'basico',
            'thumbnail' => $thumbnail,
            'total_aulas' => (int)($row['total_aulas'] ?? 0),
            'duracao_total' => '2h', // Padrão por enquanto
            'carga_horaria' => '2h',
            'professor_nome' => $row['professor_nome'] ?? 'Professor',
            'professor_id' => $row['professor_id'],
            'created_at' => date('Y-m-d H:i:s') // Valor padrão
        ];
    }
    
    logDebug(count($cursos) . ' cursos encontrados');
    
    // Resposta de sucesso
    echo json_encode([
        'success' => true,
        'data' => $cursos,
        'total' => count($cursos),
        'message' => count($cursos) . ' cursos encontrados',
        'timestamp' => date('Y-m-d H:i:s'),
        'columns_found' => $columns
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    logDebug('ERRO: ' . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'data' => [],
        'total' => 0,
        'timestamp' => date('Y-m-d H:i:s'),
        'debug' => [
            'file' => __FILE__,
            'line' => $e->getLine(),
            'available_columns' => isset($columns) ? $columns : 'N/A'
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
?>
