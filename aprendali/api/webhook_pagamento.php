<?php
require_once '../config.php';

// Webhook para receber notificações de pagamento aprovado
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Verificar assinatura do webhook (implementar conforme gateway)
if (verificarAssinatura($data)) {
    $txid = $data['txid'] ?? null;
    $status = $data['status'] ?? null;
    
    if ($status === 'CONCLUIDA' || $status === 'aprovado') {
        // Buscar venda pelo transaction_id
        $sql = "SELECT v.*, pc.curso_id, pc.professor_id, u.nome, u.email 
                FROM vendas v 
                JOIN produtos_cursos pc ON v.produto_id = pc.id 
                JOIN usuario u ON v.usuario_id = u.id 
                WHERE JSON_EXTRACT(v.dados_pagamento, '$.txid') = ? AND v.status = 'pendente'";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('s', $txid);
        $stmt->execute();
        $venda = $stmt->get_result()->fetch_assoc();
        
        if ($venda) {
            // Atualizar status da venda
            $sql = "UPDATE vendas SET status = 'aprovado', data_aprovacao = NOW() WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('i', $venda['id']);
            $stmt->execute();
            
            // Liberar acesso
            liberarAcesso($conn, $venda['usuario_id'], $venda['curso_id'], $venda['professor_id'], $venda['id']);
            
            // Enviar email
            $dadosPessoais = ['nome' => $venda['nome'], 'email' => $venda['email']];
            $curso = ['nome' => $venda['nome']]; // nome do produto
            enviarEmailAcesso($dadosPessoais, $curso);
            
            echo json_encode(['success' => true]);
        }
    }
}

function verificarAssinatura($data) {
    // Implementar verificação de assinatura conforme documentação do gateway
    return true; // Simplificado para exemplo
}

echo json_encode(['success' => false]);
?>
