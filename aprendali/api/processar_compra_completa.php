<?php
require_once '../config.php';
require_once 'email_functions.php';
header('Content-Type: application/json; charset=utf-8');

ob_clean();
error_reporting(0);
ini_set('display_errors', 0);

try {
    // Receber os dados do front-end JSON
    $input = file_get_contents('php://input');
    $dadosCompra = json_decode($input, true);

    if (!$dadosCompra) throw new Exception('Dados de compra não recebidos');

    $curso      = $dadosCompra['curso'] ?? null;
    $dadosPessoais = $dadosCompra['dadosPessoais'] ?? null;
    $tipoPlano  = $dadosCompra['tipoPlano'] ?? 'avulso';
    $metodoPagamento = $dadosCompra['metodoPagamento'] ?? null;
    $valorFinal = $dadosCompra['valorFinal'] ?? 0;

    if (!$curso || !$dadosPessoais || !$metodoPagamento) throw new Exception('Dados obrigatórios não informados');

    // Checar se usuário existe
    $sql = "SELECT id FROM usuario WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $dadosPessoais['email']);
    $stmt->execute();
    $usuario_existente = $stmt->get_result()->fetch_assoc();

    if ($usuario_existente) {
        $usuario_id = $usuario_existente['id'];
        $senha_temporaria = null;
        $usuario_novo = false;
    } else {
        $senha_temporaria = bin2hex(random_bytes(4));
        $senha_hash = password_hash($senha_temporaria, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuario (nome, email, senha, telefone, cpf, tipo, ativo) VALUES (?, ?, ?, ?, ?, 'aluno', 1)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            'sssss',
            $dadosPessoais['nome'],
            $dadosPessoais['email'],
            $senha_hash,
            $dadosPessoais['telefone'],
            $dadosPessoais['cpf']
        );
        if (!$stmt->execute()) throw new Exception('Erro ao criar usuário: ' . $stmt->error);
        $usuario_id = $conn->insert_id;
        $usuario_novo = true;
    }

    // Registrar venda
    $sql = "INSERT INTO vendas (usuario_id, produto_id, valor, tipo_pagamento, status, data_venda)
            VALUES (?, ?, ?, ?, 'aprovado', NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('iids', $usuario_id, $curso['id'], $valorFinal, $metodoPagamento);
    if (!$stmt->execute()) throw new Exception('Erro ao registrar venda: ' . $stmt->error);
    $venda_id = $conn->insert_id;

    // Liberar acesso ao curso
    $sql = "INSERT INTO acessos_liberados (usuario_id, curso_id, professor_id, venda_id)
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $prof_id = $curso['professor_id'] ?? 1;
    $stmt->bind_param('iiii', $usuario_id, $curso['curso_id'], $prof_id, $venda_id);
    $stmt->execute();

    // Enviar e-mail automático com acesso
    enviarEmailBoasVindas(
        $dadosPessoais['nome'],
        $dadosPessoais['email'],
        $senha_temporaria,
        $curso['nome']
    );

    // Exemplo para instruções de pagamento (adeque se integração com gateway)
    $instrucoes = [
        'tipo' => $metodoPagamento,
        'valor' => $valorFinal,
        'venda_id' => $venda_id
    ];
    if ($metodoPagamento === 'pix') {
        $instrucoes['chave_pix'] = 'contato@aprendali.site';
        $instrucoes['codigo'] = 'PIX' . str_pad($venda_id, 6, '0', STR_PAD_LEFT);
    } elseif ($metodoPagamento === 'boleto') {
        $instrucoes['vencimento'] = date('d/m/Y', strtotime('+3 days'));
        $instrucoes['linha_digitavel'] = '00190.00009 02345.678901 23456.789012 3 99990000000' . str_pad($valorFinal * 100, 8, '0', STR_PAD_LEFT);
    }

    echo json_encode([
        'success' => true,
        'message' => 'Acesso liberado! Verifique seu e-mail.',
        'data' => [
            'venda_id' => $venda_id,
            'usuario_id' => $usuario_id,
            'usuario_novo' => $usuario_novo,
            'instrucoes_pagamento' => $instrucoes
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
