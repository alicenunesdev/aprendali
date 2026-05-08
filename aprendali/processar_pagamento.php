<?php
/**
 * Processador de Pagamentos - Mercado Pago v2
 * Suporta tanto cartão de crédito quanto PIX
 * 
 * @author AprendAli
 * @version 2.0
 * @date 02/09/2025
 */

// Incluir dependências
require_once 'vendor/autoload.php';
require_once 'config.php'; // Sua configuração de banco de dados

use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Payment\PaymentClient;
use MercadoPago\Exceptions\MPApiException;

// ===== CONFIGURAÇÕES =====
// IMPORTANTE: Substitua pelo seu Access Token REAL
MercadoPagoConfig::setAccessToken('TEST-5157833387612118-090210-f997405c9fc23e8bdeec4fa85ab0a560-584795778');

// Headers para API
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Verificar método HTTP
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false, 
        'message' => 'Método não permitido'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    // ===== LOG DE ENTRADA =====
    $input = file_get_contents('php://input');
    error_log("PAGAMENTO INICIADO: " . date('Y-m-d H:i:s') . " - IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    error_log("DADOS RECEBIDOS: " . $input);

    // ===== VALIDAÇÕES INICIAIS =====
    if (!$conn) {
        throw new Exception('Erro na conexão com banco de dados');
    }

    $dados = json_decode($input, true);
    
    if (!$dados) {
        throw new Exception('Dados JSON inválidos ou vazios');
    }

    // ===== VALIDAÇÃO DOS DADOS OBRIGATÓRIOS =====
    $requiredFields = ['nome', 'email', 'cpf', 'curso_id', 'payment_method', 'transaction_amount'];
    foreach ($requiredFields as $field) {
        if (empty($dados[$field])) {
            throw new Exception("Campo obrigatório '$field' não fornecido");
        }
    }

    // ===== EXTRAIR E LIMPAR DADOS =====
    $nome = trim($dados['nome']);
    $email = trim($dados['email']);
    $telefone = trim($dados['telefone'] ?? '');
    $cpf = preg_replace('/[^0-9]/', '', $dados['cpf']);
    $curso_id = (int)$dados['curso_id'];
    $curso_nome = $dados['curso_nome'] ?? 'Curso AprendAli';
    $payment_method = $dados['payment_method'];
    $transaction_amount = (float)$dados['transaction_amount'];

    // ===== VALIDAÇÕES DE FORMATO =====
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('E-mail inválido');
    }

    if (strlen($cpf) !== 11) {
        throw new Exception('CPF deve ter exatamente 11 dígitos');
    }

    if ($transaction_amount <= 0) {
        throw new Exception('Valor da transação deve ser maior que zero');
    }

    if (!in_array($payment_method, ['card', 'pix'])) {
        throw new Exception('Método de pagamento inválido');
    }

    error_log("DADOS VALIDADOS - Método: $payment_method, Valor: $transaction_amount, Email: $email");

    // ===== INICIALIZAR CLIENT MERCADO PAGO =====
    $client = new PaymentClient();
    $payment_status = '';
    $payment_id = '';
    $qr_code = null;
    $qr_code_base64 = null;

    // ===== PROCESSAMENTO BASEADO NO MÉTODO =====
    if ($payment_method === 'card') {
        // ===== PAGAMENTO COM CARTÃO =====
        error_log("PROCESSANDO PAGAMENTO COM CARTÃO");
        
        $token = $dados['token'] ?? '';
        $payment_method_id = $dados['payment_method_id'] ?? '';
        $issuer_id = $dados['issuer_id'] ?? '';
        $installments = (int)($dados['installments'] ?? 1);
        $cardholder_name = trim($dados['cardholderName'] ?? $nome);
        
        // Validações específicas do cartão
        if (empty($token)) {
            throw new Exception('Token do cartão não fornecido');
        }
        
        if (empty($payment_method_id)) {
            throw new Exception('Método de pagamento do cartão não identificado');
        }
        
        if (empty($cardholder_name)) {
            throw new Exception('Nome do portador do cartão é obrigatório');
        }
        
        // Montar request para o Mercado Pago
        $request = [
            "transaction_amount" => $transaction_amount,
            "token" => $token,
            "description" => "AprendAli - " . $curso_nome,
            "installments" => $installments,
            "payment_method_id" => $payment_method_id,
            "issuer_id" => $issuer_id,
            "payer" => [
                "email" => $email,
                "first_name" => $nome,
                "identification" => [
                    "type" => "CPF",
                    "number" => $cpf
                ]
            ],
            "additional_info" => [
                "items" => [
                    [
                        "id" => (string)$curso_id,
                        "title" => $curso_nome,
                        "description" => "Curso preparatório - " . $curso_nome,
                        "quantity" => 1,
                        "unit_price" => $transaction_amount
                    ]
                ],
                "payer" => [
                    "first_name" => $nome,
                    "last_name" => "",
                    "phone" => [
                        "area_code" => "",
                        "number" => $telefone
                    ]
                ]
            ]
        ];
        
        error_log("REQUEST CARTÃO: " . json_encode($request));
        
        // Enviar para Mercado Pago
        $payment = $client->create($request);
        
        error_log("RESPOSTA MP CARTÃO: " . json_encode($payment));
        
        // Verificar se foi aprovado
        if ($payment->status !== 'approved') {
            $error_msg = 'Pagamento não aprovado. Status: ' . $payment->status;
            if (isset($payment->status_detail)) {
                $error_msg .= '. Detalhe: ' . $payment->status_detail;
            }
            throw new Exception($error_msg);
        }
        
        $payment_status = $payment->status;
        $payment_id = $payment->id;
        
        error_log("CARTÃO APROVADO - ID: $payment_id");
        
    } else {
        // ===== PAGAMENTO COM PIX =====
        error_log("PROCESSANDO PAGAMENTO COM PIX");
        
        $request = [
            "transaction_amount" => $transaction_amount,
            "description" => "AprendAli - " . $curso_nome . " (PIX - 5% desconto)",
            "payment_method_id" => "pix",
            "payer" => [
                "email" => $email,
                "first_name" => $nome,
                "identification" => [
                    "type" => "CPF",
                    "number" => $cpf
                ]
            ],
            "additional_info" => [
                "items" => [
                    [
                        "id" => (string)$curso_id,
                        "title" => $curso_nome . " (PIX)",
                        "description" => "Curso preparatório com desconto PIX - " . $curso_nome,
                        "quantity" => 1,
                        "unit_price" => $transaction_amount
                    ]
                ]
            ]
        ];
        
        error_log("REQUEST PIX: " . json_encode($request));
        
        // Enviar para Mercado Pago
        $payment = $client->create($request);
        
        error_log("RESPOSTA MP PIX: " . json_encode($payment));
        
        $payment_status = $payment->status; // 'pending' para PIX
        $payment_id = $payment->id;
        
        // Extrair dados do PIX
        if (isset($payment->point_of_interaction->transaction_data)) {
            $transaction_data = $payment->point_of_interaction->transaction_data;
            $qr_code = $transaction_data->qr_code ?? null;
            $qr_code_base64 = $transaction_data->qr_code_base64 ?? null;
            
            error_log("PIX GERADO - ID: $payment_id, QR Code: " . ($qr_code ? 'SIM' : 'NÃO'));
        }
    }

    // ===== GERENCIAMENTO DE USUÁRIOS =====
    error_log("VERIFICANDO/CRIANDO USUÁRIO");
    
    // Verificar se usuário existe
    $stmt = $conn->prepare("SELECT id FROM usuario WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $usuario_existente = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($usuario_existente) {
        $usuario_id = $usuario_existente['id'];
        $senha_temporaria = null;
        $usuario_novo = false;
        error_log("USUÁRIO EXISTENTE - ID: $usuario_id");
    } else {
        // Criar novo usuário
        $senha_temporaria = bin2hex(random_bytes(4)); // 8 caracteres
        $senha_hash = password_hash($senha_temporaria, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO usuario (nome, email, senha, telefone, cpf, perfil, ativo, data_criacao) VALUES (?, ?, ?, ?, ?, 'aluno', 1, NOW())");
        $stmt->bind_param('sssss', $nome, $email, $senha_hash, $telefone, $cpf);
        
        if (!$stmt->execute()) {
            throw new Exception('Erro ao criar usuário: ' . $stmt->error);
        }
        
        $usuario_id = $conn->insert_id;
        $stmt->close();
        $usuario_novo = true;
        
        error_log("USUÁRIO CRIADO - ID: $usuario_id, Senha temp: $senha_temporaria");
    }

    // ===== REGISTRO DA VENDA =====
    error_log("REGISTRANDO VENDA");
    
    $venda_status = ($payment_method === 'pix') ? 'pendente' : 'aprovado';
