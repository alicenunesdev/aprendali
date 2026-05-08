<?php
// verificar_sistema.php
echo "<h2>🔧 Verificação Completa do Sistema</h2>";

// 1. Verificar PHP
echo "<h3>🐘 Configuração PHP</h3>";
echo "Versão PHP: " . phpversion() . "<br>";
echo "UTF-8 suportado: " . (extension_loaded('mbstring') ? "✅ Sim" : "❌ Não") . "<br>";
echo "MySQL suportado: " . (extension_loaded('mysqli') ? "✅ Sim" : "❌ Não") . "<br>";

// 2. Testar banco
require_once 'config.php';
echo "<h3>💾 Teste de Banco</h3>";
try {
    $result = $conn->query("SELECT COUNT(*) as total FROM cursos_gratuitos");
    $row = $result->fetch_assoc();
    echo "✅ Cursos cadastrados: " . $row['total'] . "<br>";
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "<br>";
}

// 3. Verificar APIs
echo "<h3>🔌 Teste de APIs</h3>";
$apis = [
    'admin_cursos_gratuitos.php',
    'salvar_curso_gratuito.php',
    'listar_professores.php'
];

foreach ($apis as $api) {
    if (file_exists("api/$api")) {
        echo "✅ $api existe<br>";
    } else {
        echo "❌ $api não encontrado<br>";
    }
}

// 4. Teste de inserção
echo "<h3>✏️ Teste de Inserção</h3>";
try {
    $sql = "INSERT INTO cursos_gratuitos (titulo, descricao, categoria, nivel) 
            VALUES ('Teste Sistema', 'Teste de inserção', 'programacao', 'basico')";
    
    if ($conn->query($sql)) {
        $id = $conn->insert_id;
        echo "✅ Inserção OK - ID: $id<br>";
        
        // Remover teste
        $conn->query("DELETE FROM cursos_gratuitos WHERE id = $id");
        echo "🗑️ Teste removido<br>";
    }
} catch (Exception $e) {
    echo "❌ Erro na inserção: " . $e->getMessage() . "<br>";
}
?>
