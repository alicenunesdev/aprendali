<?php
session_start();
include 'db.php';

// Incluir verificação de sessão se existir
if (file_exists('verificar_sessao.php')) {
    include 'verificar_sessao.php';
    verificarSessao();
    verificarPermissao('meu_progresso.php');
}

// Verificação básica de sessão
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

// Verificar se é aluno (compatível com ambos os sistemas)
$perfil = $_SESSION['perfil'] ?? $_SESSION['usuario_perfil'] ?? 'aluno';
if ($perfil != 'aluno') {
    header('Location: inicial.php');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Função para executar query com tratamento de erro
function executarQuery($conn, $sql, $default = 0) {
    try {
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return ['total' => $default];
    } catch (Exception $e) {
        error_log("Erro na query: " . $e->getMessage());
        return ['total' => $default];
    }
}

// Verificar se usuário existe
$usuario_query = "SELECT nome FROM usuario WHERE id = $usuario_id";
$usuario_result = $conn->query($usuario_query);
if (!$usuario_result || $usuario_result->num_rows == 0) {
    header('Location: login.php');
    exit;
}
$usuario = $usuario_result->fetch_assoc();

// Verificar se tabelas existem
$tabelas_necessarias = ['aluno_cursos', 'materias_concluidas', 'historico_estudos', 'sessoes_estudo'];
$tabelas_existem = [];

foreach ($tabelas_necessarias as $tabela) {
    $check = $conn->query("SHOW TABLES LIKE '$tabela'");
    $tabelas_existem[$tabela] = ($check && $check->num_rows > 0);
}

// Estatísticas gerais com verificação de tabelas
$stats = [
    'total_cursos' => 0,
    'materias_concluidas' => 0,
    'tempo_total' => 0,
    'sessoes_estudo' => 0
];

if ($tabelas_existem['aluno_cursos']) {
    $stats['total_cursos'] = executarQuery($conn, 
        "SELECT COUNT(*) as total FROM aluno_cursos WHERE aluno_id = $usuario_id AND ativo = 1"
    )['total'];
}

if ($tabelas_existem['materias_concluidas']) {
    $stats['materias_concluidas'] = executarQuery($conn, 
        "SELECT COUNT(*) as total FROM materias_concluidas WHERE user_id = $usuario_id"
    )['total'];
}

if ($tabelas_existem['historico_estudos']) {
    $tempo_result = executarQuery($conn, 
        "SELECT SUM(tempo_estudo) as total FROM historico_estudos WHERE user_id = $usuario_id"
    );
    $stats['tempo_total'] = $tempo_result['total'] ?? 0;
}

if ($tabelas_existem['sessoes_estudo']) {
    $stats['sessoes_estudo'] = executarQuery($conn, 
        "SELECT COUNT(*) as total FROM sessoes_estudo WHERE user_id = $usuario_id"
    )['total'];
}

// Histórico de estudos recentes
$historico = null;
if ($tabelas_existem['historico_estudos']) {
    try {
        $historico = $conn->query("SELECT he.*, c.nome as curso_nome, m.nome as materia_nome 
                                  FROM historico_estudos he 
                                  JOIN cursos c ON he.curso_id = c.id 
                                  JOIN materias m ON he.materia_id = m.id 
                                  WHERE he.user_id = $usuario_id 
                                  ORDER BY he.data_inicio DESC LIMIT 10");
    } catch (Exception $e) {
        error_log("Erro ao buscar histórico: " . $e->getMessage());
    }
}

// Progresso por curso
$progresso_cursos = null;
if ($tabelas_existem['aluno_cursos']) {
    try {
        $progresso_cursos = $conn->query("SELECT c.nome, c.id,
                                         (SELECT COUNT(*) FROM materias WHERE curso_id = c.id) as total_materias,
                                         (SELECT COUNT(*) FROM materias_concluidas mc 
                                          JOIN materias m ON mc.materia_id = m.id 
                                          WHERE m.curso_id = c.id AND mc.user_id = $usuario_id) as concluidas,
                                         (SELECT SUM(tempo_estudo) FROM historico_estudos WHERE curso_id = c.id AND user_id = $usuario_id) as tempo_curso
                                         FROM cursos c 
                                         JOIN aluno_cursos ac ON c.id = ac.curso_id 
                                         WHERE ac.aluno_id = $usuario_id AND ac.ativo = 1");
    } catch (Exception $e) {
        error_log("Erro ao buscar progresso: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Meu Progresso - AprendaAli</title>
    <link rel="stylesheet" href="assets/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: #2c3e50;
            line-height: 1.6;
            margin: 0;
            min-height: 100vh;
        }

        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 30px;
        }

        .page-header {
            text-align: center;
            background: #ffffff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            margin-bottom: 30px;
            border: 1px solid #e9ecef;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .page-header p {
            font-size: 1.1rem;
            color: #6c757d;
            margin: 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        .stats-card {
            background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
            color: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3);
            position: relative;
            overflow: hidden;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            transform: rotate(45deg);
        }

        .section {
            background: #ffffff;
            border-radius: 16px;
            padding: 30px;
            margin: 20px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid #e9ecef;
        }

        .section h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5rem;
        }

        .section h2::before {
            content: '';
            width: 4px;
            height: 20px;
            background: linear-gradient(135deg, #4A90E2, #357ABD);
            border-radius: 2px;
        }

        .section h2 i {
            color: #4A90E2;
            font-size: 1.3rem;
        }

        .progress-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .progress-item:last-child {
            border-bottom: none;
        }

        .progress-bar {
            width: 200px;
            height: 8px;
            background: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
            margin: 0 15px;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #4A90E2, #357ABD);
            border-radius: 4px;
            transition: width 0.3s ease;
        }

        .history-item {
            display: flex;
            align-items: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 10px;
            border-left: 4px solid #4A90E2;
        }

        .history-icon {
            font-size: 1.5rem;
            color: #4A90E2;
            margin-right: 15px;
        }

        .history-content {
            flex: 1;
        }

        .history-title {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .history-details {
            font-size: 0.9rem;
            color: #6c757d;
        }

        .stats-icon {
            font-size: 2rem;
            margin-bottom: 10px;
            opacity: 0.9;
            color: white;
        }

        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stats-label {
            font-size: 0.9rem;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
            font-style: italic;
            background: #f8f9fa;
            border-radius: 10px;
            border: 2px dashed #dee2e6;
        }

        .empty-state::before {
            content: '📊';
            font-size: 3rem;
            display: block;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            border-left: 4px solid #4A90E2;
            background: #ffffff;
            color: #2c3e50;
            box-shadow: 0 2px 10px rgba(74, 144, 226, 0.1);
        }

        .alert-icon {
            margin-right: 10px;
            color: #4A90E2;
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

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 20px;
            }

            .progress-bar {
                width: 120px;
            }

            .progress-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .progress-bar {
                width: 100%;
                margin: 10px 0;
            }
        }

        /* Animações */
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
        .main-content > *:nth-child(5) { animation-delay: 0.5s; }

        /* Hover effects */
        .stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(74, 144, 226, 0.4);
        }

        .history-item:hover {
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(74, 144, 226, 0.1);
        }

        .section:hover {
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>

    <main class="main-content">
        <div class="page-header">
            <h1>Meu Progresso de Estudos</h1>
            <p>Acompanhe sua evolução e histórico de aprendizado, <?= htmlspecialchars($usuario['nome']) ?>!</p>
        </div>

        <!-- Alerta se algumas tabelas não existirem -->
        <?php if (!$tabelas_existem['historico_estudos'] || !$tabelas_existem['sessoes_estudo']): ?>
        <div class="alert">
            <i class="fas fa-info-circle alert-icon"></i>
            <strong>Aviso:</strong> Algumas funcionalidades de histórico ainda não estão disponíveis. 
            Entre em contato com o administrador para configurar o sistema completo.
        </div>
        <?php endif; ?>

        <!-- Estatísticas Gerais -->
        <div class="stats-grid">
            <div class="stats-card">
                <div class="stats-icon"><i class="fas fa-graduation-cap"></i></div>
                <div class="stats-number"><?= $stats['total_cursos'] ?></div>
                <div class="stats-label">Cursos Ativos</div>
            </div>
            
            <div class="stats-card">
                <div class="stats-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stats-number"><?= $stats['materias_concluidas'] ?></div>
                <div class="stats-label">Matérias Concluídas</div>
            </div>
            
            <div class="stats-card">
                <div class="stats-icon"><i class="fas fa-clock"></i></div>
                <div class="stats-number"><?= round($stats['tempo_total'] / 60, 1) ?>h</div>
                <div class="stats-label">Tempo Total</div>
            </div>
            
            <div class="stats-card">
                <div class="stats-icon"><i class="fas fa-calendar-check"></i></div>
                <div class="stats-number"><?= $stats['sessoes_estudo'] ?></div>
                <div class="stats-label">Sessões de Estudo</div>
            </div>
        </div>

        <!-- Progresso por Curso -->
        <div class="section">
            <h2><i class="fas fa-chart-line"></i> Progresso por Curso</h2>
            
            <?php if ($progresso_cursos && $progresso_cursos->num_rows > 0): ?>
                <?php while($curso = $progresso_cursos->fetch_assoc()): ?>
                    <?php 
                    $progresso = $curso['total_materias'] > 0 ? ($curso['concluidas'] / $curso['total_materias']) * 100 : 0;
                    $tempo_curso = $curso['tempo_curso'] ?? 0;
                    ?>
                    <div class="progress-item">
                        <div>
                            <strong><?= htmlspecialchars($curso['nome']) ?></strong>
                            <div class="history-details">
                                <?= $curso['concluidas'] ?>/<?= $curso['total_materias'] ?> matérias • 
                                <?= round($tempo_curso / 60, 1) ?>h estudadas
                            </div>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?= $progresso ?>%"></div>
                        </div>
                        <span><?= round($progresso) ?>%</span>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>Você ainda não possui cursos matriculados ou não há dados de progresso disponíveis.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Histórico de Estudos -->
        <div class="section">
            <h2><i class="fas fa-history"></i> Histórico de Estudos Recentes</h2>
            
            <?php if ($historico && $historico->num_rows > 0): ?>
                <?php while($item = $historico->fetch_assoc()): ?>
                <div class="history-item">
                    <div class="history-icon">
                        <i class="fas fa-<?= $item['status'] == 'concluido' ? 'check-circle' : 'play-circle' ?>"></i>
                    </div>
                    <div class="history-content">
                        <div class="history-title"><?= htmlspecialchars($item['materia_nome']) ?></div>
                        <div class="history-details">
                            <?= htmlspecialchars($item['curso_nome']) ?> • 
                            <?= date('d/m/Y H:i', strtotime($item['data_inicio'])) ?> • 
                            <?= $item['tempo_estudo'] ?> min • 
                            Status: <?= ucfirst($item['status']) ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>Nenhum histórico de estudos encontrado.<br>
                    Comece a estudar para ver seu progresso aqui!</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Animação das barras de progresso
            const progressBars = document.querySelectorAll('.progress-fill');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = width;
                }, 500);
            });

            // Menu mobile
            const menuBtn = document.getElementById("menu-toggle");
            const navLinks = document.getElementById("navLinks");

            if (menuBtn && navLinks) {
                menuBtn.addEventListener("click", function() {
                    navLinks.classList.toggle("show");
                });
            }
        });
    </script>
</body>
</html>
