<?php
require_once 'config.php';

echo "<h1>Teste do Sistema AprendAli - Versão Corrigida</h1>";

// Teste 1: Verificar estrutura de pastas
echo "<h2>1. Estrutura de Diretórios</h2>";
$diretorios = ['api'];
foreach ($diretorios as $dir) {
    if (is_dir($dir)) {
        echo "✅ Diretório '$dir' existe<br>";
        echo "Permissão: " . substr(sprintf('%o', fileperms($dir)), -4) . "<br>";
    } else {
        echo "❌ Diretório '$dir' não encontrado<br>";
    }
}

// Teste 2: Verificar arquivos das APIs
echo "<h2>2. Arquivos das APIs</h2>";
$arquivos = [
    'api/teste.php',
    'api/cursos_venda.php', 
    'api/curso_detalhes.php'
];

foreach ($arquivos as $arquivo) {
    if (file_exists($arquivo)) {
        echo "✅ Arquivo '$arquivo' existe<br>";
        echo "Tamanho: " . filesize($arquivo) . " bytes<br>";
        echo "Permissão: " . substr(sprintf('%o', fileperms($arquivo)), -4) . "<br>";
    } else {
        echo "❌ Arquivo '$arquivo' não encontrado<br>";
    }
}

// Teste 3: Testar APIs localmente
echo "<h2>3. Teste Local das APIs</h2>";

// Simular requisição para cursos_venda.php
ob_start();
$_SERVER['REQUEST_METHOD'] = 'GET';
include 'api/cursos_venda.php';
$output = ob_get_clean();

if ($output) {
    $json = json_decode($output, true);
    if ($json && isset($json['success'])) {
        echo "✅ API cursos_venda.php funcionando<br>";
        echo "Resposta: " . ($json['success'] ? 'Sucesso' : 'Erro: ' . $json['error']) . "<br>";
    } else {
        echo "❌ API cursos_venda.php com erro de JSON<br>";
        echo "Output: " . htmlspecialchars(substr($output, 0, 200)) . "<br>";
    }
} else {
    echo "❌ API cursos_venda.php sem resposta<br>";
}

// Teste 4: Verificar produtos no banco
echo "<h2>4. Produtos no Banco</h2>";
try {
    $result = $conn->query("SELECT COUNT(*) as total FROM produtos_cursos WHERE ativo = 1");
    $total = $result->fetch_assoc()['total'];
    echo "Total de produtos ativos: $total<br>";
    
    if ($total == 0) {
        echo "⚠️ <strong>Problema encontrado:</strong> Nenhum produto cadastrado!<br>";
        echo "<a href='#' onclick=\"inserirProdutos()\">Clique aqui para inserir produtos de teste</a><br>";
    }
} catch (Exception $e) {
    echo "❌ Erro ao consultar produtos: " . $e->getMessage() . "<br>";
}

?>

<script>
function inserirProdutos() {
    if (confirm('Deseja inserir produtos de teste no banco de dados?')) {
        fetch('inserir_produtos.php', {method: 'POST'})
        .then(response => response.text())
        .then(data => {
            alert(data);
            location.reload();
        });
    }
}
</script>
