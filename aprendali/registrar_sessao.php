<?php
session_start();
include 'db.php';

if ($_POST['tempo_sessao'] && $_POST['curso_id'] && $_SESSION['usuario_id']) {
    $pdo = getPDOConnection();
    
    $stmt = $pdo->prepare("INSERT INTO sessoes_estudo (user_id, curso_id, tempo_sessao, data_sessao) 
                          VALUES (?, ?, ?, NOW())");
    $stmt->execute([$_SESSION['usuario_id'], $_POST['curso_id'], $_POST['tempo_sessao']]);
}
?>
