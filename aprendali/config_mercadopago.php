<?php
// config_mercadopago.php

// SUAS CREDENCIAIS DE TESTE
define('MP_ACCESS_TOKEN_TEST', 'TEST-5157833387612118-090210-f997405c9fc23e8bdeec4fa85ab0a560-584795778');
define('MP_PUBLIC_KEY_TEST', 'TEST-003aae53-de01-4cd0-9118-b15e52effd66');
define('MP_USER_ID', '584795778');
define('MP_APP_ID', '5157833387612118');

// CREDENCIAIS DE PRODUÇÃO (quando for para produção)
define('MP_ACCESS_TOKEN_PROD', 'APP_USR-XXXX-XXXX-XXXX-XXXX');
define('MP_PUBLIC_KEY_PROD', 'APP_USR-XXXX-XXXX-XXXX-XXXX');

// Define se está em modo de teste ou produção
define('MP_TEST_MODE', true);

// Retorna as credenciais baseado no modo
function getMercadoPagoCredentials() {
    if (MP_TEST_MODE) {
        return [
            'access_token' => MP_ACCESS_TOKEN_TEST,
            'public_key' => MP_PUBLIC_KEY_TEST,
            'user_id' => MP_USER_ID,
            'app_id' => MP_APP_ID
        ];
    } else {
        return [
            'access_token' => MP_ACCESS_TOKEN_PROD,
            'public_key' => MP_PUBLIC_KEY_PROD
        ];
    }
}
?>
