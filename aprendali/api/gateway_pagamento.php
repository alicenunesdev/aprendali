<?php
class GatewayPagamento {
    private $clientId;
    private $clientSecret;
    private $sandbox;
    
    public function __construct() {
        // Configurações do gateway (exemplo: Gerencianet)
        $this->clientId = 'SEU_CLIENT_ID_AQUI';
        $this->clientSecret = 'SEU_CLIENT_SECRET_AQUI';
        $this->sandbox = true; // false em produção
    }
    
    private function obterAccessToken() {
        $url = $this->sandbox 
            ? 'https://api-pix-h.gerencianet.com.br/oauth/token'
            : 'https://api-pix.gerencianet.com.br/oauth/token';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_USERPWD, $this->clientId . ":" . $this->clientSecret);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, '{"grant_type": "client_credentials"}');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);
        
        $data = json_decode($response, true);
        return $data['access_token'] ?? null;
    }
    
    public function criarCobrancaPIX($valor, $dadosCliente, $vendaId) {
        $accessToken = $this->obterAccessToken();
        if (!$accessToken) {
            return ['success' => false, 'error' => 'Erro ao obter token'];
        }

        $url = $this->sandbox
            ? 'https://api-pix-h.gerencianet.com.br/v2/cob'
            : 'https://api-pix.gerencianet.com.br/v2/cob';

        $payload = [
            "calendario" => ["expiracao" => 3600],
            "devedor" => [
                "cpf" => preg_replace('/\D/', '', $dadosCliente['cpf']),
                "nome" => $dadosCliente['nome']
            ],
            "valor" => ["original" => number_format($valor, 2, '.', '')],
            "chave" => "sua-chave-pix@email.com",
            "solicitacaoPagador" => "Pagamento AprendAli - Pedido #$vendaId"
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $accessToken",
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);
        
        if (isset($data['loc']['id'])) {
            $qrcode = $this->gerarQRCode($data['loc']['id'], $accessToken);
            return [
                'success' => true,
                'txid' => $data['txid'],
                'qrcode' => $qrcode['qrcode'] ?? '',
                'qrcode_image' => $qrcode['imagemQrcode'] ?? '',
                'expiracao' => date('Y-m-d H:i:s', time() + 3600)
            ];
        }
        
        return ['success' => false, 'error' => 'Erro ao criar cobrança PIX'];
    }
    
    private function gerarQRCode($locId, $accessToken) {
        $url = $this->sandbox
            ? "https://api-pix-h.gerencianet.com.br/v2/loc/$locId/qrcode"
            : "https://api-pix.gerencianet.com.br/v2/loc/$locId/qrcode";

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $accessToken",
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        return json_decode($response, true);
    }
    
    public function criarBoleto($valor, $dadosCliente, $vendaId) {
        $accessToken = $this->obterAccessToken();
        
        // Implementar lógica do boleto similar ao PIX
        return [
            'success' => true,
            'linha_digitavel' => '00190.00009 02345.678901 23456.789012 3 99990000000' . str_pad($valor * 100, 8, '0', STR_PAD_LEFT),
            'vencimento' => date('Y-m-d', strtotime('+3 days')),
            'valor' => $valor,
            'url_boleto' => 'https://exemplo.com/boleto/' . $vendaId
        ];
    }
    
    public function processarCartao($dadosCartao, $valor, $dadosCliente) {
        // Implementar integração com gateway de cartão
        // Retorna status da transação
        return [
            'success' => true,
            'status' => 'aprovado',
            'transaction_id' => 'TXN' . time(),
            'valor' => $valor
        ];
    }
}
?>
