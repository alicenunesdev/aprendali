<?php
session_start();
include 'db.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['usuario_id'];
$perfil = $_SESSION['perfil'] ?? $_SESSION['usuario_perfil'] ?? 'aluno';

// Buscar cursos do usuário
$cursos_usuario = [];

if ($perfil === 'professor') {
    // Para professores: buscar cursos que ele leciona
    $stmt = $conn->prepare("SELECT id, nome FROM cursos WHERE professor_id = ? ORDER BY nome");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $cursos_usuario = $result->fetch_all(MYSQLI_ASSOC);
} else {
    // Para alunos: buscar cursos matriculados
    $stmt = $conn->prepare("SELECT c.id, c.nome FROM cursos c 
                           JOIN aluno_cursos ac ON c.id = ac.curso_id 
                           WHERE ac.aluno_id = ? AND ac.ativo = 1 
                           ORDER BY c.nome");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $cursos_usuario = $result->fetch_all(MYSQLI_ASSOC);
}

// Curso selecionado
$curso_selecionado = null;
if (isset($_GET['curso']) && !empty($_GET['curso'])) {
    $curso_selecionado = intval($_GET['curso']);
    
    // Verificar se o usuário tem acesso a este curso
    $tem_acesso = false;
    foreach ($cursos_usuario as $curso) {
        if ($curso['id'] == $curso_selecionado) {
            $tem_acesso = true;
            break;
        }
    }
    
    if (!$tem_acesso) {
        $curso_selecionado = null;
    }
} else if (!empty($cursos_usuario)) {
    $curso_selecionado = $cursos_usuario[0]['id'];
}

// Buscar posts do curso
$posts = [];
if ($curso_selecionado) {
    $stmt = $conn->prepare("
        SELECT p.*, u.nome as autor_nome, u.perfil as autor_perfil,
               (SELECT COUNT(*) FROM forum_comentarios WHERE post_id = p.id AND ativo = 1) as total_comentarios,
               (SELECT COUNT(*) FROM forum_curtidas WHERE post_id = p.id) as total_curtidas,
               (SELECT COUNT(*) FROM forum_curtidas WHERE post_id = p.id AND user_id = ?) as usuario_curtiu
        FROM forum_posts p 
        JOIN usuario u ON p.user_id = u.id 
        WHERE p.curso_id = ? AND p.ativo = 1 
        ORDER BY 
            CASE WHEN p.tipo = 'anuncio' THEN 0 ELSE 1 END,
            p.data_criacao DESC 
        LIMIT 20
    ");
    $stmt->bind_param("ii", $user_id, $curso_selecionado);
    $stmt->execute();
    $result = $stmt->get_result();
    $posts = $result->fetch_all(MYSQLI_ASSOC);
}

// Buscar informações do curso
$curso_info = null;
if ($curso_selecionado) {
    $stmt = $conn->prepare("SELECT c.nome, u.nome as professor_nome 
                           FROM cursos c 
                           JOIN usuario u ON c.professor_id = u.id 
                           WHERE c.id = ?");
    $stmt->bind_param("i", $curso_selecionado);
    $stmt->execute();
    $result = $stmt->get_result();
    $curso_info = $result->fetch_assoc();
}

// Buscar participantes do curso
$participantes = [];
if ($curso_selecionado) {
    $stmt = $conn->prepare("
        SELECT DISTINCT u.id, u.nome, u.perfil 
        FROM usuario u 
        WHERE (u.id IN (SELECT aluno_id FROM aluno_cursos WHERE curso_id = ? AND ativo = 1) 
               OR u.id = (SELECT professor_id FROM cursos WHERE id = ?))
        ORDER BY u.perfil DESC, u.nome
    ");
    $stmt->bind_param("ii", $curso_selecionado, $curso_selecionado);
    $stmt->execute();
    $result = $stmt->get_result();
    $participantes = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Fórum - AprendaAli</title>
    <link rel="stylesheet" href="assets/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #ffffff;
            color: #2c3e50;
            line-height: 1.6;
            margin: 0;
            min-height: 100vh;
        }

        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 30px;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        /* Header do Fórum */
        .forum-header {
            text-align: center;
            background: #ffffff;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.06);
            border: 1px solid #e9ecef;
            margin-bottom: 20px;
        }

        .forum-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 15px;
            letter-spacing: -0.5px;
        }

        .forum-subtitle {
            font-size: 1.1rem;
            color: #6c757d;
            max-width: 600px;
            margin: 0 auto 30px auto;
            line-height: 1.7;
        }

        /* Seletor de Curso */
        .curso-selector {
            background: #ffffff;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid #e9ecef;
            margin-bottom: 30px;
        }

        .curso-selector h3 {
            color: #2c3e50;
            margin: 0 0 15px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .curso-selector h3::before {
            content: '';
            width: 4px;
            height: 20px;
            background: linear-gradient(135deg, #4A90E2, #357ABD);
            border-radius: 2px;
        }

        .curso-tabs {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .curso-tab {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            color: #6c757d;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .curso-tab.active {
            background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
            color: white;
            border-color: #4A90E2;
        }

        .curso-tab:hover {
            background: #e9ecef;
            color: #495057;
            text-decoration: none;
        }

        .curso-tab.active:hover {
            background: linear-gradient(135deg, #357ABD 0%, #2E6BA8 100%);
            color: white;
        }

        /* Container do Feed */
        .feed-container {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 30px;
        }

        .feed-main {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Criar Post */
        .criar-post {
            background: #ffffff;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid #e9ecef;
        }

        .criar-post-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .post-textarea {
            width: 100%;
            min-height: 80px;
            padding: 15px;
            border: 1px solid #e9ecef;
            border-radius: 12px;
            font-family: inherit;
            font-size: 0.95rem;
            resize: vertical;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        .post-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .post-tipos {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .tipo-btn {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .tipo-btn.active {
            background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
            color: white;
            border-color: #4A90E2;
        }

        .btn-publicar {
            background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-publicar:hover {
            background: linear-gradient(135deg, #357ABD 0%, #2E6BA8 100%);
            transform: translateY(-1px);
        }

        .btn-publicar:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* Posts do Feed */
        .post-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
            position: relative;
        }

        .post-card:hover {
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
        }

        /* Estilo especial para anúncios */
        .post-card.anuncio {
            border-left: 4px solid #FF6B35;
            background: linear-gradient(135deg, #fff8f5 0%, #ffffff 100%);
        }

        .post-card.anuncio::before {
            content: '📢';
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 1.2rem;
            opacity: 0.7;
        }

        .post-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .post-autor-info {
            flex: 1;
        }

        .post-autor-nome {
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .post-autor-perfil {
            font-size: 0.85rem;
            color: #6c757d;
            text-transform: capitalize;
        }

        .post-data {
            font-size: 0.8rem;
            color: #6c757d;
        }

        .tipo-anuncio {
            background: linear-gradient(135deg, #FF6B35 0%, #E65100 100%);
            color: white;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .tipo-pergunta {
            background: linear-gradient(135deg, #9C27B0 0%, #673AB7 100%);
            color: white;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .post-conteudo {
            margin-bottom: 20px;
            line-height: 1.6;
            color: #2c3e50;
        }

        .post-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #f1f3f5;
        }

        .post-stats {
            display: flex;
            gap: 20px;
            color: #6c757d;
            font-size: 0.9rem;
        }

        .post-actions-btns {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.85rem;
        }

        .action-btn:hover {
            background: #e9ecef;
        }

        .action-btn.liked {
            background: rgba(74, 144, 226, 0.1);
            color: #4A90E2;
            border-color: #4A90E2;
        }

        /* Sidebar */
        .feed-sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .sidebar-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid #e9ecef;
        }

        .sidebar-card h4 {
            color: #2c3e50;
            margin: 0 0 15px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Área exclusiva do professor */
        .professor-only {
            background: linear-gradient(135deg, #fff8f5 0%, #ffffff 100%);
            border-left: 4px solid #FF6B35;
        }

        .professor-only h4::before {
            content: '👨‍🏫';
            margin-right: 5px;
        }

        .participantes-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .participante-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
            border-radius: 8px;
            transition: background 0.3s ease;
        }

        .participante-item:hover {
            background: #f8f9fa;
        }

        .participante-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .participante-info {
            flex: 1;
        }

        .participante-nome {
            font-weight: 500;
            color: #2c3e50;
            font-size: 0.9rem;
        }

        .participante-perfil {
            font-size: 0.75rem;
            color: #6c757d;
            text-transform: capitalize;
        }

        .empty-state {
            text-align: center;
            padding: 80px 40px;
            background: #f8f9fa;
            border-radius: 16px;
            border: 2px dashed #dee2e6;
            color: #6c757d;
        }

        .empty-state::before {
            content: '💬';
            font-size: 3rem;
            display: block;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .empty-state h2 {
            font-size: 1.8rem;
            margin-bottom: 12px;
            font-weight: 600;
            color: #495057;
        }

        .empty-state p {
            font-size: 1rem;
            line-height: 1.6;
            max-width: 400px;
            margin: 0 auto;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .main-content {
                padding: 20px 15px;
            }

            .feed-container {
                grid-template-columns: 1fr;
            }

            .feed-sidebar {
                order: -1;
            }

            .forum-header {
                padding: 30px 20px;
            }

            .forum-header h1 {
                font-size: 2rem;
            }

            .curso-tabs {
                justify-content: center;
            }

            .post-actions {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }

            .post-tipos {
                justify-content: center;
            }
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
            color: white;
            padding: 16px 24px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(74, 144, 226, 0.3);
            z-index: 3000;
            transform: translateX(400px);
            transition: transform 0.3s ease;
        }

        .notification.show {
            transform: translateX(0);
        }
        /* Comentários aprimorados */
.comentarios-container {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #f1f3f5;
}

.comentario-form {
    margin-bottom: 20px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 12px;
    border: 1px solid #e9ecef;
}

.comentario-textarea {
    width: 100%;
    min-height: 60px;
    padding: 12px;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    font-family: inherit;
    font-size: 0.9rem;
    resize: vertical;
    margin-bottom: 10px;
    box-sizing: border-box;
    transition: border-color 0.3s ease;
}

.comentario-textarea:focus {
    outline: none;
    border-color: #4A90E2;
    box-shadow: 0 0 0 2px rgba(74, 144, 226, 0.1);
}
/* Estilos para comentários */
.comentarios-container {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #f1f3f5;
}

.comentario-form {
    margin-bottom: 20px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 12px;
    border: 1px solid #e9ecef;
}

.comentario-textarea {
    width: 100%;
    min-height: 60px;
    padding: 12px;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    font-family: inherit;
    font-size: 0.9rem;
    resize: vertical;
    margin-bottom: 10px;
    box-sizing: border-box;
}

.comentario-textarea:focus {
    outline: none;
    border-color: #4A90E2;
    box-shadow: 0 0 0 2px rgba(74, 144, 226, 0.1);
}

.btn-comentar {
    background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-comentar:hover {
    background: linear-gradient(135deg, #357ABD 0%, #2E6BA8 100%);
}

.btn-comentar:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.comentarios-lista {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.comentario-item {
    display: flex;
    gap: 12px;
}

.comentario-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 0.9rem;
    flex-shrink: 0;
}

.comentario-content {
    flex: 1;
    background: #f8f9fa;
    padding: 12px 15px;
    border-radius: 12px;
    border: 1px solid #e9ecef;
}

.comentario-header {
    margin-bottom: 6px;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 5px;
}

.comentario-data {
    font-size: 0.75rem;
    color: #6c757d;
    margin-left: auto;
}

.comentario-texto {
    color: #495057;
    font-size: 0.9rem;
    line-height: 1.4;
}


.btn-comentar {
    background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 5px;
}

.btn-comentar:hover {
    background: linear-gradient(135deg, #357ABD 0%, #2E6BA8 100%);
    transform: translateY(-1px);
}

.btn-comentar:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.comentarios-lista {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.comentario-item {
    display: flex;
    gap: 12px;
    animation: fadeInUp 0.3s ease-out;
}

.comentario-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 0.9rem;
    flex-shrink: 0;
}

.comentario-content {
    flex: 1;
    background: #f8f9fa;
    padding: 12px 15px;
    border-radius: 12px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.comentario-content:hover {
    background: #ffffff;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
}

.comentario-header {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 6px;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 5px;
}

.comentario-data {
    font-weight: normal;
    font-size: 0.75rem;
    color: #6c757d;
    margin-left: auto;
}

.comentario-texto {
    color: #495057;
    font-size: 0.9rem;
    line-height: 1.4;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
/* Modal para visualizar curtidas e comentaristas */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 2000;
    display: none;
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.3s ease;
}

.modal-overlay.show {
    display: flex;
}

.modal-content {
    background: white;
    border-radius: 16px;
    padding: 0;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    max-width: 500px;
    width: 90%;
    max-height: 80vh;
    overflow: hidden;
    animation: slideIn 0.3s ease;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    border-bottom: 1px solid #e9ecef;
    background: #f8f9fa;
}

.modal-header h3 {
    font-size: 1.2rem;
    font-weight: 600;
    color: #2c3e50;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.modal-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    color: #6c757d;
    cursor: pointer;
    padding: 5px;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.modal-close:hover {
    background: #e9ecef;
    color: #495057;
}

.modal-body {
    padding: 20px 24px;
    max-height: 400px;
    overflow-y: auto;
}

/* Lista de usuários no modal */
.usuarios-lista {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.usuario-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border-radius: 12px;
    background: #f8f9fa;
    transition: all 0.3s ease;
}

.usuario-item:hover {
    background: #e9ecef;
    transform: translateX(4px);
}

.usuario-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 1rem;
    flex-shrink: 0;
}

.usuario-info {
    flex: 1;
}

.usuario-nome {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 2px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.usuario-perfil {
    font-size: 0.8rem;
    color: #6c757d;
    text-transform: capitalize;
}

.usuario-meta {
    text-align: right;
    font-size: 0.75rem;
    color: #6c757d;
}

.usuario-meta strong {
    color: #4A90E2;
    font-size: 0.85rem;
}

/* Botões de estatísticas clicáveis */
.post-stats span {
    cursor: pointer;
    transition: all 0.3s ease;
    padding: 4px 8px;
    border-radius: 6px;
}

.post-stats span:hover {
    background: rgba(74, 144, 226, 0.1);
    color: #4A90E2;
    transform: scale(1.05);
}

.post-stats span i {
    margin-right: 4px;
}

/* Estado vazio no modal */
.modal-empty {
    text-align: center;
    padding: 40px 20px;
    color: #6c757d;
}

.modal-empty i {
    font-size: 3rem;
    margin-bottom: 15px;
    opacity: 0.5;
}

.modal-empty h4 {
    margin-bottom: 8px;
    color: #495057;
}

.modal-empty p {
    font-size: 0.9rem;
    line-height: 1.5;
}

/* Loading no modal */
.modal-loading {
    text-align: center;
    padding: 40px 20px;
    color: #6c757d;
}

.modal-loading i {
    font-size: 2rem;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Badges para professores */
.badge-professor {
    background: linear-gradient(135deg, #FF6B35 0%, #E65100 100%);
    color: white;
    padding: 2px 6px;
    border-radius: 8px;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Animações */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: scale(0.9) translateY(-20px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

/* Responsividade do modal */
@media (max-width: 768px) {
    .modal-content {
        width: 95%;
        max-height: 90vh;
    }
    
    .modal-header {
        padding: 15px 20px;
    }
    
    .modal-body {
        padding: 15px 20px;
    }
    
    .usuario-item {
        padding: 10px;
    }
    
    .usuario-avatar {
        width: 36px;
        height: 36px;
        font-size: 0.9rem;
    }
}

/* Tooltip para estatísticas */
.tooltip {
    position: relative;
}

.tooltip::after {
    content: attr(data-tooltip);
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%);
    background: #333;
    color: white;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 0.75rem;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 1000;
}

.tooltip:hover::after {
    opacity: 1;
    visibility: visible;
    bottom: calc(100% + 5px);
}

    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<main class="main-content">
    <!-- Header do Fórum -->
    <section class="forum-header">
        <h1><i class="fas fa-comments"></i> Fórum da Turma</h1>
        <p class="forum-subtitle">
            Conecte-se com seus colegas de curso, compartilhe conhecimentos e tire dúvidas em um ambiente colaborativo de aprendizado.
        </p>
    </section>

    <!-- Seletor de Curso -->
    <?php if (!empty($cursos_usuario)): ?>
    <section class="curso-selector">
        <h3><i class="fas fa-graduation-cap"></i> 
            <?= $perfil === 'professor' ? 'Meus Cursos' : 'Meus Cursos' ?>
        </h3>
        <div class="curso-tabs">
            <?php foreach ($cursos_usuario as $curso): ?>
                <a href="?curso=<?= $curso['id'] ?>" 
                   class="curso-tab <?= $curso['id'] == $curso_selecionado ? 'active' : '' ?>">
                    <?= htmlspecialchars($curso['nome']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php else: ?>
    <div class="empty-state">
        <h2>Nenhum Curso Encontrado</h2>
        <p>
            <?php if ($perfil === 'professor'): ?>
                Você ainda não possui cursos atribuídos. Entre em contato com o administrador para criar seus cursos.
            <?php else: ?>
                Você ainda não está matriculado em nenhum curso. Entre em contato com seu professor.
            <?php endif; ?>
        </p>
    </div>
    <?php endif; ?>

    <?php if ($curso_selecionado && $curso_info): ?>
    <!-- Container do Feed -->
    <div class="feed-container">
        <!-- Feed Principal -->
        <div class="feed-main">
            <!-- Criar Post -->
            <div class="criar-post">
                <div class="criar-post-header">
                    <div class="user-avatar">
                        <?= strtoupper(substr($_SESSION['nome'] ?? 'U', 0, 1)) ?>
                    </div>
                    <div>
                        <strong><?= htmlspecialchars($_SESSION['nome'] ?? 'Usuário') ?></strong>
                        <div style="font-size: 0.85rem; color: #6c757d; text-transform: capitalize;">
                            <?= $perfil ?>
                            <?php if ($perfil === 'professor'): ?>
                                <i class="fas fa-chalkboard-teacher" style="margin-left: 5px;"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <form id="criarPostForm">
                    <textarea id="postConteudo" class="post-textarea" 
                              placeholder="<?= $perfil === 'professor' ? 'Compartilhe conhecimento, faça anúncios ou tire dúvidas dos alunos...' : 'Compartilhe uma ideia, faça uma pergunta ou inicie uma discussão...' ?>"></textarea>
                    
                    <div class="post-actions">
                        <div class="post-tipos">
                            <label class="tipo-btn active">
                                <input type="radio" name="tipo" value="texto" checked style="display: none;">
                                <i class="fas fa-align-left"></i> Texto
                            </label>
                            <label class="tipo-btn">
                                <input type="radio" name="tipo" value="pergunta" style="display: none;">
                                <i class="fas fa-question-circle"></i> Pergunta
                            </label>
                            <label class="tipo-btn">
                                <input type="radio" name="tipo" value="link" style="display: none;">
                                <i class="fas fa-link"></i> Link
                            </label>
                            <?php if ($perfil === 'professor'): ?>
                            <label class="tipo-btn">
                                <input type="radio" name="tipo" value="anuncio" style="display: none;">
                                <i class="fas fa-bullhorn"></i> Anúncio
                            </label>
                            <?php endif; ?>
                        </div>
                        
                        <button type="submit" class="btn-publicar">
                            <i class="fas fa-paper-plane"></i> Publicar
                        </button>
                    </div>
                </form>
            </div>

            <!-- Posts do Feed -->
            <div id="feedPosts">
                <?php if (!empty($posts)): ?>
                    <?php foreach ($posts as $post): ?>
                    <div class="post-card <?= $post['tipo'] === 'anuncio' ? 'anuncio' : '' ?>" data-post-id="<?= $post['id'] ?>">
                        <div class="post-header">
                            <div class="user-avatar">
                                <?= strtoupper(substr($post['autor_nome'], 0, 1)) ?>
                            </div>
                            <div class="post-autor-info">
                                <div class="post-autor-nome">
                                    <?= htmlspecialchars($post['autor_nome']) ?>
                                    <?php if ($post['autor_perfil'] === 'professor'): ?>
                                        <i class="fas fa-chalkboard-teacher" style="color: #4A90E2; margin-left: 5px;" title="Professor"></i>
                                    <?php endif; ?>
                                    <?php if ($post['tipo'] === 'anuncio'): ?>
                                        <span class="tipo-anuncio">Anúncio</span>
                                    <?php elseif ($post['tipo'] === 'pergunta'): ?>
                                        <span class="tipo-pergunta">Pergunta</span>
                                    <?php endif; ?>
                                </div>
                                <div class="post-autor-perfil"><?= $post['autor_perfil'] ?></div>
                            </div>
                            <div class="post-data">
                                <?= date('d/m/Y H:i', strtotime($post['data_criacao'])) ?>
                            </div>
                        </div>

                        <div class="post-conteudo">
                            <?= nl2br(htmlspecialchars($post['conteudo'])) ?>
                        </div>

                                                <div class="post-footer">
                            <div class="post-stats">
                                <span class="tooltip" data-tooltip="Ver quem curtiu" onclick="mostrarCurtidas(<?= $post['id'] ?>)">
                                    <i class="fas fa-heart"></i> <?= $post['total_curtidas'] ?>
                                </span>
                                <span class="tooltip" data-tooltip="Ver comentaristas" onclick="mostrarComentaristas(<?= $post['id'] ?>)">
                                    <i class="fas fa-comment"></i> <?= $post['total_comentarios'] ?>
                                </span>
                            </div>
                            
                            <div class="post-actions-btns">
                                <button class="action-btn <?= $post['usuario_curtiu'] ? 'liked' : '' ?>" 
                                        onclick="curtirPost(<?= $post['id'] ?>, this)">
                                    <i class="fas fa-heart"></i> 
                                    <?= $post['usuario_curtiu'] ? 'Curtido' : 'Curtir' ?>
                                </button>
                                <button class="action-btn" onclick="mostrarComentarios(<?= $post['id'] ?>)">
                                    <i class="fas fa-comment"></i> Comentar
                                </button>
                            </div>
</div>

                        <!-- Área de comentários -->
                        <div id="comentarios-<?= $post['id'] ?>" class="comentarios-area" style="display: none;">
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <h2>Nenhum Post Ainda</h2>
                        <p>
                            <?php if ($perfil === 'professor'): ?>
                                Seja o primeiro a postar neste curso! Compartilhe conhecimento ou faça anúncios para seus alunos.
                            <?php else: ?>
                                Seja o primeiro a compartilhar algo neste curso! Inicie uma discussão ou faça uma pergunta.
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="feed-sidebar">
            <!-- Informações do Curso -->
            <div class="sidebar-card">
                <h4><i class="fas fa-info-circle"></i> Sobre o Curso</h4>
                <div style="margin-bottom: 15px;">
                    <strong><?= htmlspecialchars($curso_info['nome']) ?></strong>
                </div>
                <div style="font-size: 0.9rem; color: #6c757d;">
                    <i class="fas fa-chalkboard-teacher"></i> 
                    Professor: <?= htmlspecialchars($curso_info['professor_nome']) ?>
                </div>
            </div>

            <!-- Área Exclusiva do Professor -->
            <?php if ($perfil === 'professor'): ?>
            <div class="sidebar-card professor-only">
                <h4>Ferramentas do Professor</h4>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <a href="gerenciar_curso.php?id=<?= $curso_selecionado ?>" style="color: #FF6B35; text-decoration: none; font-weight: 500;">
                        <i class="fas fa-cog"></i> Gerenciar Curso
                    </a>
                    <a href="relatorio_participacao.php?curso=<?= $curso_selecionado ?>" style="color: #FF6B35; text-decoration: none; font-weight: 500;">
                        <i class="fas fa-chart-bar"></i> Relatório de Participação
                    </a>
                    <a href="moderar_posts.php?curso=<?= $curso_selecionado ?>" style="color: #FF6B35; text-decoration: none; font-weight: 500;">
                        <i class="fas fa-shield-alt"></i> Moderar Posts
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <!-- Participantes -->
            <div class="sidebar-card">
                <h4><i class="fas fa-users"></i> Participantes</h4>
                <div class="participantes-list">
                    <?php foreach ($participantes as $participante): ?>
                    <div class="participante-item">
                        <div class="participante-avatar">
                            <?= strtoupper(substr($participante['nome'], 0, 1)) ?>
                        </div>
                        <div class="participante-info">
                            <div class="participante-nome">
                                <?= htmlspecialchars($participante['nome']) ?>
                                <?php if ($participante['perfil'] === 'professor'): ?>
                                    <i class="fas fa-chalkboard-teacher" style="color: #4A90E2; margin-left: 5px;" title="Professor"></i>
                                <?php endif; ?>
                            </div>
                            <div class="participante-perfil"><?= $participante['perfil'] ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Estatísticas -->
            <div class="sidebar-card">
                <h4><i class="fas fa-chart-bar"></i> Atividade</h4>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <div style="display: flex; justify-content: space-between;">
                        <span>Posts hoje:</span>
                        <strong><?= count(array_filter($posts, function($p) { return date('Y-m-d', strtotime($p['data_criacao'])) === date('Y-m-d'); })) ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Total de posts:</span>
                        <strong><?= count($posts) ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Participantes:</span>
                        <strong><?= count($participantes) ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php elseif (!empty($cursos_usuario)): ?>
    <div class="empty-state">
        <h2>Selecione um Curso</h2>
        <p>Clique em um dos cursos acima para acessar o fórum e interagir com seus colegas de turma.</p>
    </div>
    <?php endif; ?>
</main>

<!-- Notificação -->
<div id="notification" class="notification">
    <i class="fas fa-check-circle"></i>
    <span id="notificationText">Ação realizada com sucesso!</span>
</div>

<script>
// Criar Post
document.getElementById('criarPostForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const conteudo = document.getElementById('postConteudo').value.trim();
    const tipo = document.querySelector('input[name="tipo"]:checked').value;
    const cursoId = <?= $curso_selecionado ?? 0 ?>;
    
    if (!conteudo) {
        alert('Por favor, escreva algo antes de publicar.');
        return;
    }
    
    if (!cursoId) {
        alert('Erro: Curso não selecionado.');
        return;
    }
    
    const btnPublicar = document.querySelector('.btn-publicar');
    const textoOriginal = btnPublicar.innerHTML;
    btnPublicar.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Publicando...';
    btnPublicar.disabled = true;
    
    fetch('criar_post.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `conteudo=${encodeURIComponent(conteudo)}&tipo=${tipo}&curso_id=${cursoId}`
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Erro na comunicação com o servidor');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            let mensagem = 'Post publicado com sucesso!';
            if (data.tipo === 'anuncio') {
                mensagem = 'Anúncio publicado com sucesso! Todos os alunos foram notificados.';
            }
            mostrarNotificacao(mensagem);
            document.getElementById('postConteudo').value = '';
            setTimeout(() => location.reload(), 1500);
        } else {
            alert('Erro ao publicar: ' + (data.message || 'Erro desconhecido'));
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro de comunicação com o servidor: ' + error.message);
    })
    .finally(() => {
        btnPublicar.innerHTML = textoOriginal;
        btnPublicar.disabled = false;
    });
});

// Curtir Post
function curtirPost(postId, botao) {
    fetch('curtir_post.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `post_id=${postId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (data.curtiu) {
                botao.classList.add('liked');
                botao.innerHTML = '<i class="fas fa-heart"></i> Curtido';
            } else {
                botao.classList.remove('liked');
                botao.innerHTML = '<i class="fas fa-heart"></i> Curtir';
            }
            
            const statsElement = botao.closest('.post-card').querySelector('.post-stats span:first-child');
            statsElement.innerHTML = `<i class="fas fa-heart"></i> ${data.total_curtidas}`;
        }
    })
    .catch(error => console.error('Erro:', error));
}
// Adicionar Comentário - Função Corrigida
function adicionarComentario(event, postId) {
    event.preventDefault();
    const form = event.target;
    const comentario = form.comentario.value.trim();
    
    if (!comentario) {
        alert('Por favor, escreva um comentário antes de enviar.');
        return;
    }
    
    const btnComentar = form.querySelector('.btn-comentar');
    const textoOriginal = btnComentar.innerHTML;
    btnComentar.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';
    btnComentar.disabled = true;
    
    fetch("adicionar_comentario.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: `post_id=${postId}&comentario=${encodeURIComponent(comentario)}`
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Erro na comunicação com o servidor');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            mostrarNotificacao('Comentário adicionado com sucesso!');
            form.comentario.value = ''; // Limpar o campo
            mostrarComentarios(postId); // Recarregar comentários
        } else {
            alert('Erro ao adicionar comentário: ' + (data.message || 'Erro desconhecido'));
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro de comunicação com o servidor: ' + error.message);
    })
    .finally(() => {
        btnComentar.innerHTML = textoOriginal;
        btnComentar.disabled = false;
    });
}

// Mostrar Comentários
function mostrarComentarios(postId) {
    const comentariosArea = document.getElementById(`comentarios-${postId}`);
    
    if (comentariosArea.style.display === 'none') {
        fetch(`carregar_comentarios.php?post_id=${postId}`)
        .then(response => response.text())
        .then(html => {
            comentariosArea.innerHTML = html;
            comentariosArea.style.display = 'block';
        })
        .catch(error => {
            console.error('Erro ao carregar comentários:', error);
            comentariosArea.innerHTML = '<p style="padding: 15px; color: #6c757d;">Erro ao carregar comentários.</p>';
            comentariosArea.style.display = 'block';
        });
    } else {
        comentariosArea.style.display = 'none';
    }
}

// Tipos de Post
document.querySelectorAll('.tipo-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tipo-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
    });
});

// Notificações
function mostrarNotificacao(texto) {
    const notification = document.getElementById('notification');
    const notificationText = document.getElementById('notificationText');
    
    notificationText.textContent = texto;
    notification.classList.add('show');
    
    setTimeout(() => {
        notification.classList.remove('show');
    }, 3000);
}
</script>

</body>
</html>
