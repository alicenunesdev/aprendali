<?php
/**
 * ===============================================
 * VERIFICAR_SESSAO.PHP - SISTEMA APRENDALI
 * ===============================================
 * Sistema de autenticação e controle de acesso por perfis
 * Timeout de sessão: 15 minutos
 */

require_once 'db.php';

// Configurações
define('TIMEOUT_SESSAO', 900); // 15 minutos em segundos

/**
 * Verifica se o usuário está logado
 */
function verificarLogin() {
    if (!isset($_SESSION['logado']) || !$_SESSION['logado']) {
        redirecionarParaLogin('Você precisa estar logado para acessar esta página.');
    }
    
    if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['usuario_perfil'])) {
        redirecionarParaLogin('Sessão inválida. Faça login novamente.');
    }
}

/**
 * Verifica timeout de inatividade
 */
function verificarTimeout() {
    if (!isset($_SESSION['last_activity'])) {
        $_SESSION['last_activity'] = time();
        return;
    }
    
    $tempo_inativo = time() - $_SESSION['last_activity'];
    
    if ($tempo_inativo > TIMEOUT_SESSAO) {
        // Atualizar banco de dados para marcar sessão como inativa
        try {
            $pdo = getPDOConnection();
            $stmt = $pdo->prepare("UPDATE sessoes_ativas SET ativo = 0 WHERE usuario_id = ?");
            $stmt->execute([$_SESSION['usuario_id']]);
        } catch (Exception $e) {
            error_log('Erro ao desativar sessão: ' . $e->getMessage());
        }
        
        // Limpar sessão
        session_unset();
        session_destroy();
        
        redirecionarParaLogin('Sua sessão expirou por inatividade. Faça login novamente.');
    }
    
    // Atualizar última atividade
    $_SESSION['last_activity'] = time();
    
    // Atualizar no banco de dados
    try {
        $pdo = getPDOConnection();
        $stmt = $pdo->prepare("UPDATE sessoes_ativas SET data_ultima_atividade = NOW() WHERE usuario_id = ? AND ativo = 1");
        $stmt->execute([$_SESSION['usuario_id']]);
    } catch (Exception $e) {
        error_log('Erro ao atualizar última atividade: ' . $e->getMessage());
    }
}

/**
 * Redireciona para o login com mensagem
 */
function redirecionarParaLogin($mensagem = '') {
    if (!empty($mensagem)) {
        $_SESSION['mensagem_erro'] = $mensagem;
    }
    
    header("Location: inicio.html");
    exit();
}

/**
 * Verifica se o usuário tem permissão para acessar a página
 */
function verificarPermissao($pagina_atual) {
    $perfil_usuario = $_SESSION['usuario_perfil'];
    
    // Definir páginas permitidas para cada perfil
    $permissoes = [
        'admin' => [
            // Área Principal
            'inicial.php',
            'cursos.php',
            'ver_questoes.php',
            'simulado.php',
            // Área de Gerenciamento
            'adicionar_materia.php',
            'gerenciar_questoes.php',
            'ver_materias.php',
            'dashboard_aluno.php',
            'backup.php',
            'meu_progresso.php',
            'forum.php',
            'gerenciar_cursos.php',
            'criar_simulado.php',
            // Área de Configuração
            'perfil.php'
        ],
        'professor' => [
            // Área Principal
            'inicial.php',
            'cursos.php',
            'ver_questoes.php',
            'simulado.php',
            // Área do Professor
            'adicionar_materia.php',
            'gerenciar_questoes.php',
            'ver_materias.php',
            'dashboard_aluno.php',
            'meu_progresso.php',
            'forum.php',
           'criar_simulado.php',
            // Área de Configuração
            'perfil.php'
        ],
        'aluno' => [
            // Área Principal
            'inicial.php',
            'cursos.php',
            'ver_questoes.php',
            'ver_materias.php',
            'meu_progresso.php',
            'forum.php',
            'simulado.php',
            // Área de Configuração
            'perfil.php'
        ]
    ];
    
    // Verificar se o perfil existe
    if (!isset($permissoes[$perfil_usuario])) {
        mostrarAcessoNegado('Perfil de usuário inválido.');
        return false;
    }
    
    // Verificar se a página está permitida para o perfil
    if (!in_array($pagina_atual, $permissoes[$perfil_usuario])) {
        mostrarAcessoNegado('Você não tem permissão para acessar esta página.');
        return false;
    }
    
    return true;
}

/**
 * Mostra mensagem de acesso negado e redireciona
 */
function mostrarAcessoNegado($mensagem = 'Acesso não permitido.') {
    echo "
    <!DOCTYPE html>
    <html lang='pt-BR'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Acesso Negado - AprendaAli</title>
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
            
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            body {
                font-family: 'Inter', sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #333;
            }
            
            .container {
                background: white;
                padding: 40px;
                border-radius: 16px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
                text-align: center;
                max-width: 500px;
                width: 90%;
            }
            
            .icon {
                font-size: 64px;
                color: #dc2626;
                margin-bottom: 20px;
            }
            
            h1 {
                color: #dc2626;
                font-size: 28px;
                font-weight: 700;
                margin-bottom: 16px;
            }
            
            p {
                color: #6b7280;
                font-size: 16px;
                line-height: 1.6;
                margin-bottom: 30px;
            }
            
            .btn {
                background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
                color: white;
                padding: 12px 24px;
                border: none;
                border-radius: 8px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                text-decoration: none;
                display: inline-block;
                margin: 0 8px;
            }
            
            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
            }
            
            .btn-secondary {
                background: #6b7280;
            }
            
            .btn-secondary:hover {
                background: #4b5563;
                box-shadow: 0 8px 20px rgba(107, 114, 128, 0.3);
            }
            
            .info {
                background: #fef3c7;
                border: 1px solid #f59e0b;
                border-radius: 8px;
                padding: 16px;
                margin-top: 20px;
            }
            
            .info p {
                color: #92400e;
                margin: 0;
                font-size: 14px;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='icon'>🚫</div>
            <h1>Acesso Negado</h1>
            <p>{$mensagem}</p>
            <p>Seu perfil atual: <strong>" . ucfirst($_SESSION['usuario_perfil']) . "</strong></p>
            
            <div>
                <a href='inicial.php' class='btn'>Voltar ao Início</a>
                <a href='auth/logout.php' class='btn btn-secondary'>Sair</a>
            </div>
            
            <div class='info'>
                <p><strong>Dica:</strong> Entre em contato com o administrador se você acredita que deveria ter acesso a esta página.</p>
            </div>
        </div>
        
        <script>
            // Redirecionar automaticamente após 10 segundos
            setTimeout(function() {
                window.location.href = 'inicial.php';
            }, 10000);
        </script>
    </body>
    </html>
    ";
    exit();
}

/**
 * Função principal para verificar tudo
 */
function verificarSessao() {
    verificarLogin();
    verificarTimeout();
    
    $pagina_atual = basename($_SERVER['PHP_SELF']);
    
    // Páginas que não precisam de verificação de permissão
    $paginas_livres = ['inicio.html', 'auth/logout.php', 'auth/login.php'];
    
    if (!in_array($pagina_atual, $paginas_livres)) {
        verificarPermissao($pagina_atual);
    }
}

/**
 * Obter informações da sessão atual
 */
function obterInfoSessao() {
    if (!isset($_SESSION['usuario_id'])) {
        return null;
    }
    
    $tempo_restante = TIMEOUT_SESSAO - (time() - $_SESSION['last_activity']);
    
    return [
        'usuario_id' => $_SESSION['usuario_id'],
        'usuario_nome' => $_SESSION['usuario_nome'],
        'usuario_email' => $_SESSION['usuario_email'],
        'usuario_perfil' => $_SESSION['usuario_perfil'],
        'tempo_sessao_restante' => max(0, $tempo_restante),
        'tempo_logado' => time() - $_SESSION['login_time'],
        'expira_em' => date('H:i:s', time() + $tempo_restante)
    ];
}

/**
 * ===============================================
 * NOVAS FUNÇÕES PARA FILTRAGEM DE SIMULADOS
 * ===============================================
 */

/**
 * Obtém o curso_id do professor logado
 */
function obterCursoProfessor() {
    try {
        $pdo = getPDOConnection();
        $stmt = $pdo->prepare("SELECT curso_id FROM usuarios WHERE id = ? AND perfil = 'professor'");
        $stmt->execute([$_SESSION['usuario_id']]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $resultado ? $resultado['curso_id'] : null;
    } catch (Exception $e) {
        error_log('Erro ao obter curso do professor: ' . $e->getMessage());
        return null;
    }
}

/**
 * Obtém todos os cursos disponíveis (para administradores)
 */
function obterTodosCursos() {
    try {
        $pdo = getPDOConnection();
        $stmt = $pdo->prepare("SELECT id, nome FROM cursos ORDER BY nome");
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log('Erro ao obter cursos: ' . $e->getMessage());
        return [];
    }
}

/**
 * Obtém cursos baseado no perfil do usuário
 */
function obterCursosPorPerfil() {
    $perfil_usuario = $_SESSION['usuario_perfil'];
    
    if ($perfil_usuario === 'admin') {
        // Administrador vê todos os cursos
        return obterTodosCursos();
    } elseif ($perfil_usuario === 'professor') {
        // Professor vê apenas seu curso
        $curso_id = obterCursoProfessor();
        if ($curso_id) {
            try {
                $pdo = getPDOConnection();
                $stmt = $pdo->prepare("SELECT id, nome FROM cursos WHERE id = ?");
                $stmt->execute([$curso_id]);
                
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (Exception $e) {
                error_log('Erro ao obter curso do professor: ' . $e->getMessage());
                return [];
            }
        }
        return [];
    } else {
        // Alunos não criam simulados, mas podem ver cursos se necessário
        return [];
    }
}

/**
 * Filtra simulados baseado no perfil do usuário
 */
function filtrarSimuladosPorPerfil() {
    $perfil_usuario = $_SESSION['usuario_perfil'];
    
    try {
        $pdo = getPDOConnection();
        
        if ($perfil_usuario === 'admin') {
            // Administrador vê todos os simulados
            $stmt = $pdo->prepare("
                SELECT s.id, s.titulo, s.tempo_min, s.criado_em, c.nome as curso_nome 
                FROM simulados s 
                LEFT JOIN cursos c ON s.curso_id = c.id 
                ORDER BY s.criado_em DESC
            ");
            $stmt->execute();
            
        } elseif ($perfil_usuario === 'professor') {
            // Professor vê apenas simulados do seu curso
            $curso_id = obterCursoProfessor();
            if (!$curso_id) {
                return [];
            }
            
            $stmt = $pdo->prepare("
                SELECT s.id, s.titulo, s.tempo_min, s.criado_em, c.nome as curso_nome 
                FROM simulados s 
                LEFT JOIN cursos c ON s.curso_id = c.id 
                WHERE s.curso_id = ? 
                ORDER BY s.criado_em DESC
            ");
            $stmt->execute([$curso_id]);
            
        } else {
            // Alunos podem ver simulados do seu curso
            $curso_id = obterCursoProfessor(); // Reutilizar função (adaptar se necessário)
            if (!$curso_id) {
                return [];
            }
            
            $stmt = $pdo->prepare("
                SELECT s.id, s.titulo, s.tempo_min, s.criado_em, c.nome as curso_nome 
                FROM simulados s 
                LEFT JOIN cursos c ON s.curso_id = c.id 
                WHERE s.curso_id = ? 
                ORDER BY s.criado_em DESC
            ");
            $stmt->execute([$curso_id]);
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (Exception $e) {
        error_log('Erro ao filtrar simulados: ' . $e->getMessage());
        return [];
    }
}

/**
 * Verifica se o usuário tem permissão para acessar um simulado específico
 */
function verificarPermissaoSimulado($simulado_id) {
    $perfil_usuario = $_SESSION['usuario_perfil'];
    
    if ($perfil_usuario === 'admin') {
        // Administrador tem acesso a todos os simulados
        return true;
    }
    
    try {
        $pdo = getPDOConnection();
        
        if ($perfil_usuario === 'professor') {
            // Professor só pode acessar simulados do seu curso
            $curso_id = obterCursoProfessor();
            if (!$curso_id) {
                return false;
            }
            
            $stmt = $pdo->prepare("SELECT id FROM simulados WHERE id = ? AND curso_id = ?");
            $stmt->execute([$simulado_id, $curso_id]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
            
        } else {
            // Alunos podem acessar simulados do seu curso
            $curso_id = obterCursoProfessor(); // Adaptar se necessário
            if (!$curso_id) {
                return false;
            }
            
            $stmt = $pdo->prepare("SELECT id FROM simulados WHERE id = ? AND curso_id = ?");
            $stmt->execute([$simulado_id, $curso_id]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
        }
        
    } catch (Exception $e) {
        error_log('Erro ao verificar permissão de simulado: ' . $e->getMessage());
        return false;
    }
}

/**
 * Obtém informações completas do usuário incluindo curso
 */
function obterDadosUsuarioCompleto() {
    if (!isset($_SESSION['usuario_id'])) {
        return null;
    }
    
    try {
        $pdo = getPDOConnection();
        $stmt = $pdo->prepare("
            SELECT u.*, c.nome as curso_nome 
            FROM usuarios u 
            LEFT JOIN cursos c ON u.curso_id = c.id 
            WHERE u.id = ?
        ");
        $stmt->execute([$_SESSION['usuario_id']]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
        
    } catch (Exception $e) {
        error_log('Erro ao obter dados do usuário: ' . $e->getMessage());
        return null;
    }
}

// Executar verificação automática
verificarSessao();
?>
