<?php
session_start();
include 'db.php';

// Verificar se usuário está logado e é admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['perfil'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Processar ações
$mensagem = '';
$tipo_mensagem = '';

if ($_POST) {
    if (isset($_POST['acao'])) {
        switch ($_POST['acao']) {
            case 'criar_curso':
                $nome = trim($_POST['nome']);
                $descricao = trim($_POST['descricao']);
                $professor_id = intval($_POST['professor_id']);
                
                if (!empty($nome) && $professor_id > 0) {
                    $stmt = $conn->prepare("INSERT INTO cursos (nome, descricao, professor_id, data_criacao) VALUES (?, ?, ?, NOW())");
                    $stmt->bind_param("ssi", $nome, $descricao, $professor_id);
                    
                    if ($stmt->execute()) {
                        $mensagem = "Curso criado com sucesso!";
                        $tipo_mensagem = "success";
                    } else {
                        $mensagem = "Erro ao criar curso: " . $conn->error;
                        $tipo_mensagem = "error";
                    }
                } else {
                    $mensagem = "Preencha todos os campos obrigatórios.";
                    $tipo_mensagem = "error";
                }
                break;
                
            case 'editar_curso':
                $curso_id = intval($_POST['curso_id']);
                $nome = trim($_POST['nome']);
                $descricao = trim($_POST['descricao']);
                $professor_id = intval($_POST['professor_id']);
                
                if ($curso_id > 0 && !empty($nome) && $professor_id > 0) {
                    $stmt = $conn->prepare("UPDATE cursos SET nome = ?, descricao = ?, professor_id = ? WHERE id = ?");
                    $stmt->bind_param("ssii", $nome, $descricao, $professor_id, $curso_id);
                    
                    if ($stmt->execute()) {
                        $mensagem = "Curso atualizado com sucesso!";
                        $tipo_mensagem = "success";
                    } else {
                        $mensagem = "Erro ao atualizar curso: " . $conn->error;
                        $tipo_mensagem = "error";
                    }
                }
                break;
                
            case 'excluir_curso':
                $curso_id = intval($_POST['curso_id']);
                
                if ($curso_id > 0) {
                    // Verificar se há alunos matriculados
                    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM aluno_cursos WHERE curso_id = ? AND ativo = 1");
                    $stmt->bind_param("i", $curso_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $alunos_matriculados = $result->fetch_assoc()['total'];
                    
                    if ($alunos_matriculados > 0) {
                        $mensagem = "Não é possível excluir o curso. Há $alunos_matriculados aluno(s) matriculado(s).";
                        $tipo_mensagem = "error";
                    } else {
                        $stmt = $conn->prepare("DELETE FROM cursos WHERE id = ?");
                        $stmt->bind_param("i", $curso_id);
                        
                        if ($stmt->execute()) {
                            $mensagem = "Curso excluído com sucesso!";
                            $tipo_mensagem = "success";
                        } else {
                            $mensagem = "Erro ao excluir curso: " . $conn->error;
                            $tipo_mensagem = "error";
                        }
                    }
                }
                break;
                
            case 'vincular_materia':
                $curso_id = intval($_POST['curso_id']);
                $nome_materia = trim($_POST['nome_materia']);
                $topico = trim($_POST['topico']);
                $tipo = $_POST['tipo'];
                $conteudo = trim($_POST['conteudo']);
                
                if ($curso_id > 0 && !empty($nome_materia) && !empty($topico) && !empty($conteudo)) {
                    // Buscar professor do curso
                    $stmt = $conn->prepare("SELECT professor_id FROM cursos WHERE id = ?");
                    $stmt->bind_param("i", $curso_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $curso_info = $result->fetch_assoc();
                    
                    if ($curso_info) {
                        $stmt = $conn->prepare("INSERT INTO materias (nome, topico, conteudo, tipo, curso_id, professor_id, data_criacao) VALUES (?, ?, ?, ?, ?, ?, NOW())");
                        $stmt->bind_param("ssssii", $nome_materia, $topico, $conteudo, $tipo, $curso_id, $curso_info['professor_id']);
                        
                        if ($stmt->execute()) {
                            $mensagem = "Matéria vinculada com sucesso!";
                            $tipo_mensagem = "success";
                        } else {
                            $mensagem = "Erro ao vincular matéria: " . $conn->error;
                            $tipo_mensagem = "error";
                        }
                    }
                }
                break;
        }
    }
}

// Buscar todos os cursos
$cursos = $conn->query("SELECT c.*, u.nome as professor_nome, 
                       (SELECT COUNT(*) FROM materias WHERE curso_id = c.id) as total_materias,
                       (SELECT COUNT(*) FROM aluno_cursos WHERE curso_id = c.id AND ativo = 1) as total_alunos
                       FROM cursos c 
                       LEFT JOIN usuario u ON c.professor_id = u.id 
                       ORDER BY c.nome");

// Buscar professores disponíveis
$professores = $conn->query("SELECT id, nome FROM usuario WHERE perfil = 'professor' ORDER BY nome");

// Buscar curso específico se estiver editando
$curso_editando = null;
if (isset($_GET['editar']) && is_numeric($_GET['editar'])) {
    $curso_id = intval($_GET['editar']);
    $stmt = $conn->prepare("SELECT * FROM cursos WHERE id = ?");
    $stmt->bind_param("i", $curso_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $curso_editando = $result->fetch_assoc();
}

// Buscar matérias do curso se estiver visualizando
$materias_curso = [];
if (isset($_GET['materias']) && is_numeric($_GET['materias'])) {
    $curso_id = intval($_GET['materias']);
    $stmt = $conn->prepare("SELECT * FROM materias WHERE curso_id = ? ORDER BY nome, id");
    $stmt->bind_param("i", $curso_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $materias_curso = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Cursos - AprendaAli</title>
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

        /* Header */
        .page-header {
            text-align: center;
            background: #ffffff;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.06);
            border: 1px solid #e9ecef;
            margin-bottom: 20px;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 15px;
            letter-spacing: -0.5px;
        }

        .page-subtitle {
            font-size: 1.1rem;
            color: #6c757d;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* Mensagens */
        .mensagem {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .mensagem.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .mensagem.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Seções */
        .section {
            background: #ffffff;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid #e9ecef;
            margin-bottom: 30px;
        }

        .section h2 {
            font-size: 1.8rem;
            font-weight: 600;
            color: #2c3e50;
            margin: 0 0 25px 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section h2::before {
            content: '';
            width: 4px;
            height: 24px;
            background: linear-gradient(135deg, #4A90E2, #357ABD);
            border-radius: 2px;
        }

        .section h2 i {
            color: #4A90E2;
            font-size: 1.3rem;
        }

        /* Formulários */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.9rem;
        }

        .form-control {
            padding: 12px 15px;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #ffffff;
        }

        .form-control:focus {
            outline: none;
            border-color: #4A90E2;
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        select.form-control {
            cursor: pointer;
        }

        /* Botões */
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            text-align: center;
            justify-content: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #357ABD 0%, #2E6BA8 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(74, 144, 226, 0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #218838 0%, #1e7e34 100%);
            transform: translateY(-1px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-1px);
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 0.85rem;
        }

        /* Tabelas */
        .table-container {
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid #e9ecef;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
        }

        .table th {
            background: #f8f9fa;
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            color: #2c3e50;
            border-bottom: 1px solid #e9ecef;
            font-size: 0.9rem;
        }

        .table td {
            padding: 15px 12px;
            border-bottom: 1px solid #f1f3f5;
            color: #495057;
            font-size: 0.9rem;
        }

        .table tbody tr:hover {
            background: #f8f9fa;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Cards de Curso */
        .curso-card {
            background: #ffffff;
            border: 1px solid #e9ecef;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .curso-card:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .curso-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .curso-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
        }

        .curso-professor {
            color: #6c757d;
            font-size: 0.9rem;
            margin: 5px 0;
        }

        .curso-stats {
            display: flex;
            gap: 20px;
            margin: 15px 0;
            font-size: 0.85rem;
            color: #6c757d;
        }

        .curso-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            animation: fadeIn 0.3s ease;
        }

        .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            border-radius: 16px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideIn 0.3s ease;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e9ecef;
        }

        .modal-header h3 {
            margin: 0;
            color: #2c3e50;
            font-size: 1.3rem;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #6c757d;
            padding: 5px;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: #f8f9fa;
            color: #2c3e50;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .main-content {
                padding: 20px 15px;
            }

            .page-header {
                padding: 30px 20px;
            }

            .page-header h1 {
                font-size: 2rem;
            }

            .section {
                padding: 25px 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .curso-header {
                flex-direction: column;
                gap: 10px;
            }

            .curso-actions {
                justify-content: flex-start;
            }

            .table-container {
                font-size: 0.85rem;
            }
        }

        /* Animações */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .main-content > * {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .main-content > *:nth-child(1) { animation-delay: 0.1s; }
        .main-content > *:nth-child(2) { animation-delay: 0.2s; }
        .main-content > *:nth-child(3) { animation-delay: 0.3s; }
        .main-content > *:nth-child(4) { animation-delay: 0.4s; }
    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<main class="main-content">
    <!-- Header -->
    <section class="page-header">
        <h1><i class="fas fa-graduation-cap"></i> Gerenciar Cursos</h1>
        <p class="page-subtitle">
            Administre todos os cursos da plataforma, vincule professores e organize matérias para proporcionar a melhor experiência educacional.
        </p>
    </section>

    <!-- Mensagens -->
    <?php if (!empty($mensagem)): ?>
    <div class="mensagem <?= $tipo_mensagem ?>">
        <i class="fas fa-<?= $tipo_mensagem === 'success' ? 'check-circle' : 'exclamation-triangle' ?>"></i>
        <?= htmlspecialchars($mensagem) ?>
    </div>
    <?php endif; ?>

    <!-- Formulário de Curso -->
    <section class="section">
        <h2>
            <i class="fas fa-<?= $curso_editando ? 'edit' : 'plus' ?>"></i>
            <?= $curso_editando ? 'Editar Curso' : 'Criar Novo Curso' ?>
        </h2>

        <form method="POST" action="">
            <input type="hidden" name="acao" value="<?= $curso_editando ? 'editar_curso' : 'criar_curso' ?>">
            <?php if ($curso_editando): ?>
                <input type="hidden" name="curso_id" value="<?= $curso_editando['id'] ?>">
            <?php endif; ?>

            <div class="form-grid">
                <div class="form-group">
                    <label for="nome">Nome do Curso *</label>
                    <input type="text" id="nome" name="nome" class="form-control" 
                           value="<?= htmlspecialchars($curso_editando['nome'] ?? '') ?>" 
                           placeholder="Ex: Desenvolvimento Web Completo" required>
                </div>

                <div class="form-group">
                    <label for="professor_id">Professor Responsável *</label>
                    <select id="professor_id" name="professor_id" class="form-control" required>
                        <option value="">Selecione um professor</option>
                        <?php 
                        $professores->data_seek(0);
                        while ($professor = $professores->fetch_assoc()): 
                        ?>
                            <option value="<?= $professor['id'] ?>" 
                                    <?= ($curso_editando && $curso_editando['professor_id'] == $professor['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($professor['nome']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="descricao">Descrição do Curso</label>
                <textarea id="descricao" name="descricao" class="form-control" 
                          placeholder="Descreva os objetivos e conteúdo do curso..."><?= htmlspecialchars($curso_editando['descricao'] ?? '') ?></textarea>
            </div>

            <div style="display: flex; gap: 15px; margin-top: 25px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    <?= $curso_editando ? 'Atualizar Curso' : 'Criar Curso' ?>
                </button>
                
                <?php if ($curso_editando): ?>
                    <a href="gerenciar_cursos.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <!-- Lista de Cursos -->
    <section class="section">
        <h2><i class="fas fa-list"></i> Cursos Cadastrados</h2>

        <?php if ($cursos->num_rows > 0): ?>
            <?php while ($curso = $cursos->fetch_assoc()): ?>
            <div class="curso-card">
                <div class="curso-header">
                    <div>
                        <h3 class="curso-title"><?= htmlspecialchars($curso['nome']) ?></h3>
                        <div class="curso-professor">
                            <i class="fas fa-chalkboard-teacher"></i>
                            Professor: <?= htmlspecialchars($curso['professor_nome'] ?? 'Não atribuído') ?>
                        </div>
                        <?php if (!empty($curso['descricao'])): ?>
                            <p style="margin: 10px 0; color: #6c757d; font-size: 0.9rem;">
                                <?= htmlspecialchars($curso['descricao']) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="curso-stats">
                    <span><i class="fas fa-book"></i> <?= $curso['total_materias'] ?> matérias</span>
                    <span><i class="fas fa-users"></i> <?= $curso['total_alunos'] ?> alunos</span>
                    <span><i class="fas fa-calendar"></i> Criado em <?= date('d/m/Y', strtotime($curso['data_criacao'])) ?></span>
                </div>

                <div class="curso-actions">
                    <a href="?editar=<?= $curso['id'] ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    
                    <button onclick="abrirModalMaterias(<?= $curso['id'] ?>, '<?= htmlspecialchars($curso['nome']) ?>')" 
                            class="btn btn-success btn-sm">
                        <i class="fas fa-plus"></i> Adicionar Matéria
                    </button>
                    
                    <a href="?materias=<?= $curso['id'] ?>" class="btn btn-secondary btn-sm">
                        <i class="fas fa-eye"></i> Ver Matérias (<?= $curso['total_materias'] ?>)
                    </a>
                    
                    <?php if ($curso['total_alunos'] == 0): ?>
                    <button onclick="confirmarExclusao(<?= $curso['id'] ?>, '<?= htmlspecialchars($curso['nome']) ?>')" 
                            class="btn btn-danger btn-sm">
                        <i class="fas fa-trash"></i> Excluir
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 60px 20px; color: #6c757d;">
                <i class="fas fa-graduation-cap" style="font-size: 3rem; margin-bottom: 20px; opacity: 0.5;"></i>
                <h3>Nenhum curso cadastrado</h3>
                <p>Comece criando seu primeiro curso usando o formulário acima.</p>
            </div>
        <?php endif; ?>
    </section>

    <!-- Matérias do Curso (se estiver visualizando) -->
    <?php if (isset($_GET['materias']) && !empty($materias_curso)): ?>
    <section class="section">
        <h2><i class="fas fa-book-open"></i> Matérias do Curso</h2>
        
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nome da Matéria</th>
                        <th>Tópico</th>
                        <th>Tipo</th>
                        <th>Data de Criação</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($materias_curso as $materia): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($materia['nome']) ?></strong></td>
                        <td><?= htmlspecialchars($materia['topico']) ?></td>
                        <td>
                            <span style="background: <?= $materia['tipo'] === 'video' ? '#007bff' : '#28a745' ?>; 
                                         color: white; padding: 3px 8px; border-radius: 12px; font-size: 0.75rem;">
                                <?= $materia['tipo'] === 'video' ? 'Vídeo' : 'PDF' ?>
                            </span>
                        </td>
                        <td><?= date('d/m/Y', strtotime($materia['data_criacao'])) ?></td>
                        <td>
                            <button onclick="editarMateria(<?= $materia['id'] ?>)" class="btn btn-primary btn-sm">
                                <i class="fas fa-edit"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div style="margin-top: 20px;">
            <a href="gerenciar_cursos.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Voltar aos Cursos
            </a>
        </div>
    </section>
    <?php endif; ?>
</main>

<!-- Modal para Adicionar Matéria -->
<div id="modalMateria" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Adicionar Matéria ao Curso</h3>
            <button class="modal-close" onclick="fecharModal()">&times;</button>
        </div>
        
        <form method="POST" action="">
            <input type="hidden" name="acao" value="vincular_materia">
            <input type="hidden" id="modal_curso_id" name="curso_id" value="">
            
            <div class="form-group">
                <label for="nome_materia">Nome da Matéria *</label>
                <input type="text" id="nome_materia" name="nome_materia" class="form-control" 
                       placeholder="Ex: Introdução ao HTML" required>
            </div>
            
            <div class="form-group">
                <label for="topico">Tópico *</label>
                <input type="text" id="topico" name="topico" class="form-control" 
                       placeholder="Ex: Estrutura básica de uma página web" required>
            </div>
            
            <div class="form-group">
                <label for="tipo">Tipo de Conteúdo *</label>
                <select id="tipo" name="tipo" class="form-control" required>
                    <option value="">Selecione o tipo</option>
                    <option value="video">Vídeo (YouTube)</option>
                    <option value="pdf">Documento PDF</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="conteudo">Conteúdo *</label>
                <textarea id="conteudo" name="conteudo" class="form-control" 
                          placeholder="Para vídeo: Cole a URL do YouTube&#10;Para PDF: Nome do arquivo (ex: aula01.pdf)" 
                          required></textarea>
            </div>
            
            <div style="display: flex; gap: 15px; margin-top: 25px;">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Adicionar Matéria
                </button>
                <button type="button" onclick="fecharModal()" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal de Confirmação de Exclusão -->
<div id="modalExcluir" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Confirmar Exclusão</h3>
            <button class="modal-close" onclick="fecharModalExcluir()">&times;</button>
        </div>
        
        <p>Tem certeza que deseja excluir o curso <strong id="curso_nome_excluir"></strong>?</p>
        <p style="color: #dc3545; font-size: 0.9rem;">Esta ação não pode ser desfeita.</p>
        
        <form method="POST" action="">
            <input type="hidden" name="acao" value="excluir_curso">
            <input type="hidden" id="curso_id_excluir" name="curso_id" value="">
            
            <div style="display: flex; gap: 15px; margin-top: 25px;">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Sim, Excluir
                </button>
                <button type="button" onclick="fecharModalExcluir()" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Modal de Matéria
function abrirModalMaterias(cursoId, cursoNome) {
    document.getElementById('modal_curso_id').value = cursoId;
    document.querySelector('#modalMateria h3').textContent = `Adicionar Matéria ao Curso: ${cursoNome}`;
    document.getElementById('modalMateria').style.display = 'block';
}

function fecharModal() {
    document.getElementById('modalMateria').style.display = 'none';
    // Limpar formulário
    document.getElementById('nome_materia').value = '';
    document.getElementById('topico').value = '';
    document.getElementById('tipo').value = '';
    document.getElementById('conteudo').value = '';
}

// Modal de Exclusão
function confirmarExclusao(cursoId, cursoNome) {
    document.getElementById('curso_id_excluir').value = cursoId;
    document.getElementById('curso_nome_excluir').textContent = cursoNome;
    document.getElementById('modalExcluir').style.display = 'block';
}

function fecharModalExcluir() {
    document.getElementById('modalExcluir').style.display = 'none';
}

// Fechar modals clicando fora
window.onclick = function(event) {
    const modalMateria = document.getElementById('modalMateria');
    const modalExcluir = document.getElementById('modalExcluir');
    
    if (event.target === modalMateria) {
        fecharModal();
    }
    if (event.target === modalExcluir) {
        fecharModalExcluir();
    }
}

// Fechar modals com ESC
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        fecharModal();
        fecharModalExcluir();
    }
});

// Placeholder dinâmico para conteúdo
document.getElementById('tipo').addEventListener('change', function() {
    const conteudoTextarea = document.getElementById('conteudo');
    if (this.value === 'video') {
        conteudoTextarea.placeholder = 'Cole a URL completa do YouTube (ex: https://www.youtube.com/watch?v=ABC123)';
    } else if (this.value === 'pdf') {
        conteudoTextarea.placeholder = 'Nome do arquivo PDF (ex: aula01.pdf)';
    } else {
        conteudoTextarea.placeholder = 'Para vídeo: Cole a URL do YouTube\nPara PDF: Nome do arquivo (ex: aula01.pdf)';
    }
});

// Função para editar matéria (placeholder)
function editarMateria(materiaId) {
    alert('Funcionalidade de edição de matéria será implementada em breve. ID: ' + materiaId);
}
</script>

</body>
</html>
