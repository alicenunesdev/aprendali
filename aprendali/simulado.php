<?php
session_start();
require_once 'auth/verificar_sessao.php';
require_once 'menu.php';

// Obter dados do usuário da sessão
$user_id = $_SESSION['usuario_id'];
$user_profile = $_SESSION['usuario_perfil'];
$user_nome = $_SESSION['usuario_nome'] ?? 'Usuário';

// Buscar curso do aluno
$user_curso_id = null;
try {
    $pdo = getPDOConnection();
    $stmt = $pdo->prepare("SELECT curso_id FROM usuario WHERE id = ?");
    $stmt->execute([$user_id]);
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    $user_curso_id = $resultado ? $resultado['curso_id'] : null;
} catch (Exception $e) {
    error_log('Erro ao buscar curso do usuário: ' . $e->getMessage());
}

// Buscar simulados disponíveis para o curso do aluno
$simulados_disponiveis = [];
if ($user_curso_id) {
    try {
        $stmt = $pdo->prepare("
            SELECT s.id, s.titulo, s.tempo_min, c.nome as curso_nome,
                   (SELECT COUNT(*) FROM questoes_simulado WHERE simulado_id = s.id) as total_questoes
            FROM simulados s 
            LEFT JOIN cursos c ON s.curso_id = c.id 
            WHERE s.curso_id = ?
            ORDER BY s.titulo
        ");
        $stmt->execute([$user_curso_id]);
        $simulados_disponiveis = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log('Erro ao buscar simulados: ' . $e->getMessage());
    }
}

// NOVO: Processar download de simulado específico em PDF
if (isset($_POST['download_simulado_pdf']) && isset($_POST['simulado_id_download'])) {
    try {
        $simulado_id_download = (int)$_POST['simulado_id_download'];
        
        // Buscar informações do simulado específico
        $stmt_simulado = $pdo->prepare("
            SELECT s.*, c.nome as curso_nome
            FROM simulados s 
            LEFT JOIN cursos c ON s.curso_id = c.id 
            WHERE s.id = ?
        ");
        $stmt_simulado->execute([$simulado_id_download]);
        $simulado_info = $stmt_simulado->fetch(PDO::FETCH_ASSOC);
        
        if (!$simulado_info) {
            die('Simulado não encontrado');
        }
        
        // Buscar questões do simulado específico
        $stmt_questoes = $pdo->prepare("
            SELECT id, pergunta, resposta_A, resposta_B, resposta_C, resposta_D, resposta_E, descricao
            FROM questoes_simulado 
            WHERE simulado_id = ? 
            ORDER BY id
        ");
        $stmt_questoes->execute([$simulado_id_download]);
        $questoes = $stmt_questoes->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($questoes)) {
            die('Nenhuma questão encontrada para este simulado');
        }
        
        // Verificar biblioteca FPDF
        $caminhos_fpdf = [
            'fpdf/fpdf.php',
            'fpdf.php',
            'libraries/fpdf/fpdf.php',
            'vendor/fpdf/fpdf.php',
            '../fpdf/fpdf.php'
        ];
        
        $fpdf_encontrado = false;
        foreach ($caminhos_fpdf as $caminho) {
            if (file_exists($caminho)) {
                require_once $caminho;
                $fpdf_encontrado = true;
                break;
            }
        }
        
        if (!$fpdf_encontrado) {
            die('Biblioteca FPDF não encontrada nos caminhos: ' . implode(', ', $caminhos_fpdf));
        }
        
        if (!class_exists('FPDF')) {
            die('Classe FPDF não foi carregada corretamente');
        }
        
        // Limpar buffer
        while (ob_get_level()) {
            ob_end_clean();
        }
        
        // Criar o PDF
        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 18);
        
        // Cabeçalho
        $pdf->Cell(0, 15, utf8_decode('SIMULADO - QUESTÕES PARA IMPRESSÃO'), 0, 1, 'C');
        $pdf->Ln(5);
        
        // Informações do simulado
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(0, 10, utf8_decode('Título: ' . $simulado_info['titulo']), 0, 1);
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(0, 8, utf8_decode('Curso: ' . ($simulado_info['curso_nome'] ?? 'Não informado')), 0, 1);
        $pdf->Cell(0, 8, utf8_decode('Tempo: ' . ($simulado_info['tempo_min'] ?? 'Não informado') . ' minutos'), 0, 1);
        $pdf->Cell(0, 8, utf8_decode('Total de Questões: ' . count($questoes)), 0, 1);
        $pdf->Cell(0, 8, utf8_decode('Data de Geração: ' . date('d/m/Y H:i')), 0, 1);
        $pdf->Ln(10);
        
        // Linha separadora
        $pdf->SetDrawColor(200, 200, 200);
        $pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
        $pdf->Ln(10);
        
        // Questões SEM mostrar respostas corretas
        $contador = 1;
        foreach ($questoes as $questao) {
            // Verificar se precisa de nova página
            if ($pdf->GetY() > 240) {
                $pdf->AddPage();
            }
            
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->MultiCell(0, 8, utf8_decode($contador . '. ' . $questao['pergunta']));
            $pdf->Ln(3);
            
            // Alternativas SEM indicar qual é a correta
            $pdf->SetFont('Arial', '', 11);
            $opcoes = ['A', 'B', 'C', 'D', 'E'];
            
            foreach ($opcoes as $letra) {
                $resposta = $questao['resposta_' . $letra] ?? '';
                if (!empty($resposta)) {
                    // SEM mostrar qual é a resposta correta
                    $pdf->MultiCell(0, 6, utf8_decode('   ' . $letra . ') ' . $resposta));
                }
            }
            
            $pdf->Ln(8);
            $contador++;
            
            // Linha separadora entre questões (exceto na última)
            if ($contador <= count($questoes)) {
                $pdf->SetDrawColor(230, 230, 230);
                $pdf->Line(20, $pdf->GetY(), 190, $pdf->GetY());
                $pdf->Ln(5);
            }
        }
        
        // Rodapé
        $pdf->SetY(-30);
        $pdf->SetFont('Arial', 'I', 8);
        $pdf->SetTextColor(128, 128, 128);
        $pdf->Cell(0, 10, utf8_decode('Simulado para impressão - Gerado em: ' . date('d/m/Y H:i:s') . ' - AprendaAli'), 0, 0, 'C');
        
        // Nome do arquivo
        $nome_arquivo = 'simulado_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $simulado_info['titulo']) . '_' . date('Y-m-d') . '.pdf';
        
        // Forçar download
        $pdf->Output('D', $nome_arquivo);
        exit;
        
    } catch (Exception $e) {
        error_log('Erro ao gerar PDF: ' . $e->getMessage());
        die('Erro ao gerar PDF das questões: ' . $e->getMessage());
    }
}

// Processar início do simulado
$simulado_iniciado = false;
$simulado_dados = null;
$questoes = [];
$erro = '';

if (isset($_POST['iniciar_simulado']) && isset($_POST['simulado_id'])) {
    $simulado_id = (int)$_POST['simulado_id'];
    
    try {
        // Buscar dados do simulado
        $stmt = $pdo->prepare("
            SELECT s.*, c.nome as curso_nome 
            FROM simulados s 
            LEFT JOIN cursos c ON s.curso_id = c.id 
            WHERE s.id = ? AND s.curso_id = ?
        ");
        $stmt->execute([$simulado_id, $user_curso_id]);
        $simulado_dados = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($simulado_dados) {
            // Buscar questões do simulado
            $stmt = $pdo->prepare("
                SELECT id, pergunta, resposta_A, resposta_B, resposta_C, resposta_D, resposta_E, descricao
                FROM questoes_simulado 
                WHERE simulado_id = ? 
                ORDER BY id
            ");
            $stmt->execute([$simulado_id]);
            $questoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (!empty($questoes)) {
                $simulado_iniciado = true;
                $_SESSION['simulado_ativo'] = [
                    'id' => $simulado_id,
                    'inicio' => time(),
                    'tempo_limite' => $simulado_dados['tempo_min'] * 60
                ];
            } else {
                $erro = "Este simulado não possui questões.";
            }
        } else {
            $erro = "Simulado não encontrado ou não disponível para seu curso.";
        }
    } catch (Exception $e) {
        error_log('Erro ao iniciar simulado: ' . $e->getMessage());
        $erro = "Erro ao carregar simulado.";
    }
}

// Processar finalização do simulado
$resultado_final = null;
if (isset($_POST['finalizar_simulado']) && isset($_SESSION['simulado_ativo'])) {
    $simulado_id = $_SESSION['simulado_ativo']['id'];
    $respostas = $_POST['respostas'] ?? [];
    
    try {
        // Buscar respostas corretas
        $stmt = $pdo->prepare("
            SELECT id, resposta_correta 
            FROM questoes_simulado 
            WHERE simulado_id = ?
        ");
        $stmt->execute([$simulado_id]);
        $respostas_corretas = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        
        // Calcular resultado
        $total_questoes = count($respostas_corretas);
        $acertos = 0;
        $detalhes = [];
        
        foreach ($respostas_corretas as $questao_id => $resposta_correta) {
            $resposta_aluno = $respostas[$questao_id] ?? '';
            $acertou = ($resposta_aluno === $resposta_correta);
            
            if ($acertou) {
                $acertos++;
            }
            
            $detalhes[] = [
                'questao_id' => $questao_id,
                'resposta_aluno' => $resposta_aluno,
                'resposta_correta' => $resposta_correta,
                'acertou' => $acertou
            ];
        }
        
        $percentual = $total_questoes > 0 ? ($acertos / $total_questoes) * 100 : 0;
        
        // Salvar resultado no banco
        $tempo_gasto = time() - $_SESSION['simulado_ativo']['inicio'];
        $stmt = $pdo->prepare("
            INSERT INTO resultados_simulado (usuario_id, simulado_id, acertos, total_questoes, percentual, tempo_gasto, data_realizacao)
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$user_id, $simulado_id, $acertos, $total_questoes, $percentual, $tempo_gasto]);
        
        $resultado_final = [
            'acertos' => $acertos,
            'total_questoes' => $total_questoes,
            'percentual' => $percentual,
            'tempo_gasto' => $tempo_gasto,
            'detalhes' => $detalhes
        ];
        
        // Limpar sessão
        unset($_SESSION['simulado_ativo']);
        
    } catch (Exception $e) {
        error_log('Erro ao finalizar simulado: ' . $e->getMessage());
        $erro = "Erro ao processar resultado.";
    }
}

// Verificar se há simulado em andamento
$simulado_em_andamento = isset($_SESSION['simulado_ativo']);
if ($simulado_em_andamento && !$simulado_iniciado) {
    // Recuperar dados do simulado em andamento
    $simulado_id = $_SESSION['simulado_ativo']['id'];
    
    try {
        $stmt = $pdo->prepare("
            SELECT s.*, c.nome as curso_nome 
            FROM simulados s 
            LEFT JOIN cursos c ON s.curso_id = c.id 
            WHERE s.id = ?
        ");
        $stmt->execute([$simulado_id]);
        $simulado_dados = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($simulado_dados) {
            $stmt = $pdo->prepare("
                SELECT id, pergunta, resposta_A, resposta_B, resposta_C, resposta_D, resposta_E, descricao
                FROM questoes_simulado 
                WHERE simulado_id = ? 
                ORDER BY id
            ");
            $stmt->execute([$simulado_id]);
            $questoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $simulado_iniciado = true;
        }
    } catch (Exception $e) {
        error_log('Erro ao recuperar simulado: ' . $e->getMessage());
        unset($_SESSION['simulado_ativo']);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulados - AprendaAli</title>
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
            background: linear-gradient(135deg, #193b6bff 0%, #5376a7ff 100%);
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

        .content {
            padding: 2rem;
        }

        .simulados-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .simulado-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.2s ease;
            position: relative;
        }

        .simulado-card:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border-color: #3b82f6;
        }

        .simulado-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 1rem;
        }

        .simulado-info {
            color: #64748b;
            margin-bottom: 1.5rem;
        }

        .simulado-info div {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .simulado-info i {
            width: 16px;
            color: #94a3b8;
        }

        .btn-iniciar {
            background: #10b981;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.875rem;
            font-weight: 600;
            transition: background 0.2s ease;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-iniciar:hover {
            background: #059669;
        }

        /* Estilos para o botão de download PDF */
        .botao-download-pdf {
            margin-top: 10px;
            text-align: center;
        }

        .btn-download-pdf {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
            font-weight: 600;
        }

        .btn-download-pdf:hover {
            background: linear-gradient(135deg, #c82333, #a71e2a);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
        }

        .simulado-area {
            background: #f8fafc;
            border-radius: 12px;
            padding: 2rem;
        }

        .simulado-header {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid #e2e8f0;
        }

        .timer {
            background: #ef4444;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-size: 1.25rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 1rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .timer.warning {
            background: #f59e0b;
        }

        .timer.danger {
            background: #ef4444;
            animation: pulse 1s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .questao {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid #e2e8f0;
        }

        .questao-numero {
            background: #475569;
            color: white;
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.875rem;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .questao-pergunta {
            font-size: 1.1rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .opcoes {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .opcao {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .opcao:hover {
            border-color: #3b82f6;
            background: #f0f9ff;
        }

        .opcao.selected {
            border-color: #3b82f6;
            background: #dbeafe;
        }

        .opcao input[type="radio"] {
            appearance: none;
            width: 20px;
            height: 20px;
            border: 2px solid #d1d5db;
            border-radius: 50%;
            position: relative;
        }

        .opcao input[type="radio"]:checked {
            border-color: #3b82f6;
            background: #3b82f6;
        }

        .opcao input[type="radio"]:checked::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
        }

        .opcao-letra {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 50%;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #475569;
            font-size: 0.875rem;
        }

        .opcao-texto {
            flex: 1;
            font-size: 0.95rem;
            color: #374151;
        }

        .btn-finalizar {
            background: #ef4444;
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: background 0.2s ease;
            position: sticky;
            bottom: 2rem;
            margin: 2rem auto;
            display: block;
        }

        .btn-finalizar:hover {
            background: #dc2626;
        }

        .resultado {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
        }

        .resultado-score {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .resultado-score.excelente {
            color: #10b981;
        }

        .resultado-score.bom {
            color: #3b82f6;
        }

        .resultado-score.regular {
            color: #f59e0b;
        }

        .resultado-score.ruim {
            color: #ef4444;
        }

        .resultado-detalhes {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin: 2rem 0;
        }

        .resultado-item {
            background: #f8fafc;
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .resultado-label {
            font-size: 0.875rem;
            color: #64748b;
            margin-bottom: 0.25rem;
        }

        .resultado-valor {
            font-size: 1.25rem;
            font-weight: 600;
            color: #374151;
        }

        .btn-novo-simulado {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.875rem;
            font-weight: 600;
            transition: background 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-novo-simulado:hover {
            background: #2563eb;
        }

        .alert {
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 8px;
            font-weight: 500;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert-info {
            background: #eff6ff;
            color: #1e40af;
            border: 1px solid #bfdbfe;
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

        @media (max-width: 768px) {
            .container {
                margin: 0.5rem;
            }
            
            .content {
                padding: 1.5rem;
            }
            
            .simulados-grid {
                grid-template-columns: 1fr;
            }
            
            .header {
                padding: 1.5rem;
            }
            
            .header h1 {
                font-size: 1.875rem;
            }
            
            .user-info {
                position: static;
                margin-top: 1rem;
                display: inline-block;
            }
            
            .resultado-detalhes {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    
    <div class="container">
        <div class="header">
                <h1>
                <i class="fas fa-clipboard-check"></i>
                Simulados
            </h1>
            <p>Teste seus conhecimentos com nossos simulados</p>
        </div>

        <div class="content">
            <?php if ($erro): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($erro); ?>
                </div>
            <?php endif; ?>

            <?php if ($resultado_final): ?>
                <!-- Resultado Final -->
                <div class="resultado">
                    <h2>Resultado do Simulado</h2>
                    
                    <?php
                    $classe_score = 'ruim';
                    $emoji = '😞';
                    $mensagem = 'Continue estudando!';
                    
                    if ($resultado_final['percentual'] >= 90) {
                        $classe_score = 'excelente';
                        $emoji = '🎉';
                        $mensagem = 'Excelente desempenho!';
                    } elseif ($resultado_final['percentual'] >= 75) {
                        $classe_score = 'bom';
                        $emoji = '👏';
                        $mensagem = 'Bom desempenho!';
                    } elseif ($resultado_final['percentual'] >= 60) {
                        $classe_score = 'regular';
                        $emoji = '👍';
                        $mensagem = 'Desempenho regular!';
                    }
                    ?>
                    
                    <div class="resultado-score <?php echo $classe_score; ?>">
                        <?php echo $emoji; ?> <?php echo number_format($resultado_final['percentual'], 1); ?>%
                    </div>
                    
                    <p style="font-size: 1.25rem; color: #64748b; margin-bottom: 2rem;">
                        <?php echo $mensagem; ?>
                    </p>
                    
                    <div class="resultado-detalhes">
                        <div class="resultado-item">
                            <div class="resultado-label">Acertos</div>
                            <div class="resultado-valor"><?php echo $resultado_final['acertos']; ?></div>
                        </div>
                        <div class="resultado-item">
                            <div class="resultado-label">Total de Questões</div>
                            <div class="resultado-valor"><?php echo $resultado_final['total_questoes']; ?></div>
                        </div>
                        <div class="resultado-item">
                            <div class="resultado-label">Tempo Gasto</div>
                            <div class="resultado-valor"><?php echo gmdate("H:i:s", $resultado_final['tempo_gasto']); ?></div>
                        </div>
                    </div>
                    
                    <a href="simulado.php" class="btn-novo-simulado">
                        <i class="fas fa-redo"></i>
                        Fazer Outro Simulado
                    </a>
                </div>

            <?php elseif ($simulado_iniciado): ?>
                <!-- Simulado em Andamento -->
                <div class="simulado-area">
                    <div class="simulado-header">
                        <h2><?php echo htmlspecialchars($simulado_dados['titulo']); ?></h2>
                        <p><strong>Curso:</strong> <?php echo htmlspecialchars($simulado_dados['curso_nome']); ?></p>
                        <p><strong>Total de Questões:</strong> <?php echo count($questoes); ?></p>
                    </div>

                    <div class="timer" id="timer">
                        <i class="fas fa-clock"></i>
                        <span id="tempo-restante">Carregando...</span>
                    </div>

                    <form id="formSimulado" method="POST">
                        <input type="hidden" name="finalizar_simulado" value="1">
                        
                        <?php foreach ($questoes as $index => $questao): ?>
                            <div class="questao">
                                <div class="questao-numero">
                                    Questão <?php echo $index + 1; ?>
                                </div>
                                
                                <div class="questao-pergunta">
                                    <?php echo htmlspecialchars($questao['pergunta']); ?>
                                </div>
                                
                                <div class="opcoes">
                                    <?php 
                                    $opcoes = ['A', 'B', 'C', 'D'];
                                    if (!empty($questao['resposta_E'])) {
                                        $opcoes[] = 'E';
                                    }
                                    
                                    foreach ($opcoes as $letra): 
                                        $resposta = $questao['resposta_' . $letra];
                                        if (!empty($resposta)):
                                    ?>
                                        <label class="opcao" onclick="selecionarOpcao(this)">
                                            <input type="radio" name="respostas[<?php echo $questao['id']; ?>]" value="<?php echo $letra; ?>" required>
                                            <div class="opcao-letra"><?php echo $letra; ?></div>
                                            <div class="opcao-texto"><?php echo htmlspecialchars($resposta); ?></div>
                                        </label>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <button type="button" class="btn-finalizar" onclick="confirmarFinalizacao()">
                            <i class="fas fa-flag-checkered"></i>
                            Finalizar Simulado
                        </button>
                    </form>
                </div>

            <?php else: ?>
                <!-- Lista de Simulados Disponíveis -->
                <?php if (empty($simulados_disponiveis)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        Não há simulados disponíveis para seu curso no momento.
                    </div>
                <?php else: ?>
                    <h2 style="margin-bottom: 1.5rem; color: #374151;">
                        <i class="fas fa-list"></i>
                        Simulados Disponíveis
                    </h2>
                    
                    <div class="simulados-grid">
                        <?php foreach ($simulados_disponiveis as $simulado): ?>
                            <div class="simulado-card">
                                <div class="simulado-title">
                                    <?php echo htmlspecialchars($simulado['titulo']); ?>
                                </div>
                                
                                <div class="simulado-info">
                                    <div>
                                        <i class="fas fa-book"></i>
                                        <?php echo htmlspecialchars($simulado['curso_nome']); ?>
                                    </div>
                                    <div>
                                        <i class="fas fa-clock"></i>
                                        <?php echo $simulado['tempo_min']; ?> minutos
                                    </div>
                                    <div>
                                        <i class="fas fa-question-circle"></i>
                                        <?php echo $simulado['total_questoes']; ?> questões
                                    </div>
                                </div>
                                
                                <form method="POST" style="margin: 0;">
                                    <input type="hidden" name="simulado_id" value="<?php echo $simulado['id']; ?>">
                                    <button type="submit" name="iniciar_simulado" class="btn-iniciar">
                                        <i class="fas fa-play"></i>
                                        Iniciar Simulado
                                    </button>
                                </form>
                                
                                <!-- Botão para download PDF -->
                                <!-- Botão para download PDF -->
                            <div class="botao-download-pdf">
                                <a href="download_pdf.php?simulado_id=<?php echo $simulado['id']; ?>" class="btn-download-pdf" target="_blank">
                                    <i class="fas fa-file-pdf"></i>
                                    Baixar em PDF
                                </a>
                            </div>

                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal de Confirmação -->
    <div id="modalConfirmacao" class="modal">
        <div class="modal-content">
            <h3>
                <i class="fas fa-exclamation-triangle" style="color: #f59e0b;"></i>
                Finalizar Simulado?
            </h3>
            <p>Tem certeza que deseja finalizar o simulado?</p>
            <p><strong>Esta ação não pode ser desfeita!</strong></p>
            
            <div class="modal-buttons">
                <button type="button" class="btn-novo-simulado" onclick="fecharModal()">
                    <i class="fas fa-times"></i>
                    Cancelar
                </button>
                <button type="button" class="btn-finalizar" onclick="finalizarSimulado()" style="position: static; margin: 0;">
                    <i class="fas fa-check"></i>
                    Confirmar
                </button>
            </div>
        </div>
    </div>

    <script>
        // Variáveis globais
        let tempoInicio = <?php echo isset($_SESSION['simulado_ativo']) ? $_SESSION['simulado_ativo']['inicio'] : 'null'; ?>;
        let tempoLimite = <?php echo isset($_SESSION['simulado_ativo']) ? $_SESSION['simulado_ativo']['tempo_limite'] : 'null'; ?>;
        let timerInterval = null;

        // Inicializar timer se simulado estiver ativo
        if (tempoInicio && tempoLimite) {
            iniciarTimer();
        }

        function iniciarTimer() {
            timerInterval = setInterval(atualizarTimer, 1000);
            atualizarTimer();
        }

        function atualizarTimer() {
            const agora = Math.floor(Date.now() / 1000);
            const tempoDecorrido = agora - tempoInicio;
            const tempoRestante = tempoLimite - tempoDecorrido;

            if (tempoRestante <= 0) {
                // Tempo esgotado
                clearInterval(timerInterval);
                alert('Tempo esgotado! O simulado será finalizado automaticamente.');
                document.getElementById('formSimulado').submit();
                return;
            }

            // Atualizar display do timer
            const horas = Math.floor(tempoRestante / 3600);
            const minutos = Math.floor((tempoRestante % 3600) / 60);
            const segundos = tempoRestante % 60;

            const display = `${horas.toString().padStart(2, '0')}:${minutos.toString().padStart(2, '0')}:${segundos.toString().padStart(2, '0')}`;
            document.getElementById('tempo-restante').textContent = display;

            // Mudar cor do timer baseado no tempo restante
            const timer = document.getElementById('timer');
            const percentualRestante = (tempoRestante / tempoLimite) * 100;

            timer.classList.remove('warning', 'danger');
            
            if (percentualRestante <= 10) {
                timer.classList.add('danger');
            } else if (percentualRestante <= 25) {
                timer.classList.add('warning');
            }
        }

        function selecionarOpcao(elemento) {
            // Remover seleção anterior da questão
            const questao = elemento.closest('.questao');
            const opcoes = questao.querySelectorAll('.opcao');
            opcoes.forEach(opcao => opcao.classList.remove('selected'));
            
            // Adicionar seleção à opção clicada
            elemento.classList.add('selected');
            
            // Marcar o radio button
            const radio = elemento.querySelector('input[type="radio"]');
            radio.checked = true;
        }

        function confirmarFinalizacao() {
            document.getElementById('modalConfirmacao').style.display = 'block';
        }

        function fecharModal() {
            document.getElementById('modalConfirmacao').style.display = 'none';
        }

        function finalizarSimulado() {
            clearInterval(timerInterval);
            document.getElementById('formSimulado').submit();
        }

        // Fechar modal clicando fora
        window.onclick = function(event) {
            const modal = document.getElementById('modalConfirmacao');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }

        // Prevenir saída acidental da página durante o simulado
        <?php if ($simulado_iniciado): ?>
        window.addEventListener('beforeunload', function(e) {
            e.preventDefault();
            e.returnValue = 'Você tem um simulado em andamento. Tem certeza que deseja sair?';
        });
        <?php endif; ?>

        // Salvar progresso automaticamente (opcional)
        function salvarProgresso() {
            const form = document.getElementById('formSimulado');
            if (form) {
                const formData = new FormData(form);
                // Implementar salvamento via AJAX se necessário
            }
        }

        // Salvar a cada 30 segundos
        <?php if ($simulado_iniciado): ?>
        setInterval(salvarProgresso, 30000);
        <?php endif; ?>
    </script>
</body>
</html>
