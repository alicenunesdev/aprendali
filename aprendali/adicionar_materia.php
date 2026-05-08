<?php
session_start();
include 'db.php';

$msg = '';
$error = '';

// Buscar cursos para o select
$cursos_query = $conn->query("SELECT id, nome FROM cursos");
$cursos = [];
while ($row = $cursos_query->fetch_assoc()) {
    $cursos[] = $row;
}

// Função para criar diretório se não existir
function criarDiretorio($caminho) {
    if (!is_dir($caminho)) {
        mkdir($caminho, 0755, true);
    }
}

// ====================================
// 1. ADICIONAR NOVA MATÉRIA
// ====================================
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['adicionar'])) {
    $nome = $_POST['nome'];
    $topico = $_POST['topico'];
    $tipo = $_POST['tipo'];
    $curso_id = $_POST['curso_id'];

    if (empty($nome) || empty($topico) || empty($curso_id)) {
        $error = "Todos os campos são obrigatórios!";
    } else {
        $conteudo = '';
        
        // Buscar nome do curso
        $stmt_curso = $conn->prepare("SELECT nome FROM cursos WHERE id = ?");
        $stmt_curso->bind_param("i", $curso_id);
        $stmt_curso->execute();
        $result_curso = $stmt_curso->get_result();
        $curso = $result_curso->fetch_assoc();
        $nome_curso = $curso['nome'];
        
        if ($tipo === 'pdf') {
            // Upload de PDF
            if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/';
                $cursoDir = $uploadDir . preg_replace('/[^a-zA-Z0-9_-]/', '_', $nome_curso) . '/';
                
                // Criar diretórios se não existirem
                criarDiretorio($uploadDir);
                criarDiretorio($cursoDir);
                
                $fileName = time() . '_' . basename($_FILES['pdf_file']['name']);
                $uploadFile = $cursoDir . $fileName;
                
                // Verificar se é um arquivo PDF
                $fileType = strtolower(pathinfo($uploadFile, PATHINFO_EXTENSION));
                if ($fileType !== 'pdf') {
                    $error = "Apenas arquivos PDF são permitidos!";
                } else {
                    if (move_uploaded_file($_FILES['pdf_file']['tmp_name'], $uploadFile)) {
                        $conteudo = $uploadFile;
                    } else {
                        $error = "Erro ao fazer upload do arquivo!";
                    }
                }
            } else {
                $error = "Por favor, selecione um arquivo PDF!";
            }
        } elseif ($tipo === 'video') {
            $conteudo = $_POST['link'];
        }

        if (empty($error)) {
            $stmt = $conn->prepare("INSERT INTO materias (nome, topico, tipo, conteudo, curso_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssi", $nome, $topico, $tipo, $conteudo, $curso_id);
            
            if ($stmt->execute()) {
                header("Location: adicionar_materia.php?sucesso=1");
                exit;
            } else {
                $error = "Erro ao adicionar matéria: " . $stmt->error;
            }
        }
    }
}

// ====================================
// 2. LISTAR MATÉRIAS
// ====================================
$materias = [];
$result = $conn->query("
    SELECT m.*, c.nome as curso_nome 
    FROM materias m 
    LEFT JOIN cursos c ON m.curso_id = c.id 
    ORDER BY m.id DESC
");

if ($result) {
    $materias = $result->fetch_all(MYSQLI_ASSOC);
}

// ====================================
// 3. BUSCAR MATÉRIA PARA EDIÇÃO
// ====================================
if (isset($_GET['acao']) && $_GET['acao'] == 'buscar_materia') {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM materias WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $materia = $result->fetch_assoc();
    
    if ($materia) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $materia]);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Matéria não encontrada!']);
    }
    exit;
}

// ====================================
// 4. ATUALIZAR MATÉRIA
// ====================================
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['acao']) && $_POST['acao'] == 'editar') {
    $id = intval($_POST['id']);
    $nome = $_POST['nome'];
    $topico = $_POST['topico'];
    $tipo = $_POST['tipo'];
    $curso_id = intval($_POST['curso_id']);
    
    $conteudo = '';
    
    if ($tipo === 'pdf') {
        // Se um novo arquivo foi enviado, fazer o upload
        if (isset($_FILES['edit_pdf_file']) && $_FILES['edit_pdf_file']['error'] === UPLOAD_ERR_OK) {
            // Buscar nome do curso
            $stmt_curso = $conn->prepare("SELECT nome FROM cursos WHERE id = ?");
            $stmt_curso->bind_param("i", $curso_id);
            $stmt_curso->execute();
            $result_curso = $stmt_curso->get_result();
            $curso = $result_curso->fetch_assoc();
            $nome_curso = $curso['nome'];
            
            $uploadDir = 'uploads/';
            $cursoDir = $uploadDir . preg_replace('/[^a-zA-Z0-9_-]/', '_', $nome_curso) . '/';
            
            criarDiretorio($uploadDir);
            criarDiretorio($cursoDir);
            
            $fileName = time() . '_' . basename($_FILES['edit_pdf_file']['name']);
            $uploadFile = $cursoDir . $fileName;
            
            $fileType = strtolower(pathinfo($uploadFile, PATHINFO_EXTENSION));
            if ($fileType !== 'pdf') {
                header('Content-Type: application/json');
                echo json_encode(['status' => 'error', 'message' => 'Apenas arquivos PDF são permitidos!']);
                exit;
            } else {
                if (move_uploaded_file($_FILES['edit_pdf_file']['tmp_name'], $uploadFile)) {
                    // Remover arquivo antigo se existir
                    $stmt_old = $conn->prepare("SELECT conteudo FROM materias WHERE id = ?");
                    $stmt_old->bind_param("i", $id);
                    $stmt_old->execute();
                    $result_old = $stmt_old->get_result();
                    $old_data = $result_old->fetch_assoc();
                    if ($old_data && file_exists($old_data['conteudo'])) {
                        unlink($old_data['conteudo']);
                    }
                    
                    $conteudo = $uploadFile;
                } else {
                    header('Content-Type: application/json');
                    echo json_encode(['status' => 'error', 'message' => 'Erro ao fazer upload do arquivo!']);
                    exit;
                }
            }
        } else {
            // Manter arquivo atual se não foi enviado novo
            $stmt_current = $conn->prepare("SELECT conteudo FROM materias WHERE id = ?");
            $stmt_current->bind_param("i", $id);
            $stmt_current->execute();
            $result_current = $stmt_current->get_result();
            $current_data = $result_current->fetch_assoc();
            $conteudo = $current_data['conteudo'];
        }
    } elseif ($tipo === 'video') {
        $conteudo = $_POST['edit_link'];
    }

    $stmt = $conn->prepare("UPDATE materias SET nome = ?, topico = ?, tipo = ?, conteudo = ?, curso_id = ? WHERE id = ?");
    $stmt->bind_param("ssssii", $nome, $topico, $tipo, $conteudo, $curso_id, $id);
    
    if ($stmt->execute()) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'message' => 'Matéria atualizada com sucesso!']);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Erro ao atualizar matéria: ' . $stmt->error]);
    }
    exit;
}

// ====================================
// 5. EXCLUIR MATÉRIA
// ====================================
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['acao']) && $_POST['acao'] == 'excluir') {
    $id = intval($_POST['id']);

    // Buscar dados da matéria para excluir arquivo
    $stmt_data = $conn->prepare("SELECT conteudo, tipo FROM materias WHERE id = ?");
    $stmt_data->bind_param("i", $id);
    $stmt_data->execute();
    $result_data = $stmt_data->get_result();
    $materia_data = $result_data->fetch_assoc();

    // Verificar se há matérias concluídas relacionadas
    $stmtVerifica = $conn->prepare("SELECT COUNT(*) FROM materias_concluidas WHERE materia_id = ?");
    $stmtVerifica->bind_param("i", $id);
    $stmtVerifica->execute();
    $stmtVerifica->bind_result($count);
    $stmtVerifica->fetch();
    $stmtVerifica->close();

    if ($count > 0) {
        $stmtDeleteRelated = $conn->prepare("DELETE FROM materias_concluidas WHERE materia_id = ?");
        $stmtDeleteRelated->bind_param("i", $id);
        $stmtDeleteRelated->execute();
        $stmtDeleteRelated->close();
    }

    // Excluir arquivo PDF se existir
    if ($materia_data && $materia_data['tipo'] === 'pdf' && file_exists($materia_data['conteudo'])) {
        unlink($materia_data['conteudo']);
    }

    // Excluir matéria
    $stmt = $conn->prepare("DELETE FROM materias WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'message' => 'Matéria excluída com sucesso!']);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Erro ao excluir matéria: ' . $stmt->error]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Matérias</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            color: #334155;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Header */
        .page-header {
            background: #fff;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border-left: 4px solid #3b82f6;
        }

        .page-header h1 {
            color: #1e293b;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: #64748b;
            font-size: 1.1rem;
        }

        /* Form Section */
        .form-section {
            background: #fff;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .form-section h2 {
            color: #1e293b;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-section h2 i {
            color: #3b82f6;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        label i {
            color: #3b82f6;
            width: 16px;
        }

        input[type="text"],
        input[type="url"],
        input[type="file"],
        select {
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.2s ease;
            background: #fff;
        }

        input[type="text"]:focus,
        input[type="url"]:focus,
        input[type="file"]:focus,
        select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Type Toggle */
        .type-toggle {
            display: flex;
            background: #f1f5f9;
            border-radius: 8px;
            padding: 4px;
            gap: 4px;
        }

        .type-option {
            flex: 1;
            padding: 0.75rem;
            text-align: center;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .type-option.active {
            background: #3b82f6;
            color: #fff;
            box-shadow: 0 2px 4px rgba(59, 130, 246, 0.2);
        }

        .type-option:not(.active) {
            color: #64748b;
        }

        .type-option:not(.active):hover {
            background: #e2e8f0;
            color: #374151;
        }

        /* Conditional Fields */
        .conditional-field {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 1rem;
        }

        .file-upload-area {
            border: 2px dashed #cbd5e1;
            border-radius: 8px;
            padding: 2rem;
            text-align: center;
            transition: all 0.2s ease;
            background: #fff;
        }

        .file-upload-area:hover {
            border-color: #3b82f6;
            background: #f8fafc;
        }

        .file-upload-area.dragover {
            border-color: #3b82f6;
            background: #eff6ff;
        }

        .file-upload-icon {
            font-size: 3rem;
            color: #94a3b8;
            margin-bottom: 1rem;
        }

        .file-upload-area.dragover .file-upload-icon {
            color: #3b82f6;
        }

        .file-upload-text {
            color: #64748b;
            margin-bottom: 1rem;
        }

        .file-upload-text strong {
            color: #374151;
        }

        /* Buttons */
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            justify-content: center;
        }

        .btn-primary {
            background: #3b82f6;
            color: #fff;
        }

        .btn-primary:hover {
            background: #2563eb;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .btn-secondary {
            background: #64748b;
            color: #fff;
        }

        .btn-secondary:hover {
            background: #475569;
        }

        .btn-danger {
            background: #ef4444;
            color: #fff;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        /* Table Section */
        .table-section {
            background: #fff;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .table-section h2 {
            color: #1e293b;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .table-section h2 i {
            color: #3b82f6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #f8fafc;
            font-weight: 600;
            color: #374151;
        }

        tr:hover {
            background: #f8fafc;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .badge-pdf {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-video {
            background: #dbeafe;
            color: #1e40af;
        }

        .actions {
            display: flex;
            gap: 0.5rem;
        }

        /* Alerts */
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center; /* Centraliza horizontalmente */
            align-items: center; /* Centraliza verticalmente */
        }

        .modal-content {
            background: #fff;
            margin: auto; /* Remove o margin top/bottom fixo para centralizar melhor */
            padding: 2rem;
            border-radius: 12px;
            width: 90%;
            max-width: 600px;
            position: relative;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .modal-header {
            display: flex;
            justify-content: space-between; /* Ajustado para 'space-between' */
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .modal-header h3 {
            color: #1e293b;
            font-size: 1.25rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            font-size: 1.5rem;
            color: #64748b;
            cursor: pointer;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .close:hover {
            color: #374151;
            background: #f1f5f9;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .actions {
                flex-direction: column;
            }

            .type-toggle {
                flex-direction: column;
            }
        }

        /* DataTables Customization */
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            margin: 0 0.5rem;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-book"></i> Gerenciar Matérias</h1>
            <p>Adicione, edite e organize o conteúdo educacional dos seus cursos</p>
        </div>

        <div class="form-section">
            <h2><i class="fas fa-plus-circle"></i> Adicionar Nova Matéria</h2>
            
            <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == 1): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    Matéria adicionada com sucesso!
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" id="form-materia">
                <input type="hidden" name="adicionar" value="1">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nome">
                            <i class="fas fa-book"></i> Nome da Matéria
                        </label>
                        <input type="text" id="nome" name="nome" placeholder="Ex: Introdução à Programação" required>
                    </div>

                    <div class="form-group">
                        <label for="topico">
                            <i class="fas fa-tags"></i> Tópico
                        </label>
                        <input type="text" id="topico" name="topico" placeholder="Ex: Variáveis e Tipos de Dados" required>
                    </div>

                    <div class="form-group full-width">
                        <label for="curso_id">
                            <i class="fas fa-graduation-cap"></i> Curso Relacionado
                        </label>
                        <select id="curso_id" name="curso_id" required>
                            <option value="">Selecione um curso</option>
                            <?php foreach ($cursos as $curso): ?>
                                <option value="<?= $curso['id'] ?>"><?= htmlspecialchars($curso['nome']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label>
                            <i class="fas fa-folder-open"></i> Tipo de Conteúdo
                        </label>
                        <div class="type-toggle">
                            <div class="type-option active" data-type="pdf">
                                <i class="fas fa-file-pdf"></i> PDF
                            </div>
                            <div class="type-option" data-type="video">
                                <i class="fas fa-video"></i> Vídeo
                            </div>
                        </div>
                        <input type="hidden" name="tipo" id="tipo-input" value="pdf">
                    </div>
                </div>

                <div id="pdf-field" class="conditional-field">
                    <label>
                        <i class="fas fa-upload"></i> Arquivo PDF
                    </label>
                    <div class="file-upload-area" id="file-upload-area">
                        <div class="file-upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="file-upload-text">
                            <strong>Clique para selecionar</strong> ou arraste um arquivo PDF aqui
                        </div>
                        <input type="file" id="pdf_file" name="pdf_file" accept=".pdf" style="display: none;">
                        <div id="file-name" style="margin-top: 1rem; color: #3b82f6; font-weight: 500;"></div>
                    </div>
                </div>

                <div id="video-field" class="conditional-field" style="display: none;">
                    <label for="link">
                        <i class="fab fa-youtube"></i> Link do Vídeo
                    </label>
                    <input type="url" id="link" name="link" placeholder="Cole o link do vídeo aqui (YouTube, Vimeo, etc.)">
                </div>

                <button type="submit" class="btn btn-primary" style="margin-top: 1.5rem;">
                    <i class="fas fa-save"></i> Adicionar Matéria
                </button>
            </form>
        </div>

        <div class="table-section">
            <h2><i class="fas fa-list"></i> Matérias Cadastradas</h2>
            
            <table id="materiasTable" class="display">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Tópico</th>
                        <th>Tipo</th>
                        <th>Curso</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($materias as $materia): ?>
                        <tr>
                            <td><?= $materia['id'] ?></td>
                            <td><?= htmlspecialchars($materia['nome']) ?></td>
                            <td><?= htmlspecialchars($materia['topico']) ?></td>
                            <td>
                                <span class="badge badge-<?= $materia['tipo'] ?>">
                                    <?php if ($materia['tipo'] === 'pdf'): ?>
                                        <i class="fas fa-file-pdf"></i> PDF
                                    <?php else: ?>
                                        <i class="fas fa-video"></i> Vídeo
                                    <?php endif; ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($materia['curso_nome']) ?></td>
                            <td class="actions">
                                <button class="btn btn-secondary btn-sm" onclick="editarMateria(<?= $materia['id'] ?>)">
                                    <i class="fas fa-edit"></i> Editar
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="excluirMateria(<?= $materia['id'] ?>)">
                                    <i class="fas fa-trash"></i> Excluir
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="editMateriaModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-edit"></i> Editar Matéria</h3>
                <span class="close" onclick="closeModal('editMateriaModal')">&times;</span>
            </div>
            <form id="form-edit-materia" enctype="multipart/form-data">
                <input type="hidden" name="acao" value="editar">
                <input type="hidden" name="id" id="edit_materia_id">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="edit_nome"><i class="fas fa-book"></i> Nome da Matéria</label>
                        <input type="text" id="edit_nome" name="nome" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_topico"><i class="fas fa-tags"></i> Tópico</label>
                        <input type="text" id="edit_topico" name="topico" required>
                    </div>
                    <div class="form-group full-width">
                        <label for="edit_curso_id"><i class="fas fa-graduation-cap"></i> Curso Relacionado</label>
                        <select id="edit_curso_id" name="curso_id" required>
                            <option value="">Selecione um curso</option>
                            <?php 
                            // Re-fetch courses for the edit modal select to ensure it's fresh
                            $cursos_edit_query = $conn->query("SELECT id, nome FROM cursos");
                            while ($curso_edit = $cursos_edit_query->fetch_assoc()): 
                            ?>
                                <option value="<?= $curso_edit['id'] ?>"><?= htmlspecialchars($curso_edit['nome']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label><i class="fas fa-folder-open"></i> Tipo de Conteúdo</label>
                        <div class="type-toggle" id="edit-type-toggle">
                            <div class="type-option" data-type="pdf">
                                <i class="fas fa-file-pdf"></i> PDF
                            </div>
                            <div class="type-option" data-type="video">
                                <i class="fas fa-video"></i> Vídeo
                            </div>
                        </div>
                        <input type="hidden" name="tipo" id="edit-tipo-input">
                    </div>
                </div>

                <div id="edit-pdf-field" class="conditional-field">
                    <label><i class="fas fa-upload"></i> Arquivo PDF (deixe em branco para manter o atual)</label>
                    <div class="file-upload-area" id="edit-file-upload-area">
                        <div class="file-upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="file-upload-text">
                            <strong>Clique para selecionar</strong> ou arraste um arquivo PDF aqui
                        </div>
                        <input type="file" id="edit_pdf_file" name="edit_pdf_file" accept=".pdf" style="display: none;">
                        <div id="edit-file-name" style="margin-top: 1rem; color: #3b82f6; font-weight: 500;"></div>
                    </div>
                    <p style="margin-top: 0.5rem; font-size: 0.9em; color: #64748b;">Arquivo atual: <span id="current_pdf_file"></span></p>
                </div>

                <div id="edit-video-field" class="conditional-field" style="display: none;">
                    <label for="edit_link"><i class="fab fa-youtube"></i> Link do Vídeo</label>
                    <input type="url" id="edit_link" name="edit_link" placeholder="Cole o link do vídeo aqui (YouTube, Vimeo, etc.)">
                </div>

                <button type="submit" class="btn btn-primary" style="margin-top: 1.5rem;">
                    <i class="fas fa-sync-alt"></i> Salvar Alterações
                </button>
            </form>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $('#materiasTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json"
                }
            });

            // Lógica para alternar campos PDF/Vídeo no formulário de adição
            $('.type-toggle .type-option').on('click', function() {
                $('.type-toggle .type-option').removeClass('active');
                $(this).addClass('active');
                var type = $(this).data('type');
                $('#tipo-input').val(type);

                if (type === 'pdf') {
                    $('#pdf-field').show();
                    $('#video-field').hide();
                    $('#pdf_file').prop('required', true);
                    $('#link').prop('required', false);
                } else {
                    $('#pdf-field').hide();
                    $('#video-field').show();
                    $('#pdf_file').prop('required', false);
                    $('#link').prop('required', true);
                }
            });

            // Lógica de Drag & Drop para upload de PDF (adição)
            var fileUploadArea = $('#file-upload-area');
            var pdfFileInput = $('#pdf_file');
            var fileNameDisplay = $('#file-name');

            fileUploadArea.on('click', function() {
                pdfFileInput.trigger('click');
            });

            pdfFileInput.on('change', function() {
                if (this.files.length > 0) {
                    fileNameDisplay.text(this.files[0].name);
                } else {
                    fileNameDisplay.text('');
                }
            });

            fileUploadArea.on('dragover', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).addClass('dragover');
            });

            fileUploadArea.on('dragleave', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).removeClass('dragover');
            });

            fileUploadArea.on('drop', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).removeClass('dragover');
                var files = e.originalEvent.dataTransfer.files;
                if (files.length > 0) {
                    pdfFileInput.prop('files', files);
                    fileNameDisplay.text(files[0].name);
                }
            });


            // Lógica para alternar campos PDF/Vídeo no formulário de edição
            $('#edit-type-toggle .type-option').on('click', function() {
                $('#edit-type-toggle .type-option').removeClass('active');
                $(this).addClass('active');
                var type = $(this).data('type');
                $('#edit-tipo-input').val(type);

                if (type === 'pdf') {
                    $('#edit-pdf-field').show();
                    $('#edit-video-field').hide();
                    $('#edit_pdf_file').prop('required', false); // No upload é opcional na edição
                    $('#edit_link').prop('required', false);
                } else {
                    $('#edit-pdf-field').hide();
                    $('#edit-video-field').show();
                    $('#edit_pdf_file').prop('required', false);
                    $('#edit_link').prop('required', true);
                }
            });

            // Lógica de Drag & Drop para upload de PDF (edição)
            var editFileUploadArea = $('#edit-file-upload-area');
            var editPdfFileInput = $('#edit_pdf_file');
            var editFileNameDisplay = $('#edit-file-name');

            editFileUploadArea.on('click', function() {
                editPdfFileInput.trigger('click');
            });

            editPdfFileInput.on('change', function() {
                if (this.files.length > 0) {
                    editFileNameDisplay.text(this.files[0].name);
                } else {
                    editFileNameDisplay.text('');
                }
            });

            editFileUploadArea.on('dragover', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).addClass('dragover');
            });

            editFileUploadArea.on('dragleave', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).removeClass('dragover');
            });

            editFileUploadArea.on('drop', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).removeClass('dragover');
                var files = e.originalEvent.dataTransfer.files;
                if (files.length > 0) {
                    editPdfFileInput.prop('files', files);
                    editFileNameDisplay.text(files[0].name);
                }
            });

            // Submissão do formulário de edição via AJAX
            $('#form-edit-materia').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);

                $.ajax({
                    url: 'adicionar_materia.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire('Sucesso!', response.message, 'success').then(() => {
                                closeModal('editMateriaModal');
                                location.reload(); // Recarregar a página para ver as atualizações
                            });
                        } else {
                            Swal.fire('Erro!', response.message, 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire('Erro!', 'Ocorreu um erro ao processar a requisição.', 'error');
                        console.error(xhr.responseText);
                    }
                });
            });
        });

        function editarMateria(id) {
            $.ajax({
                url: 'adicionar_materia.php?acao=buscar_materia&id=' + id,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        var materia = response.data;
                        $('#edit_materia_id').val(materia.id);
                        $('#edit_nome').val(materia.nome);
                        $('#edit_topico').val(materia.topico);
                        $('#edit_curso_id').val(materia.curso_id);
                        $('#edit-tipo-input').val(materia.tipo);

                        // Define o tipo de conteúdo no modal de edição
                        $('#edit-type-toggle .type-option').removeClass('active');
                        $('#edit-type-toggle .type-option[data-type="' + materia.tipo + '"]').addClass('active');

                        if (materia.tipo === 'pdf') {
                            $('#edit-pdf-field').show();
                            $('#edit-video-field').hide();
                            $('#edit_pdf_file').prop('required', false); // Não é obrigatório ao editar
                            $('#edit_link').prop('required', false);
                            $('#edit-file-name').text(''); // Limpa o nome do arquivo selecionado
                            $('#current_pdf_file').text(materia.conteudo ? materia.conteudo.split('/').pop() : 'Nenhum');
                        } else {
                            $('#edit-pdf-field').hide();
                            $('#edit-video-field').show();
                            $('#edit_pdf_file').prop('required', false);
                            $('#edit_link').prop('required', true);
                            $('#edit_link').val(materia.conteudo);
                        }

                        openModal('editMateriaModal');
                    } else {
                        Swal.fire('Erro!', response.message, 'error');
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire('Erro!', 'Ocorreu um erro ao buscar a matéria para edição.', 'error');
                    console.error(xhr.responseText);
                }
            });
        }

        function excluirMateria(id) {
            Swal.fire({
                title: 'Tem certeza?',
                text: "Você não poderá reverter isso!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sim, excluir!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: 'adicionar_materia.php',
                        type: 'POST',
                        data: { acao: 'excluir', id: id },
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.fire('Excluído!', response.message, 'success').then(() => {
                                    location.reload(); // Recarregar a página para remover a matéria da tabela
                                });
                            } else {
                                Swal.fire('Erro!', response.message, 'error');
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire('Erro!', 'Ocorreu um erro ao excluir a matéria.', 'error');
                            console.error(xhr.responseText);
                        }
                    });
                }
            });
        }

        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex'; // Usar flex para centralizar
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
    </script>
</body>
</html>
