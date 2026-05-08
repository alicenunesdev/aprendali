<?php
session_start();
require_once 'auth/verificar_sessao.php';
require_once 'menu.php';

// Função para processar upload de imagem
function processarUploadImagem($arquivo) {
    $diretorio_upload = "uploads/imagens_questoes/";
    
    if (!file_exists($diretorio_upload)) {
        mkdir($diretorio_upload, 0777, true);
    }
    
    if (isset($arquivo) && $arquivo['error'] == 0) {
        $tipos_permitidos = array("image/jpeg", "image/jpg", "image/png", "image/gif");
        if (!in_array($arquivo['type'], $tipos_permitidos)) {
            return array('erro' => 'Tipo de arquivo não permitido. Use apenas JPG, PNG ou GIF.');
        }
        
        if ($arquivo['size'] > 2097152) {
            return array('erro' => 'Arquivo muito grande. Tamanho máximo: 2MB.');
        }
        
        $extensao = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
        $nome_arquivo = uniqid() . '.' . $extensao;
        $caminho_completo = $diretorio_upload . $nome_arquivo;
        
        if (move_uploaded_file($arquivo['tmp_name'], $caminho_completo)) {
            return array('sucesso' => true, 'caminho' => $caminho_completo);
        } else {
            return array('erro' => 'Erro ao fazer upload do arquivo.');
        }
    }
    
    return array('sucesso' => false);
}

// Obter dados do usuário da sessão
$user_id = $_SESSION['usuario_id'];
$user_profile = $_SESSION['usuario_perfil'];
$user_nome = $_SESSION['usuario_nome'] ?? 'Usuário';

// Buscar cursos baseado no perfil do usuário
$cursos = [];
$cursos_professor = [];
try {
    $pdo = getPDOConnection();
    
    if ($user_profile === 'admin') {
        $stmt = $pdo->prepare("SELECT id, nome FROM cursos WHERE ativo = 1 ORDER BY nome");
        $stmt->execute();
        $cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else if ($user_profile === 'professor') {
        $stmt = $pdo->prepare("
            SELECT id, nome 
            FROM cursos 
            WHERE professor_id = ? AND ativo = 1
            ORDER BY nome
        ");
        $stmt->execute([$user_id]);
        $cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($cursos as $curso) {
            $cursos_professor[] = $curso['id'];
        }
        
        if (empty($cursos)) {
            $stmt = $pdo->prepare("
                SELECT c.id, c.nome 
                FROM cursos c 
                INNER JOIN usuario u ON c.id = u.curso_id 
                WHERE u.id = ? AND c.ativo = 1
                ORDER BY c.nome
            ");
            $stmt->execute([$user_id]);
            $cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($cursos as $curso) {
                $cursos_professor[] = $curso['id'];
            }
        }
    }
    
    error_log("Cursos encontrados para usuário $user_id ($user_profile): " . count($cursos));
    
} catch (Exception $e) {
    error_log('Erro ao buscar cursos: ' . $e->getMessage());
    $erro = "Erro ao carregar cursos: " . $e->getMessage();
}

// Buscar simulados baseado no perfil do usuário
$simulados = [];
try {
    if ($user_profile === 'admin') {
        $stmt = $pdo->prepare("
            SELECT s.id, s.titulo, s.tempo_min, s.criado_em, c.nome as curso_nome 
            FROM simulados s 
            LEFT JOIN cursos c ON s.curso_id = c.id 
            ORDER BY s.criado_em DESC
        ");
        $stmt->execute();
        $simulados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else if ($user_profile === 'professor' && !empty($cursos_professor)) {
        $placeholders = str_repeat('?,', count($cursos_professor) - 1) . '?';
        $stmt = $pdo->prepare("
            SELECT s.id, s.titulo, s.tempo_min, s.criado_em, c.nome as curso_nome 
            FROM simulados s 
            LEFT JOIN cursos c ON s.curso_id = c.id 
            WHERE s.curso_id IN ($placeholders)
            ORDER BY s.criado_em DESC
        ");
        $stmt->execute($cursos_professor);
        $simulados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (Exception $e) {
    error_log('Erro ao buscar simulados: ' . $e->getMessage());
    $erro = "Erro ao carregar simulados.";
}

$sucesso = false;
$erro = '';
$modo_edicao = false;
$simulado_editando = null;
$mensagem_sucesso = '';
$questoes_existentes = [];

// Processamento de exclusão
if (isset($_POST['excluir']) && is_numeric($_POST['excluir'])) {
    $simulado_id = (int)$_POST['excluir'];
    $pode_excluir = false;
    
    try {
        if ($user_profile === 'admin') {
            $pode_excluir = true;
        } else if ($user_profile === 'professor') {
            if (!empty($cursos_professor)) {
                $placeholders = str_repeat('?,', count($cursos_professor) - 1) . '?';
                $stmt = $pdo->prepare("
                    SELECT s.id 
                    FROM simulados s 
                    WHERE s.id = ? AND s.curso_id IN ($placeholders)
                ");
                $params = array_merge([$simulado_id], $cursos_professor);
                $stmt->execute($params);
                $pode_excluir = $stmt->fetch(PDO::FETCH_ASSOC) !== false;
            }
        }
        
        if ($pode_excluir) {
            $pdo->beginTransaction();
            
            $stmt = $pdo->prepare("DELETE FROM questoes_simulado WHERE simulado_id = ?");
            $stmt->execute([$simulado_id]);
            
            $stmt = $pdo->prepare("DELETE FROM simulados WHERE id = ?");
            $stmt->execute([$simulado_id]);
            
            $pdo->commit();
            
            $sucesso = true;
            $mensagem_sucesso = "Simulado excluído com sucesso!";
            
            // Recarregar simulados
            if ($user_profile === 'admin') {
                $stmt = $pdo->prepare("
                    SELECT s.id, s.titulo, s.tempo_min, s.criado_em, c.nome as curso_nome 
                    FROM simulados s 
                    LEFT JOIN cursos c ON s.curso_id = c.id 
                    ORDER BY s.criado_em DESC
                ");
                $stmt->execute();
                $simulados = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } else if ($user_profile === 'professor' && !empty($cursos_professor)) {
                $placeholders = str_repeat('?,', count($cursos_professor) - 1) . '?';
                $stmt = $pdo->prepare("
                    SELECT s.id, s.titulo, s.tempo_min, s.criado_em, c.nome as curso_nome 
                    FROM simulados s 
                    LEFT JOIN cursos c ON s.curso_id = c.id 
                    WHERE s.curso_id IN ($placeholders)
                    ORDER BY s.criado_em DESC
                ");
                $stmt->execute($cursos_professor);
                $simulados = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            
        } else {
            $erro = "Você não tem permissão para excluir este simulado.";
        }
        
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollback();
        }
        error_log('Erro ao excluir simulado: ' . $e->getMessage());
        $erro = "Erro ao excluir simulado: " . $e->getMessage();
    }
}

// Verificar se está editando
if (isset($_GET['editar']) && is_numeric($_GET['editar'])) {
    $simulado_id = (int)$_GET['editar'];
    
    try {
        if ($user_profile === 'admin') {
            $stmt = $pdo->prepare("SELECT * FROM simulados WHERE id = ?");
            $stmt->execute([$simulado_id]);
        } else if ($user_profile === 'professor') {
            if (!empty($cursos_professor)) {
                $placeholders = str_repeat('?,', count($cursos_professor) - 1) . '?';
                $stmt = $pdo->prepare("
                    SELECT s.* 
                    FROM simulados s 
                    WHERE s.id = ? AND s.curso_id IN ($placeholders)
                ");
                $params = array_merge([$simulado_id], $cursos_professor);
                $stmt->execute($params);
            }
        }
        
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($resultado) {
            $simulado_editando = $resultado;
            $modo_edicao = true;
            
            // Buscar questões do simulado
            $stmt = $pdo->prepare("SELECT * FROM questoes_simulado WHERE simulado_id = ? ORDER BY id");
            $stmt->execute([$simulado_id]);
            $questoes_existentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } else {
            $erro = "Simulado não encontrado ou você não tem permissão para editá-lo.";
        }
        
    } catch (Exception $e) {
        error_log('Erro ao buscar simulado para edição: ' . $e->getMessage());
        $erro = "Erro ao carregar simulado para edição.";
    }
}

// Processamento do formulário (criar/editar)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['finalizar'])) {
    $curso_id = filter_var($_POST['curso_id'], FILTER_VALIDATE_INT);
    $titulo = trim($_POST['titulo']);
    $tempo_min = filter_var($_POST['tempo_min'], FILTER_VALIDATE_INT);
    $simulado_id = isset($_POST['simulado_id']) ? (int)$_POST['simulado_id'] : null;
    
    if ($user_profile === 'professor' && !empty($cursos_professor) && !in_array($curso_id, $cursos_professor)) {
        $erro = "Você só pode criar/editar simulados dos cursos em que está cadastrado.";
    } else {
        if (!$curso_id || $curso_id <= 0) {
            $erro = "Selecione um curso válido";
        } elseif (empty($titulo) || strlen($titulo) < 3) {
            $erro = "Título deve ter pelo menos 3 caracteres";
        } elseif (!$tempo_min || $tempo_min <= 0) {
            $erro = "Tempo deve ser um valor positivo";
        } elseif (empty($_POST['questoes_json'])) {
            $erro = "Nenhuma questão foi enviada.";
        } else {
            $questoes = json_decode($_POST['questoes_json'], true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                $erro = "Formato JSON das questões inválido: " . json_last_error_msg();
            } elseif (!is_array($questoes) || count($questoes) == 0) {
                $erro = "Nenhuma questão recebida. Adicione pelo menos uma questão.";
            } else {
                try {
                    $pdo->beginTransaction();
                    
                    if ($simulado_id) {
                        $pode_editar = false;
                        
                        if ($user_profile === 'admin') {
                            $pode_editar = true;
                        } else if ($user_profile === 'professor') {
                            if (!empty($cursos_professor)) {
                                $placeholders = str_repeat('?,', count($cursos_professor) - 1) . '?';
                                $stmt = $pdo->prepare("
                                    SELECT s.id 
                                    FROM simulados s 
                                    WHERE s.id = ? AND s.curso_id IN ($placeholders)
                                ");
                                $params = array_merge([$simulado_id], $cursos_professor);
                                $stmt->execute($params);
                                $pode_editar = $stmt->fetch(PDO::FETCH_ASSOC) !== false;
                            }
                        }
                        
                        if (!$pode_editar) {
                            throw new Exception("Você não tem permissão para editar este simulado.");
                        }
                        
                        $stmt = $pdo->prepare("UPDATE simulados SET curso_id = ?, titulo = ?, tempo_min = ? WHERE id = ?");
                        $stmt->execute([$curso_id, $titulo, $tempo_min, $simulado_id]);
                        
                        $stmt = $pdo->prepare("DELETE FROM questoes_simulado WHERE simulado_id = ?");
                        $stmt->execute([$simulado_id]);
                        
                        $simulado_final_id = $simulado_id;
                        $acao = "atualizado";
                    } else {
                        $stmt = $pdo->prepare("INSERT INTO simulados (curso_id, titulo, tempo_min) VALUES (?, ?, ?)");
                        $stmt->execute([$curso_id, $titulo, $tempo_min]);
                        
                        $simulado_final_id = $pdo->lastInsertId();
                        $acao = "criado";
                    }
                    
                    // CORREÇÃO: Query com imagem_caminho incluída
                    $stmt = $pdo->prepare("INSERT INTO questoes_simulado (simulado_id, pergunta, imagem_caminho, resposta_A, resposta_B, resposta_C, resposta_D, resposta_E, resposta_correta, descricao) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    
                    $questoes_inseridas = 0;
                    foreach ($questoes as $q) {
                        if (empty($q['pergunta']) || empty($q['resposta_A']) || empty($q['resposta_B']) || 
                            empty($q['resposta_C']) || empty($q['resposta_D']) || empty($q['resposta_correta'])) {
                            continue;
                        }
                        
                        if (!in_array($q['resposta_correta'], ['A', 'B', 'C', 'D', 'E'])) {
                            continue;
                        }
                        
                        $resposta_E = !empty($q['resposta_E']) ? $q['resposta_E'] : null;
                        $descricao = !empty($q['descricao']) ? $q['descricao'] : null;
                        
                        // CORREÇÃO: Processamento do upload de imagem
                        $caminho_imagem = null;
                        if (isset($_FILES['imagens_questoes']['name'][$q['id']]) && 
                            !empty($_FILES['imagens_questoes']['name'][$q['id']])) {
                            
                            $arquivo_imagem = array(
                                'name' => $_FILES['imagens_questoes']['name'][$q['id']],
                                'type' => $_FILES['imagens_questoes']['type'][$q['id']],
                                'tmp_name' => $_FILES['imagens_questoes']['tmp_name'][$q['id']],
                                'error' => $_FILES['imagens_questoes']['error'][$q['id']],
                                'size' => $_FILES['imagens_questoes']['size'][$q['id']]
                            );
                            
                            $resultado_upload = processarUploadImagem($arquivo_imagem);
                            
                            if (isset($resultado_upload['erro'])) {
                                throw new Exception("Erro no upload da imagem: " . $resultado_upload['erro']);
                            } elseif ($resultado_upload['sucesso']) {
                                $caminho_imagem = $resultado_upload['caminho'];
                            }
                        }
                        
                        // CORREÇÃO: Execute com imagem_caminho incluída
                        $stmt->execute([
                            $simulado_final_id,
                            $q['pergunta'],
                            $caminho_imagem,  // CAMPO ADICIONADO
                            $q['resposta_A'],
                            $q['resposta_B'],
                            $q['resposta_C'],
                            $q['resposta_D'],
                            $resposta_E,
                            $q['resposta_correta'],
                            $descricao
                        ]);
                        
                        $questoes_inseridas++;
                    }
                    
                    if ($questoes_inseridas == 0) {
                        throw new Exception("Nenhuma questão válida foi inserida. Verifique os dados.");
                    }
                    
                    $pdo->commit();
                    
                    $sucesso = true;
                    $mensagem_sucesso = "Simulado $acao com sucesso! {$questoes_inseridas} questões processadas.";
                    
                    $modo_edicao = false;
                    $simulado_editando = null;
                    
                    // Recarregar simulados
                    if ($user_profile === 'admin') {
                        $stmt = $pdo->prepare("
                            SELECT s.id, s.titulo, s.tempo_min, s.criado_em, c.nome as curso_nome 
                            FROM simulados s 
                            LEFT JOIN cursos c ON s.curso_id = c.id 
                            ORDER BY s.criado_em DESC
                        ");
                        $stmt->execute();
                        $simulados = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    } else if ($user_profile === 'professor' && !empty($cursos_professor)) {
                        $placeholders = str_repeat('?,', count($cursos_professor) - 1) . '?';
                        $stmt = $pdo->prepare("
                            SELECT s.id, s.titulo, s.tempo_min, s.criado_em, c.nome as curso_nome 
                            FROM simulados s 
                            LEFT JOIN cursos c ON s.curso_id = c.id 
                            WHERE s.curso_id IN ($placeholders)
                            ORDER BY s.criado_em DESC
                        ");
                        $stmt->execute($cursos_professor);
                        $simulados = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    }
                    
                } catch (Exception $e) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollback();
                    }
                    error_log('Erro ao processar simulado: ' . $e->getMessage());
                    $erro = "Erro ao processar simulado: " . $e->getMessage();
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $modo_edicao ? 'Editar Simulado' : 'Gerenciar Simulados'; ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
            color: #334155;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #0d3a7eff 0%, #6683acff 100%);
            color: white;
            padding: 2rem;
            text-align: center;
            position: relative;
        }

        .header h1 {
            font-size: 2.25rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .main-content {
            display: flex;
            min-height: 600px;
        }

        .sidebar {
            width: 350px;
            background: #f8fafc;
            border-right: 1px solid #e2e8f0;
            padding: 1.5rem;
        }

        .sidebar h3 {
            color: #475569;
            margin-bottom: 1rem;
            font-size: 1.125rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .sidebar h3 i {
            color: #64748b;
        }

        .simulado-item {
            background: white;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 0.75rem;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        .simulado-item:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-color: #cbd5e1;
        }

        .simulado-titulo {
            font-weight: 600;
            color: #475569;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .simulado-info {
            font-size: 0.875rem;
            color: #64748b;
            margin-bottom: 0.75rem;
        }

        .simulado-info div {
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .simulado-info i {
            width: 14px;
            color: #94a3b8;
        }

        .simulado-acoes {
            display: flex;
            gap: 0.5rem;
        }

        .btn-editar {
            background: #f59e0b;
            color: white;
            border: none;
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.75rem;
            text-decoration: none;
            transition: background 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .btn-editar:hover {
            background: #d97706;
        }

        .btn-excluir {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.75rem;
            transition: background 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .btn-excluir:hover {
            background: #dc2626;
        }

        .btn-novo {
            background: #10b981;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.875rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            transition: background 0.2s ease;
            font-weight: 500;
        }

        .btn-novo:hover {
            background: #059669;
        }

        .form-container {
            flex: 1;
            padding: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #475569;
            font-size: 0.875rem;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 0.875rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="file"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .questoes-container {
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            background: #f8fafc;
        }

        .questao-item {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid #e2e8f0;
            position: relative;
        }

        .questao-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .questao-numero {
            background: #475569;
            color: white;
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .btn-remover {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.75rem;
            transition: background 0.2s ease;
        }

        .btn-remover:hover {
            background: #dc2626;
        }

        .respostas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .resposta-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .resposta-letra {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #475569;
            font-size: 0.875rem;
        }

        .resposta-item input[type="text"] {
            flex: 1;
        }

        .resposta-correta {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-top: 1rem;
            padding: 0.75rem;
            background: #f0f9ff;
            border: 1px solid #e0f2fe;
            border-radius: 6px;
        }

        .buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .btn-secondary {
            background: #64748b;
            color: white;
        }

        .btn-secondary:hover {
            background: #475569;
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-cancel {
            background: #ef4444;
            color: white;
        }

        .btn-cancel:hover {
            background: #dc2626;
        }

        .alert {
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 8px;
            font-weight: 500;
        }

        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #dcfce7;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #64748b;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .modo-edicao {
            background: #fef3c7;
            border: 1px solid #fbbf24;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            color: #92400e;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: white;
            margin: 15% auto;
            padding: 2rem;
            border-radius: 12px;
            width: 400px;
            text-align: center;
        }

        .modal-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 1.5rem;
        }

        .permissao-info {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            color: #1e40af;
        }

        .cursos-count {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 0.75rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            font-size: 0.875rem;
            color: #475569;
        }

        .debug-info {
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            font-size: 0.875rem;
            color: #374151;
        }

        .preview-imagem {
            max-width: 300px;
            height: auto;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-top: 10px;
        }

        .imagem-atual {
            margin-bottom: 15px;
            padding: 15px;
            background: #f0f9ff;
            border: 1px solid #0ea5e9;
            border-radius: 8px;
        }

        .text-muted {
            color: #6b7280;
            font-size: 0.875rem;
        }

        @media (max-width: 768px) {
            .container {
                margin: 0.5rem;
            }
            
            .main-content {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #e2e8f0;
            }
            
            .form-container {
                padding: 1.5rem;
            }
            
            .header {
                padding: 1.5rem;
            }
            
            .header h1 {
                font-size: 1.875rem;
            }
            
            .respostas-grid {
                grid-template-columns: 1fr;
            }
            
            .buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>
                <i class="fas fa-clipboard-list"></i>
                <?php echo $modo_edicao ? 'Editar Simulado' : 'Gerenciar Simulados'; ?>
            </h1>
            <p><?php echo $modo_edicao ? 'Edite as informações do simulado' : 'Crie e gerencie seus simulados'; ?></p>
        </div>

        <div class="main-content">
            <div class="sidebar">
                <h3>
                    <i class="fas fa-list"></i>
                    Simulados <?php echo $user_profile === 'admin' ? 'do Sistema' : 'dos Seus Cursos'; ?>
                </h3>
                
                <?php if (!$modo_edicao): ?>
                    <a href="?novo=1" class="btn-novo">
                        <i class="fas fa-plus"></i>
                        Novo Simulado
                    </a>
                <?php endif; ?>
                
                <?php if ($user_profile === 'professor'): ?>
                    <div class="debug-info">
                        <strong>🔍 Debug Professor:</strong><br>
                        ID: <?php echo $user_id; ?><br>
                        Perfil: <?php echo $user_profile; ?><br>
                        Cursos encontrados: <?php echo count($cursos); ?><br>
                        <?php foreach ($cursos as $curso): ?>
                            • <?php echo $curso['id']; ?> - <?php echo htmlspecialchars($curso['nome']); ?><br>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($user_profile === 'professor'): ?>
                    <div class="cursos-count">
                        <i class="fas fa-graduation-cap"></i>
                        <strong>Cursos disponíveis:</strong> <?php echo count($cursos); ?>
                    </div>
                    <div class="permissao-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Informação:</strong> Você pode criar simulados para todos os cursos em que está cadastrado.
                    </div>
                <?php endif; ?>
                
                <?php if (empty($simulados)): ?>
                    <div class="empty-state">
                        <i class="fas fa-clipboard-list"></i>
                        <p>Nenhum simulado encontrado</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($simulados as $sim): ?>
                        <div class="simulado-item">
                            <div class="simulado-titulo"><?php echo htmlspecialchars($sim['titulo']); ?></div>
                            <div class="simulado-info">
                                <div>
                                    <i class="fas fa-book"></i>
                                    <?php echo htmlspecialchars($sim['curso_nome']); ?>
                                </div>
                                <div>
                                    <i class="fas fa-clock"></i>
                                    <?php echo $sim['tempo_min']; ?> minutos
                                </div>
                            </div>
                            <div class="simulado-acoes">
                                <a href="?editar=<?php echo $sim['id']; ?>" class="btn-editar">
                                    <i class="fas fa-edit"></i>
                                    Editar
                                </a>
                                <button type="button" class="btn-excluir" onclick="confirmarExclusao(<?php echo $sim['id']; ?>, '<?php echo addslashes($sim['titulo']); ?>')">
                                    <i class="fas fa-trash"></i>
                                    Excluir
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="form-container">
                <?php if ($modo_edicao): ?>
                    <div class="modo-edicao">
                        <i class="fas fa-edit"></i>
                        <strong>Modo Edição:</strong> Você está editando o simulado "<?php echo htmlspecialchars($simulado_editando['titulo']); ?>"
                    </div>
                <?php endif; ?>

                <?php if ($sucesso): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <?php echo htmlspecialchars($mensagem_sucesso); ?>
                    </div>
                <?php endif; ?>

                <?php if ($erro): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo htmlspecialchars($erro); ?>
                    </div>
                <?php endif; ?>

                <?php if ($modo_edicao || isset($_GET['novo'])): ?>
                    <form id="formSimulado" method="POST" enctype="multipart/form-data">
                        <?php if ($modo_edicao): ?>
                            <input type="hidden" name="simulado_id" value="<?php echo $simulado_editando['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="form-group">
                            <label for="curso_id">
                                <i class="fas fa-graduation-cap"></i>
                                Curso:
                            </label>
                            <select id="curso_id" name="curso_id" required>
                                <option value="">Selecione um curso</option>
                                <?php foreach ($cursos as $curso): ?>
                                    <option value="<?php echo $curso['id']; ?>" 
                                        <?php echo ($modo_edicao && $simulado_editando['curso_id'] == $curso['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($curso['nome']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="titulo">
                                <i class="fas fa-heading"></i>
                                Título do Simulado:
                            </label>
                            <input type="text" id="titulo" name="titulo" 
                                value="<?php echo $modo_edicao ? htmlspecialchars($simulado_editando['titulo']) : ''; ?>" 
                                placeholder="Digite o título do simulado..." required>
                        </div>

                        <div class="form-group">
                            <label for="tempo_min">
                                <i class="fas fa-stopwatch"></i>
                                Tempo (minutos):
                            </label>
                            <input type="number" id="tempo_min" name="tempo_min" min="1" 
                                value="<?php echo $modo_edicao ? $simulado_editando['tempo_min'] : ''; ?>" 
                                placeholder="Ex: 60" required>
                        </div>

                        <div class="form-group">
                            <label>
                                <i class="fas fa-question-circle"></i>
                                Questões:
                            </label>
                            <div class="questoes-container" id="questoesContainer">
                                <div class="empty-state">
                                    <i class="fas fa-clipboard-question"></i>
                                    <p>Nenhuma questão adicionada ainda</p>
                                    <p>Clique em "Adicionar Questão" para começar</p>
                                </div>
                            </div>
                        </div>

                        <div class="buttons">
                            <button type="button" class="btn btn-secondary" onclick="adicionarQuestao()">
                                <i class="fas fa-plus"></i>
                                Adicionar Questão
                            </button>
                            <button type="submit" name="finalizar" class="btn btn-success">
                                <i class="fas fa-save"></i>
                                <?php echo $modo_edicao ? 'Atualizar Simulado' : 'Criar Simulado'; ?>
                            </button>
                            <?php if ($modo_edicao): ?>
                                <a href="?" class="btn btn-cancel">
                                    <i class="fas fa-times"></i>
                                    Cancelar
                                </a>
                            <?php endif; ?>
                        </div>

                        <input type="hidden" name="questoes_json" id="questoesJson">
                    </form>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-clipboard-list"></i>
                        <h3>Bem-vindo ao Gerenciador de Simulados</h3>
                        <p>Selecione um simulado na barra lateral para editar ou clique em "Novo Simulado" para criar um novo.</p>
                        
                        <?php if ($user_profile === 'professor'): ?>
                            <div class="permissao-info" style="margin-top: 2rem;">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <strong>Acesso de Professor:</strong> Você pode criar simulados para todos os cursos em que está cadastrado (<?php echo count($cursos); ?> curso<?php echo count($cursos) != 1 ? 's' : ''; ?>).
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmação de Exclusão -->
    <div id="modalExclusao" class="modal">
        <div class="modal-content">
            <h3>
                <i class="fas fa-exclamation-triangle" style="color: #ef4444;"></i>
                Confirmar Exclusão
            </h3>
            <p>Tem certeza que deseja excluir o simulado "<span id="tituloExclusao"></span>"?</p>
            <p><strong>Esta ação não pode ser desfeita!</strong></p>
            
            <div class="modal-buttons">
                <button type="button" class="btn btn-secondary" onclick="fecharModal()">
                    <i class="fas fa-times"></i>
                    Cancelar
                </button>
                <form id="formExclusao" method="POST" style="display: inline;">
                    <input type="hidden" name="excluir" id="idExclusao">
                    <button type="submit" class="btn btn-cancel">
                        <i class="fas fa-trash"></i>
                        Confirmar Exclusão
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        let questoes = [];
        let contadorQuestoes = 0;

        // Carregar questões existentes se estiver editando
        <?php if ($modo_edicao && !empty($questoes_existentes)): ?>
            <?php foreach ($questoes_existentes as $index => $questao): ?>
                contadorQuestoes++;
                questoes.push({
                    id: contadorQuestoes,
                    pergunta: <?php echo json_encode($questao['pergunta']); ?>,
                    imagem_caminho: <?php echo json_encode($questao['imagem_caminho'] ?? ''); ?>,
                    resposta_A: <?php echo json_encode($questao['resposta_A']); ?>,
                    resposta_B: <?php echo json_encode($questao['resposta_B']); ?>,
                    resposta_C: <?php echo json_encode($questao['resposta_C']); ?>,
                    resposta_D: <?php echo json_encode($questao['resposta_D']); ?>,
                    resposta_E: <?php echo json_encode($questao['resposta_E'] ?? ''); ?>,
                    resposta_correta: <?php echo json_encode($questao['resposta_correta']); ?>,
                    descricao: <?php echo json_encode($questao['descricao'] ?? ''); ?>
                });
            <?php endforeach; ?>
            
            document.addEventListener('DOMContentLoaded', function() {
                renderizarQuestoes();
            });
        <?php endif; ?>

        function confirmarExclusao(id, titulo) {
            document.getElementById('idExclusao').value = id;
            document.getElementById('tituloExclusao').textContent = titulo;
            document.getElementById('modalExclusao').style.display = 'block';
        }

        function fecharModal() {
            document.getElementById('modalExclusao').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('modalExclusao');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }

        function adicionarQuestao() {
            contadorQuestoes++;
            const questao = {
                id: contadorQuestoes,
                pergunta: '',
                imagem_caminho: '',
                resposta_A: '',
                resposta_B: '',
                resposta_C: '',
                resposta_D: '',
                resposta_E: '',
                resposta_correta: 'A',
                descricao: ''
            };

            questoes.push(questao);
            renderizarQuestoes();
        }

        function removerQuestao(id) {
            questoes = questoes.filter(q => q.id !== id);
            renderizarQuestoes();
        }

        function renderizarQuestoes() {
            const container = document.getElementById('questoesContainer');
            
            if (questoes.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-clipboard-question"></i>
                        <p>Nenhuma questão adicionada ainda</p>
                        <p>Clique em "Adicionar Questão" para começar</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = questoes.map((questao, index) => `
                <div class="questao-item">
                    <div class="questao-header">
                        <span class="questao-numero">
                            Questão ${index + 1}
                        </span>
                        <button type="button" class="btn-remover" onclick="removerQuestao(${questao.id})">
                            <i class="fas fa-trash"></i>
                            Remover
                        </button>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <i class="fas fa-question-circle"></i>
                            Pergunta:
                        </label>
                        <textarea rows="3" onchange="atualizarQuestao(${questao.id}, 'pergunta', this.value)" 
                                  placeholder="Digite a pergunta aqui..." required>${questao.pergunta}</textarea>
                    </div>

                    ${questao.imagem_caminho ? `
                        <div class="imagem-atual">
                            <label class="text-muted">
                                <i class="fas fa-image"></i>
                                Imagem atual:
                            </label><br>
                            <img src="${questao.imagem_caminho}" class="preview-imagem" alt="Imagem da questão">
                        </div>
                    ` : ''}
                    
                    <div class="form-group">
                        <label>
                            <i class="fas fa-image"></i>
                            Imagem da Pergunta (opcional):
                        </label>
                        <input type="file" name="imagens_questoes[${questao.id}]" 
                               accept="image/jpeg,image/jpg,image/png,image/gif" 
                               onchange="previewImagem(this, ${questao.id})">
                        <small class="text-muted">Formatos aceitos: JPG, PNG, GIF. Tamanho máximo: 2MB</small>
                        <div id="preview_${questao.id}" style="margin-top: 10px;"></div>
                    </div>
                    
                    <div class="respostas-grid">
                        <div class="resposta-item">
                            <div class="resposta-letra">A</div>
                            <input type="text" placeholder="Resposta A" onchange="atualizarQuestao(${questao.id}, 'resposta_A', this.value)" value="${questao.resposta_A}" required>
                        </div>
                        <div class="resposta-item">
                            <div class="resposta-letra">B</div>
                            <input type="text" placeholder="Resposta B" onchange="atualizarQuestao(${questao.id}, 'resposta_B', this.value)" value="${questao.resposta_B}" required>
                        </div>
                        <div class="resposta-item">
                            <div class="resposta-letra">C</div>
                            <input type="text" placeholder="Resposta C" onchange="atualizarQuestao(${questao.id}, 'resposta_C', this.value)" value="${questao.resposta_C}" required>
                        </div>
                        <div class="resposta-item">
                            <div class="resposta-letra">D</div>
                            <input type="text" placeholder="Resposta D" onchange="atualizarQuestao(${questao.id}, 'resposta_D', this.value)" value="${questao.resposta_D}" required>
                        </div>
                        <div class="resposta-item">
                            <div class="resposta-letra">E</div>
                            <input type="text" placeholder="Resposta E (opcional)" onchange="atualizarQuestao(${questao.id}, 'resposta_E', this.value)" value="${questao.resposta_E}">
                        </div>
                    </div>
                    
                    <div class="resposta-correta">
                        <label>
                            <i class="fas fa-check-circle"></i>
                            Resposta Correta:
                        </label>
                        <select onchange="atualizarQuestao(${questao.id}, 'resposta_correta', this.value)" required>
                            <option value="A" ${questao.resposta_correta === 'A' ? 'selected' : ''}>A</option>
                            <option value="B" ${questao.resposta_correta === 'B' ? 'selected' : ''}>B</option>
                            <option value="C" ${questao.resposta_correta === 'C' ? 'selected' : ''}>C</option>
                            <option value="D" ${questao.resposta_correta === 'D' ? 'selected' : ''}>D</option>
                            <option value="E" ${questao.resposta_correta === 'E' ? 'selected' : ''}>E</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <i class="fas fa-info-circle"></i>
                            Descrição/Explicação (opcional):
                        </label>
                        <textarea rows="2" placeholder="Explicação da resposta correta" 
                                  onchange="atualizarQuestao(${questao.id}, 'descricao', this.value)">${questao.descricao}</textarea>
                    </div>
                </div>
            `).join('');
        }

        function atualizarQuestao(id, campo, valor) {
            const questao = questoes.find(q => q.id === id);
            if (questao) {
                questao[campo] = valor;
            }
        }

        function previewImagem(input, questaoId) {
            const previewContainer = document.getElementById(`preview_${questaoId}`);
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewContainer.innerHTML = `
                        <img src="${e.target.result}" 
                             class="preview-imagem" 
                             alt="Preview da imagem">
                    `;
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                previewContainer.innerHTML = '';
            }
        }

        const form = document.getElementById('formSimulado');
        if (form) {
            form.addEventListener('submit', function(e) {
                if (questoes.length === 0) {
                    e.preventDefault();
                    alert('Adicione pelo menos uma questão antes de salvar o simulado.');
                    return false;
                }
                document.getElementById('questoesJson').value = JSON.stringify(questoes);
            });
        }
    </script>
</body>
</html>
