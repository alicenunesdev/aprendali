<?php
require_once 'config.php';

try {
    // Verificar se já existem produtos
    $result = $conn->query("SELECT COUNT(*) as total FROM produtos_cursos");
    $total = $result->fetch_assoc()['total'];
    
    if ($total > 0) {
        echo "Produtos já existem no banco de dados ($total produtos encontrados).";
        exit;
    }
    
    // Inserir produtos de teste
    $sql = "INSERT INTO produtos_cursos (nome, descricao, preco, professor_id, curso_id, ativo, data_criacao) VALUES
    ('Curso CBMERJ - Preparatório Completo', 'Curso completo para o Corpo de Bombeiros do Estado do Rio de Janeiro.', 299.90, 1, 2, 1, NOW()),
    ('Curso Sargento Músico - Teoria Musical', 'Prepare-se para o concurso de Sargento Músico com nosso curso especializado.', 199.90, 1, 3, 1, NOW()),
    ('Curso Teologia - Preparatório', 'Curso completo de Teologia com matérias específicas para concursos.', 149.90, 1, 4, 1, NOW())";
    
    if ($conn->query($sql)) {
        echo "✅ Produtos inseridos com sucesso! " . $conn->affected_rows . " produtos criados.";
    } else {
        echo "❌ Erro ao inserir produtos: " . $conn->error;
    }
    
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage();
}
?>
