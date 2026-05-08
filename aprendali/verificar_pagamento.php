<?php
/**
 * Verificador de Status de Pagamento PIX
 * Usado para polling do status do pagamento
 */

require_once 'vendor/autoload.php';
require_once 'config.php';

use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Payment\PaymentClient;

MercadoPagoConfig::setAccessToken('TEST-5157833387612118-090210-f997405c9fc23e8bdeec4fa85ab0a560-584795778');

header('Content-Type: application/json');

if (!isset($_GET['payment_id'])) {
    echo json_encode(['success' => false, 'message' => 'Payment ID não fornecido']);
    exit;
}

try {
    $payment_id = $_GET['payment_id'];
    $client = new PaymentClient();
    $payment = $client->get($payment_id);
    
    // Atualizar status no banco se foi aprovado
    if ($payment->status === 'approved') {
        $stmt = $conn->prepare("UPDATE vendas SET status = 'aprovado', mp_status = ? WHERE mp_payment_id = ?");
        $stmt->bind_param('ss', $payment->status, $payment_id);
        $stmt->execute();
        
        // Log da aprovação
        $stmt = $conn->prepare("
            INSERT INTO pagamentos_log (mp_payment_id, evento, dados, ip_address) 
            VALUES (?, 'payment_approved', ?, ?)
        ");
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $log_data = json_encode(['status' => $payment->status, 'verified_at' => date('Y-m-d H:i:s')]);
        $stmt->bind_param('sss', $payment_id, $log_data, $ip_address);
        $stmt->execute();
    }
    
    echo json_encode([
        'success' => true,
        'status' => $payment->status,
        'payment_id' => $payment_id
    ]);
    
} catch (Exception $e) {
    error_log("Erro ao verificar pagamento: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
