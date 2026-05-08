<?php
require_once 'config.php';

echo "<h2>Teste de Salvamento</h2>";

// Últimos vídeos
$sql = "SELECT * FROM videos_youtube ORDER BY id DESC LIMIT 3";
$result = $conn->query($sql);
echo "<h3>Últimos Vídeos:</h3>";
while ($row = $result->fetch_assoc()) {
    echo "<p>ID: {$row['id']} - {$row['titulo']}</p>";
    
    // Verificar resumo
    $sql2 = "SELECT * FROM resumos_videos WHERE video_id = {$row['id']}";
    $res2 = $conn->query($sql2);
    if ($res2->num_rows > 0) {
        $resumo = $res2->fetch_assoc();
        echo "<p>✅ RESUMO: " . substr($resumo['resumo_texto'], 0, 50) . "...</p>";
    } else {
        echo "<p>❌ Sem resumo</p>";
    }
    
    // Verificar exercícios
    $sql3 = "SELECT COUNT(*) as total FROM exercicios_videos WHERE video_id = {$row['id']}";
    $res3 = $conn->query($sql3);
    $total = $res3->fetch_assoc()['total'];
    echo "<p>📝 EXERCÍCIOS: {$total}</p><hr>";
}
?>
