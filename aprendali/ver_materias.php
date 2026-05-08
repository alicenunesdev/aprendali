<?php
session_start();

// Inclui os arquivos necessários
include 'db.php';
include 'menu.php';

// Obtém a conexão PDO
$pdo = getPDOConnection();

// Obtém o ID do usuário da sessão
$user_id = $_SESSION['usuario_id'] ?? 1;

// Obtém o ID do curso da URL
$cursoSelecionado = isset($_GET['curso']) ? intval($_GET['curso']) : null;

$materiasPorNome = [];
$cursoNome = '';
$totalTopicosCurso = 0;
$topicosConcluidosCurso = 0;
$progressoCurso = 0;

// Busca o nome do curso e as matérias apenas se um curso for selecionado
if ($cursoSelecionado) {
    // Busca o nome do curso
    $stmtCurso = $pdo->prepare("SELECT nome FROM cursos WHERE id = ?");
    $stmtCurso->execute([$cursoSelecionado]);
    $curso = $stmtCurso->fetch(PDO::FETCH_ASSOC);

    if ($curso) {
        $cursoNome = preg_replace('/[^a-zA-Z0-9_-]/', '_', iconv('UTF-8', 'ASCII//TRANSLIT', $curso['nome']));
    }

    // Busca as matérias agrupadas por nome
    $stmtMaterias = $pdo->prepare("SELECT id, nome, topico, conteudo, tipo FROM materias WHERE curso_id = ? ORDER BY nome, id");
    $stmtMaterias->execute([$cursoSelecionado]);
    $materiasBrutas = $stmtMaterias->fetchAll(PDO::FETCH_ASSOC);

    // Organiza as matérias por nome para exibição agrupada
    foreach ($materiasBrutas as $m) {
        $materiasPorNome[$m['nome']][] = $m;
        $totalTopicosCurso++;
    }

    // Busca as matérias concluídas pelo usuário para o curso selecionado
    $concluidas = [];
    if ($user_id) {
        $stmtConcluidas = $pdo->prepare("
            SELECT mc.materia_id 
            FROM materias_concluidas mc 
            JOIN materias m ON mc.materia_id = m.id 
            WHERE mc.user_id = ? AND m.curso_id = ?
        ");
        $stmtConcluidas->execute([$user_id, $cursoSelecionado]);
        $concluidas = $stmtConcluidas->fetchAll(PDO::FETCH_COLUMN);
    }
    
    // Calcula tópicos concluídos para o curso
    foreach ($materiasBrutas as $m) {
        if (in_array($m['id'], $concluidas)) {
            $topicosConcluidosCurso++;
        }
    }

    // Calcula o progresso geral do curso
    $progressoCurso = $totalTopicosCurso > 0 ? round(($topicosConcluidosCurso / $totalTopicosCurso) * 100) : 0;
}

// Função para extrair ID do YouTube
function extrairIDYoutube($url) {
    preg_match('/(?:v=|\/embed\/|\.be\/)([a-zA-Z0-9_-]+)/', $url, $matches);
    return $matches[1] ?? '';
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Matérias - AprendaAli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0d47a1;
            --secondary-color: #ffffff;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --text-primary: #2c3e50;
            --text-secondary: #6c757d;
            --border-color: #e9ecef;
        }

        body {
            background: linear-gradient(135deg, #0d47a1 0%, #ffffff 100%);
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--text-primary);
        }

        .main-container {
            background: #ffffff;
            min-height: 100vh;
            box-shadow: 0 0 50px rgba(0,0,0,0.1);
            color: var(--text-primary);
        }

        .course-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
        }

        .course-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: white;
        }

        .course-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 2rem;
            color: white;
        }

        .progress-section {
            background: rgba(255,255,255,0.15);
            border-radius: 15px;
            padding: 1.5rem;
            backdrop-filter: blur(10px);
        }

        .progress-bar-custom {
            height: 12px;
            border-radius: 6px;
            background: rgba(255,255,255,0.2);
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #1976d2, #42a5f5);
            border-radius: 6px;
            transition: width 0.6s ease;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .stat-card {
            background: #ffffff;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.07);
            border: 1px solid var(--border-color);
            transition: transform 0.3s ease;
            color: var(--text-primary);
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(13,71,161,0.15);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
            background: rgba(25, 118, 210, 0.1);
            color: #0d47a1;
        }

        .materia-card {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.07);
            border: 1px solid var(--border-color);
            margin-bottom: 1.5rem;
            overflow: hidden;
            transition: transform 0.3s ease;
            color: var(--text-primary);
        }

        .materia-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(13,71,161,0.15);
        }

        .materia-header {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        .materia-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1rem;
        }

        .topico-item {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .topico-item:hover {
            background: #f8fafc;
        }

        .topico-numero {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            color: #0d47a1;
            font-weight: 600;
            border-radius: 8px;
            margin-right: 1rem;
            border: 1px solid var(--border-color);
        }

        .topico-content {
            flex: 1;
        }

        .topico-nome {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .topico-tipo {
            font-size: 0.875rem;
            color: var(--text-secondary);
            text-transform: uppercase;
        }

        .topico-acoes {
            display: flex;
            gap: 0.5rem;
        }

        .btn-acao {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: #f8fafc;
            color: #0d47a1;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-acao:hover {
            background: rgba(13, 71, 161, 0.1);
            border-color: #0d47a1;
        }

        .btn-concluido {
            background: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }

        .btn-marcar {
            background: #fff3cd;
            border-color: #ffeaa7;
            color: #856404;
        }

        /* Modal de Vídeo YouTube */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 2000;
            background: rgba(0, 0, 0, 0.85);
            align-items: center;
            justify-content: center;
        }

        .video-container {
            position: relative;
            width: 90%;
            max-width: 900px;
            background: #000;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.6);
        }

        .modal-close-btn {
            position: absolute;
            top: 10px;
            right: 14px;
            border: none;
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            font-size: 1.6rem;
            line-height: 1;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            cursor: pointer;
            transition: background 0.2s;
            z-index: 2001;
        }

        .modal-close-btn:hover {
            background: rgba(255, 255, 255, 0.35);
        }

        .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #ffffff;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 95%;
            max-height: 95%;
            border: 1px solid var(--border-color);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-primary);
        }

        .progress-bar {
            background: linear-gradient(90deg, #1976d2, #42a5f5) !important;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-secondary);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #0d47a1;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, var(--primary-color), #1976d2);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            transform: translateX(400px);
            transition: transform 0.3s ease;
            z-index: 3000;
        }

        .notification.show {
            transform: translateX(0);
        }

        .text-muted {
            color: var(--text-secondary) !important;
        }

        .badge.bg-primary {
            background: linear-gradient(135deg, #1976d2, #42a5f5) !important;
        }

        @media (max-width: 768px) {
            .course-title { font-size: 2rem; }
            .stats-grid { grid-template-columns: 1fr; }
            .topico-item { flex-direction: column; align-items: flex-start; gap: 1rem; }
            .topico-acoes { width: 100%; justify-content: flex-end; }
            .video-container { width: 95%; }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <?php if ($cursoSelecionado && $curso): ?>
            <!-- Cabeçalho do Curso -->
            <div class="course-header">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <h1 class="course-title"><?= htmlspecialchars($curso['nome']) ?></h1>
                            <p class="course-subtitle">Aprenda no seu ritmo. Explore os tópicos e avance em seus estudos.</p>
                        </div>
                        <div class="col-lg-4">
                            <div class="progress-section">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-semibold">Progresso do Curso</span>
                                    <span class="fw-bold"><?= $progressoCurso ?>%</span>
                                </div>
                                <div class="progress-bar-custom">
                                    <div class="progress-fill" style="width: <?= $progressoCurso ?>%"></div>
                                </div>
                                <div class="mt-2 small opacity-75">
                                    <?= $topicosConcluidosCurso ?> de <?= $totalTopicosCurso ?> tópicos concluídos
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estatísticas -->
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-book"></i></div>
                        <h3 class="h4 mb-1"><?= count($materiasPorNome) ?></h3>
                        <p class="text-muted mb-0">Matérias</p>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-list"></i></div>
                        <h3 class="h4 mb-1"><?= $totalTopicosCurso ?></h3>
                        <p class="text-muted mb-0">Tópicos Totais</p>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                        <h3 class="h4 mb-1"><?= $topicosConcluidosCurso ?></h3>
                        <p class="text-muted mb-0">Concluídos</p>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-clock"></i></div>
                        <h3 class="h4 mb-1"><?= $totalTopicosCurso - $topicosConcluidosCurso ?></h3>
                        <p class="text-muted mb-0">Pendentes</p>
                    </div>
                </div>

                <!-- Matérias -->
                <div class="mt-4">
                    <h2 class="h3 mb-4"><i class="fas fa-graduation-cap me-2"></i>Conteúdo do Curso</h2>

                    <?php if (!empty($materiasPorNome)): ?>
                        <?php foreach ($materiasPorNome as $nomeMateria => $topicos): ?>
                            <?php
                            $topicosConcluidosMateria = count(array_filter($topicos, function($t) use ($concluidas) { 
                                return in_array($t['id'], $concluidas); 
                            }));
                            $totalTopicosMateria = count($topicos);
                            $progressoMateria = $totalTopicosMateria > 0 ? round(($topicosConcluidosMateria / $totalTopicosMateria) * 100) : 0;
                            ?>
                            
                            <div class="materia-card">
                                <div class="materia-header">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h3 class="materia-title mb-0"><?= htmlspecialchars($nomeMateria) ?></h3>
                                        <span class="badge bg-primary"><?= $progressoMateria ?>%</span>
                                    </div>
                                    <div class="progress mt-2" style="height: 6px;">
                                        <div class="progress-bar" style="width: <?= $progressoMateria ?>%"></div>
                                    </div>
                                </div>

                                <div class="topicos-lista">
                                    <?php foreach ($topicos as $index => $topico): ?>
                                        <div class="topico-item">
                                            <div class="topico-numero"><?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?></div>
                                            <div class="topico-content">
                                                <div class="topico-nome"><?= htmlspecialchars($topico['topico']) ?></div>
                                                <div class="topico-tipo"><?= $topico['tipo'] === 'pdf' ? 'PDF' : 'Vídeo' ?></div>
                                            </div>
                                            <div class="topico-acoes">
                                                <?php if ($topico['tipo'] === 'pdf'): ?>
                                                    <button class="btn-acao" onclick="abrirPDF('<?= htmlspecialchars($topico['conteudo']) ?>')" title="Visualizar PDF">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </button>
                                                <?php elseif ($topico['tipo'] === 'video'): ?>
                                                    <button class="btn-acao" onclick="abrirVideo('<?= extrairIDYoutube($topico['conteudo']) ?>')" title="Assistir Vídeo">
                                                        <i class="fas fa-play"></i>
                                                    </button>
                                                <?php endif; ?>

                                                <button class="btn-acao" onclick="abrirAnotacoes(<?= $topico['id'] ?>)" title="Anotações">
                                                    <i class="fas fa-sticky-note"></i>
                                                </button>

                                                <?php if (in_array($topico['id'], $concluidas)): ?>
                                                    <div class="btn-acao btn-concluido" title="Concluído">
                                                        <i class="fas fa-check"></i>
                                                    </div>
                                                <?php else: ?>
                                                    <button class="btn-acao btn-marcar" onclick="marcarVisto(<?= $topico['id'] ?>, <?= $cursoSelecionado ?>, this)" title="Marcar como Concluído">
                                                        <i class="far fa-square"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-book-open"></i>
                            <h3>Nenhum Tópico Encontrado</h3>
                            <p>Este curso ainda não possui matérias ou tópicos cadastrados.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        <?php else: ?>
            <div class="container py-5">
                <div class="empty-state">
                    <i class="fas fa-graduation-cap"></i>
                    <h2>Selecione um Curso</h2>
                    <p>Escolha um curso no menu para visualizar as matérias e tópicos disponíveis.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal de Vídeo -->
    <div id="videoModal" class="modal">
        <div class="video-container">
            <button class="modal-close-btn" onclick="fecharModal()">&times;</button>
            <div class="ratio ratio-16x9">
                <iframe id="videoFrame" src=""
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
            </div>
        </div>
    </div>

    <!-- Modal de PDF -->
    <div id="pdfModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-file-pdf"></i> Visualizar PDF</h3>
                <button class="btn btn-secondary" onclick="fecharModalPDF()">Fechar</button>
            </div>
            <div style="width: 90vw; height: 80vh;">
                <embed id="pdfFrame" src="" type="application/pdf" style="width: 100%; height: 100%; border-radius: 8px;">
            </div>
        </div>
    </div>

    <!-- Modal de Anotações -->
    <div id="anotacoesModal" class="modal">
        <div class="modal-content" style="width: 600px;">
            <div class="modal-header">
                <h3><i class="fas fa-sticky-note"></i> Minhas Anotações</h3>
                <button class="btn btn-secondary" onclick="fecharAnotacoes()">Fechar</button>
            </div>
            <textarea id="anotacoesTexto" class="form-control" rows="10" placeholder="Digite suas anotações aqui..." style="background: #ffffff; color: #2c3e50; border-color: #e9ecef;"></textarea>
            <div class="mt-3 text-end">
                <button class="btn btn-primary" onclick="salvarAnotacoes()" style="background: linear-gradient(135deg, #1976d2, #42a5f5); border: none;">
                    <i class="fas fa-save"></i> Salvar Anotações
                </button>
            </div>
        </div>
    </div>

    <!-- Notificação -->
    <div id="notification" class="notification">
        <i class="fas fa-check-circle"></i>
        <span id="notificationText">Tópico marcado como concluído!</span>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let materiaAtualAnotacoes = null;
        let inicioEstudo = null;

        function abrirVideo(videoId) {
            document.getElementById('videoFrame').src = 'https://www.youtube.com/embed/' + videoId;
            document.getElementById('videoModal').style.display = 'flex';
            registrarInicioEstudo();
        }

        function fecharModal() {
            document.getElementById('videoModal').style.display = 'none';
            document.getElementById('videoFrame').src = '';
            registrarFimEstudo();
        }

        function abrirPDF(nomeArquivo) {
            const cursoNome = '<?= rawurlencode($cursoNome) ?>';
            let arquivoLimpo = nomeArquivo.replace(/^uploads\/[^\/]+\/?/, '');
            const pdfPath = `uploads/${cursoNome}/${arquivoLimpo}`;
            
            document.getElementById('pdfFrame').src = pdfPath;
            document.getElementById('pdfModal').style.display = 'block';
            registrarInicioEstudo();
        }

        function fecharModalPDF() {
            document.getElementById('pdfModal').style.display = 'none';
            document.getElementById('pdfFrame').src = '';
            registrarFimEstudo();
        }

        function abrirAnotacoes(materiaId) {
            materiaAtualAnotacoes = materiaId;
            
            fetch('carregar_anotacoes.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'materia_id=' + materiaId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('anotacoesTexto').value = data.anotacoes || '';
                }
                document.getElementById('anotacoesModal').style.display = 'block';
            })
            .catch(error => {
                console.error('Erro ao carregar anotações:', error);
                document.getElementById('anotacoesModal').style.display = 'block';
            });
        }

        function salvarAnotacoes() {
            if (!materiaAtualAnotacoes) return;
            
            const anotacoes = document.getElementById('anotacoesTexto').value;
            
            fetch('salvar_anotacoes.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'materia_id=' + materiaAtualAnotacoes + '&anotacoes=' + encodeURIComponent(anotacoes)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    mostrarNotificacao('Anotações salvas com sucesso!');
                    fecharAnotacoes();
                } else {
                    alert('Erro ao salvar anotações: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Erro ao salvar anotações:', error);
                alert('Erro de comunicação com o servidor.');
            });
        }

        function fecharAnotacoes() {
            document.getElementById('anotacoesModal').style.display = 'none';
            materiaAtualAnotacoes = null;
        }

        function marcarVisto(materiaId, cursoId, botao) {
            fetch('marcar_visto.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'materia_id=' + materiaId + '&curso_id=' + cursoId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    botao.innerHTML = '<i class="fas fa-check"></i>';
                    botao.className = 'btn-acao btn-concluido';
                    botao.onclick = null;
                    botao.title = 'Concluído';
                    
                    mostrarNotificacao('Tópico marcado como concluído! 🎉');
                    registrarConclusao(materiaId, cursoId);
                    
                    setTimeout(() => location.reload(), 1500);
                } else {
                    console.error('Erro ao marcar como visto:', data.message);
                    alert('Erro ao marcar como visto: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Erro na requisição:', error);
                alert('Erro de comunicação com o servidor.');
            });
        }

        function mostrarNotificacao(texto) {
            const notification = document.getElementById('notification');
            const notificationText = document.getElementById('notificationText');
            
            notificationText.textContent = texto;
            notification.classList.add('show');
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }

        function registrarInicioEstudo() {
            inicioEstudo = new Date();
        }

        function registrarFimEstudo() {
            if (inicioEstudo) {
                const fimEstudo = new Date();
                const tempoEstudo = Math.round((fimEstudo - inicioEstudo) / 1000 / 60);
                
                if (tempoEstudo > 0) {
                    fetch('registrar_sessao.php', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                        body: 'tempo_sessao=' + tempoEstudo + '&curso_id=<?= $cursoSelecionado ?>'
                    });
                }
                
                inicioEstudo = null;
            }
        }

        function registrarConclusao(materiaId, cursoId) {
            fetch('registrar_historico.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'materia_id=' + materiaId + '&curso_id=' + cursoId + '&status=concluido'
            });
        }

        // Event Listeners
        document.addEventListener("DOMContentLoaded", function() {
            document.addEventListener("keydown", function(e) {
                if (e.key === "Escape") {
                    fecharModal();
                    fecharModalPDF();
                    fecharAnotacoes();
                }
            });

            document.getElementById('videoModal')?.addEventListener('click', function(e) {
                if (e.target === this) fecharModal();
            });

            document.getElementById('pdfModal')?.addEventListener('click', function(e) {
                if (e.target === this) fecharModalPDF();
            });

            document.getElementById('anotacoesModal')?.addEventListener('click', function(e) {
                if (e.target === this) fecharAnotacoes();
            });
        });
    </script>
</body>
</html>
