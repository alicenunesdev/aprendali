<?php
session_start();
include 'db.php';

if ($_POST['materia_id'] && $_POST['curso_id'] && $_POST['status'] && $_SESSION['usuario_id']) {
    $pdo = getPDOConnection();
    
    $stmt = $pdo->prepare("INSERT INTO historico_estudos (user_id, curso_id, materia_id, status, data_conclusao) 
                          VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$_SESSION['usuario_id'], $_POST['curso_id'], $_POST['materia_id'], $_POST['status']]);
}
?>
