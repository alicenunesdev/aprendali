<?php
ob_clean();
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
error_reporting(0);
ini_set('display_errors', 0);

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

try {
    require_once '../config.php';
    
    if (!$conn) {
        throw new Exception('Erro na conexão com banco de dados');
    }
    
    // Receber dados
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');
    $produto_id = (int)($_POST['produto_id'] ?? 0);
    
    // Validações
    if (empty($nome) || empty($email) || empty($produto_id)) {
        throw new Exception('Nome, email e produto são obrigatórios');
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Email inválido');
    }
    
    // Detectar todas as colunas existentes na tabela usuario
    $colunas_existentes = [];
    $result = $conn->query("SHOW COLUMNS FROM usuario");
    while ($row = $result->fetch_assoc()) {
        $colunas_existentes[] = $row['Field'];
    }
    
    // Verificar quais colunas opcionais existem
    $tem_telefone = in_array('telefone', $colunas_existentes);
    $tem_cpf = in_array('cpf', $colunas_existentes);
    $tem_tipo = in_array('tipo', $colunas_existentes);
    $tem_ativo = in_array('ativo', $colunas_existentes);
    
    // Buscar produto
    $sql = "SELECT pc.*, c.id as curso_id, c.nome as curso_nome, u.nome as professor_nome
            FROM produtos_cursos pc 
            LEFT JOIN cursos c ON pc.curso_id = c.id 
            LEFT JOIN usuario u ON pc.professor_id = u.id 
            WHERE pc.id = ? AND pc.ativo = 1";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $produto_id);
    $stmt->execute();
    $produto = $stmt->get_result()->fetch_assoc();
    
    if (!$produto) {
        throw new Exception('Produto não encontrado');
    }
    
    // Verificar se usuário existe
    $sql = "SELECT id FROM usuario WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $usuario_existente = $stmt->get_result()->fetch_assoc();
    
    if ($usuario_existente) {
        $usuario_id = $usuario_existente['id'];
        $senha_temporaria = null;
        $usuario_novo = false;
    } else {
        // Criar usuário com campos dinâmicos
        $senha_temporaria = bin2hex(random_bytes(4));
        $senha_hash = password_hash($senha_temporaria, PASSWORD_DEFAULT);
        
        // Campos obrigatórios que sempre devem existir
        $campos = ['nome', 'email', 'senha'];
        $valores = [$nome, $email, $senha_hash];
        $tipos = 'sss';
        
        // Adicionar campos opcionais se existirem
        if ($tem_telefone && !empty($telefone)) {
            $campos[] = 'telefone';
            $valores[] = $telefone;
            $tipos .= 's';
        }
        
        if ($tem_cpf && !empty($cpf)) {
            $campos[] = 'cpf';
            $valores[] = $cpf;
            $tipos .= 's';
        }
        
        if ($tem_tipo) {
            $campos[] = 'tipo';
            $valores[] = 'aluno';
            $tipos .= 's';
        }
        
        if ($tem_ativo) {
            $campos[] = 'ativo';
            $valores[] = 1;
            $tipos .= 'i';
        }
        
        // Construir SQL dinamicamente
        $campos_sql = implode(', ', $campos);
        $placeholders = str_repeat('?,', count($campos) - 1) . '?';
        
        $sql = "INSERT INTO usuario ($campos_sql) VALUES ($placeholders)";
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            throw new Exception('Erro ao preparar inserção: ' . $conn->error);
        }
        
        $stmt->bind_param($tipos, ...$valores);
        
        if (!$stmt->execute()) {
            throw new Exception('Erro ao criar usuário: ' . $stmt->error);
        }
        
        $usuario_id = $conn->insert_id;
        $usuario_novo = true;
    }
    
    // Registrar venda
    $sql = "INSERT INTO vendas (usuario_id, produto_id, valor, status, metodo_pagamento, data_venda) 
            VALUES (?, ?, ?, 'aprovado', 'teste_landing', NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('iid', $usuario_id, $produto_id, $produto['preco']);
    
    if (!$stmt->execute()) {
        throw new Exception('Erro ao registrar venda: ' . $stmt->error);
    }
    
    $venda_id = $conn->insert_id;
    
    // Liberar acesso ao curso (se existir)
    if (!empty($produto['curso_id'])) {
        // Verificar e inserir em acessos_liberados se existir
        $tabelas = $conn->query("SHOW TABLES LIKE 'acessos_liberados'");
        if ($tabelas->num_rows > 0) {
            $sql = "INSERT INTO acessos_liberados (usuario_id, curso_id, professor_id, venda_id, data_liberacao) 
                    VALUES (?, ?, ?, ?, NOW())";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('iiii', $usuario_id, $produto['curso_id'], $produto['professor_id'], $venda_id);
            $stmt->execute();
        }
        
        // Verificar e inserir em aluno_cursos se existir
        $tabelas = $conn->query("SHOW TABLES LIKE 'aluno_cursos'");
        if ($tabelas->num_rows > 0) {
            $sql = "INSERT INTO aluno_cursos (user_id, curso_id, ativo) 
                    VALUES (?, ?, 1) 
                    ON DUPLICATE KEY UPDATE ativo = 1";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('ii', $usuario_id, $produto['curso_id']);
            $stmt->execute();
        }
    }
    
    // Registrar email (se tabela existir)
    $tabelas = $conn->query("SHOW TABLES LIKE 'emails_enviados'");
    if ($tabelas->num_rows > 0) {
        $sql = "INSERT INTO emails_enviados (usuario_id, venda_id, tipo, assunto, conteudo, status) 
                VALUES (?, ?, 'boas_vindas', 'Compra Realizada - Teste', 'Email de confirmação', 'enviado')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ii', $usuario_id, $venda_id);
        $stmt->execute();
    }
    
    // Resposta de sucesso
    echo json_encode([
        'success' => true,
        'message' => 'Compra realizada com sucesso!',
        'data' => [
            'usuario_id' => $usuario_id,
            'venda_id' => $venda_id,
            'curso_nome' => $produto['curso_nome'] ?? $produto['nome'],
            'valor_pago' => (float)$produto['preco'],
            'usuario_novo' => $usuario_novo,
            'senha_temporaria' => $senha_temporaria,
            'colunas_detectadas' => [
                'telefone' => $tem_telefone,
                'cpf' => $tem_cpf,
                'tipo' => $tem_tipo,
                'ativo' => $tem_ativo
            ]
        ]
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}

exit;
?>
