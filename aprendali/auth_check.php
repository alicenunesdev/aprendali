<?php
function verificarAcessoCurso($usuario_id, $curso_id) {
    global $conn;
    
    // Verificar se tem acesso liberado
    $sql = "SELECT al.*, c.nome as curso_nome, p.nome as professor_nome 
            FROM acessos_liberados al 
            JOIN cursos c ON al.curso_id = c.id 
            JOIN usuario p ON al.professor_id = p.id 
            WHERE al.usuario_id = ? AND al.curso_id = ? AND al.ativo = 1";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $usuario_id, $curso_id);
    $stmt->execute();
    $acesso = $stmt->get_result()->fetch_assoc();
    
    return $acesso;
}

function listarCursosUsuario($usuario_id) {
    global $conn;
    
    $sql = "SELECT DISTINCT c.*, p.nome as professor_nome, al.data_liberacao 
            FROM cursos c 
            JOIN acessos_liberados al ON c.id = al.curso_id 
            JOIN usuario p ON al.professor_id = p.id 
            WHERE al.usuario_id = ? AND al.ativo = 1 
            ORDER BY al.data_liberacao DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $usuario_id);
    $stmt->execute();
    
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function verificarPermissaoSimulado($usuario_id, $simulado_id) {
    global $conn;
    
    $sql = "SELECT s.*, al.ativo as acesso_ativo 
            FROM simulados s 
            JOIN acessos_liberados al ON s.curso_id = al.curso_id 
            WHERE al.usuario_id = ? AND s.id = ? AND al.ativo = 1";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $usuario_id, $simulado_id);
    $stmt->execute();
    
    return $stmt->get_result()->fetch_assoc();
}

function buscarUsuarioPorEmail($email) {
    global $conn;
    
    $sql = "SELECT id, nome, email FROM usuario WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    
    return $stmt->get_result()->fetch_assoc();
}

function criarNovoUsuario($dados) {
    global $conn;
    
    $nome = $dados['nome'];
    $email = $dados['email'];
    $senha_hash = $dados['senha_hash'];
    $telefone = $dados['telefone'] ?? '';
    $cpf = $dados['cpf'] ?? '';
    $tipo = $dados['tipo'] ?? 'aluno';
    
    $sql = "INSERT INTO usuario (nome, email, senha, telefone, cpf, tipo, ativo) 
            VALUES (?, ?, ?, ?, ?, ?, 1)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssssss', $nome, $email, $senha_hash, $telefone, $cpf, $tipo);
    $stmt->execute();
    
    return $conn->insert_id;
}
?>
