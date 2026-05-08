<?php
session_start();
include 'db.php';

// Verificar se usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$perfil = $_SESSION['perfil'] ?? 'aluno';

// Buscar dados específicos por perfil
switch($perfil) {
    case 'admin':
        $total_cursos = $conn->query("SELECT COUNT(*) as total FROM cursos")->fetch_assoc()['total'];
        $total_usuarios = $conn->query("SELECT COUNT(*) as total FROM usuario WHERE perfil != 'admin'")->fetch_assoc()['total'];
        $total_professores = $conn->query("SELECT COUNT(*) as total FROM usuario WHERE perfil = 'professor'")->fetch_assoc()['total'];
        $total_alunos = $conn->query("SELECT COUNT(*) as total FROM usuario WHERE perfil = 'aluno'")->fetch_assoc()['total'];
        $sessoes_ativas = $conn->query("SELECT COUNT(*) as total FROM sessoes_ativas WHERE ativo = 1")->fetch_assoc()['total'] ?? 0;
        break;
        
    case 'professor':
        $meus_cursos = $conn->query("SELECT COUNT(*) as total FROM cursos WHERE professor_id = $usuario_id")->fetch_assoc()['total'];
        $total_alunos = $conn->query("SELECT COUNT(DISTINCT ac.aluno_id) as total FROM aluno_cursos ac 
                                    JOIN cursos c ON ac.curso_id = c.id 
                                    WHERE c.professor_id = $usuario_id")->fetch_assoc()['total'];
        $total_materias = $conn->query("SELECT COUNT(*) as total FROM materias WHERE professor_id = $usuario_id")->fetch_assoc()['total'];
        $total_questoes = $conn->query("SELECT COUNT(*) as total FROM questoes WHERE professor_id = $usuario_id")->fetch_assoc()['total'];
        break;
        
    case 'aluno':
        $meus_cursos = $conn->query("SELECT COUNT(*) as total FROM aluno_cursos WHERE aluno_id = $usuario_id AND ativo = 1")->fetch_assoc()['total'];
        $materias_concluidas = $conn->query("SELECT COUNT(*) as total FROM materias_concluidas WHERE user_id = $usuario_id")->fetch_assoc()['total'];
        $total_materias = $conn->query("SELECT COUNT(DISTINCT m.id) as total FROM materias m 
                                      JOIN aluno_cursos ac ON m.curso_id = ac.curso_id 
                                      WHERE ac.aluno_id = $usuario_id AND ac.ativo = 1")->fetch_assoc()['total'];
        $tempo_estudo = $conn->query("SELECT SUM(tempo_estudo) as total FROM historico_estudos WHERE user_id = $usuario_id")->fetch_assoc()['total'] ?? 0;
        break;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>AprendaAli - Plataforma Educacional</title>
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

    /* Header Section */
    .header-section {
      text-align: center;
      background: #ffffff;
      padding: 50px 40px;
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.06);
      border: 1px solid #e9ecef;
      margin-bottom: 20px;
    }

    .header-section h1 {
      font-size: 2.5rem;
      font-weight: 700;
      color: #2c3e50;
      margin-bottom: 15px;
      letter-spacing: -0.5px;
    }

    .header-section p {
      font-size: 1.1rem;
      color: #6c757d;
      max-width: 600px;
      margin: 0 auto;
      line-height: 1.7;
    }

    /* Stats Section */
    .stats-section {
      background: #ffffff;
      border-radius: 16px;
      padding: 35px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
      border: 1px solid #e9ecef;
      display: flex;
      flex-direction: column;
      gap: 25px;
    }

    .stats-section h2 {
      font-size: 1.8rem;
      font-weight: 600;
      color: #2c3e50;
      margin: 0;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .stats-section h2::before {
      content: '';
      width: 4px;
      height: 24px;
      background: linear-gradient(135deg, #4A90E2, #357ABD);
      border-radius: 2px;
    }

    /* Cards com cor azul da imagem */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .stats-card {
      background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
      color: white;
      padding: 25px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3);
      border: none;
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
      background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
      transform: rotate(45deg);
    }

    .stats-icon {
      font-size: 2rem;
      margin-bottom: 10px;
      opacity: 0.9;
      color: white;
    }

    .stats-number {
      font-size: 2.2rem;
      font-weight: 700;
      margin-bottom: 8px;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .stats-label {
      font-size: 0.95rem;
      opacity: 0.9;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* Ações Rápidas */
    .quick-actions {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      margin-top: 25px;
    }

    .quick-action-btn {
      background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
      color: white;
      border: none;
      padding: 15px 20px;
      border-radius: 10px;
      font-size: 0.95rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3);
    }

    .quick-action-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(74, 144, 226, 0.4);
      background: linear-gradient(135deg, #357ABD 0%, #2E6BA8 100%);
      color: white;
      text-decoration: none;
    }

    /* Seções gerais */
    .features-section, .progress-section, .courses-section {
      background: #ffffff;
      border-radius: 16px;
      padding: 35px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
      border: 1px solid #e9ecef;
      margin: 20px 0;
    }

    .features-section h2, .progress-section h2, .courses-section h2 {
      font-size: 1.8rem;
      font-weight: 600;
      color: #2c3e50;
      margin: 0 0 25px 0;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .features-section h2::before, .progress-section h2::before, .courses-section h2::before {
      content: '';
      width: 4px;
      height: 24px;
      background: linear-gradient(135deg, #4A90E2, #357ABD);
      border-radius: 2px;
    }

    .features-section h2 i, .progress-section h2 i, .courses-section h2 i {
      color: #4A90E2;
      font-size: 1.3rem;
    }

    .progress-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 15px 0;
      border-bottom: 1px solid #dee2e6;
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
    }

    .progress-fill {
      height: 100%;
      background: linear-gradient(90deg, #4A90E2, #357ABD);
      border-radius: 4px;
      transition: width 0.3s ease;
    }

    .courses-list {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .course-item {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      padding: 18px 22px;
      border-radius: 10px;
      border-left: 4px solid #4A90E2;
      transition: all 0.3s ease;
      font-weight: 500;
      color: #495057;
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .course-item:hover {
      background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
      border-left-color: #357ABD;
      transform: translateX(8px);
      box-shadow: 0 4px 15px rgba(74, 144, 226, 0.2);
    }

    .course-item i {
      color: #4A90E2;
    }

    .empty-state {
      text-align: center;
      padding: 40px 20px;
      color: #6c757d;
      font-style: italic;
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      border-radius: 10px;
      border: 2px dashed #dee2e6;
    }

    .empty-state::before {
      content: '📚';
      font-size: 3rem;
      display: block;
      margin-bottom: 15px;
      opacity: 0.5;
    }

    .action-button {
      background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
      color: white;
      border: none;
      padding: 14px 28px;
      border-radius: 10px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-block;
      text-align: center;
      box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3);
      letter-spacing: 0.3px;
    }

    .action-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(74, 144, 226, 0.4);
      background: linear-gradient(135deg, #357ABD 0%, #2E6BA8 100%);
      color: white;
      text-decoration: none;
    }

    /* Atividades */
    .activity-list {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .activity-item {
      display: flex;
      align-items: center;
      padding: 15px;
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      border-radius: 10px;
      border-left: 4px solid #4A90E2;
    }

    .activity-icon {
      margin-right: 15px;
      font-size: 1.2rem;
      color: #4A90E2;
    }

    .activity-content {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 2px;
    }

    .activity-status {
      font-size: 0.85rem;
      padding: 2px 8px;
      border-radius: 12px;
      background: #e9ecef;
      color: #6c757d;
      width: fit-content;
    }

    .text-success { color: #4A90E2 !important; }
    .text-muted { color: #6c757d !important; }

    /* Responsive Design */
    @media (max-width: 768px) {
      .main-content {
        padding: 20px 15px;
        gap: 20px;
      }

      .header-section {
        padding: 30px 20px;
      }

      .header-section h1 {
        font-size: 2rem;
      }

      .stats-section, .courses-section, .features-section, .progress-section {
        padding: 25px 20px;
      }

      .stats-grid {
        grid-template-columns: 1fr;
      }
      
      .quick-actions {
        grid-template-columns: 1fr;
      }
      
      .progress-bar {
        width: 120px;
      }
    }

    /* Loading Animation */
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

    .activity-item:hover {
      background: #ffffff;
      box-shadow: 0 2px 10px rgba(74, 144, 226, 0.1);
    }

    .features-section:hover, .progress-section:hover, .courses-section:hover {
      box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
    }
  </style>
</head>
<body>

  <?php include 'menu.php'; ?>

  <main class="main-content">
    <!-- Header Section -->
    <section class="header-section">
      <h1>Plataforma Educacional AprendaAli</h1>
      <p>
        <?php if($perfil == 'admin'): ?>
          Painel administrativo completo para gerenciar toda a plataforma educacional.
        <?php elseif($perfil == 'professor'): ?>
          Sua área de ensino personalizada para criar e gerenciar conteúdos educacionais.
        <?php else: ?>
          Transforme conhecimento em oportunidades. Continue sua jornada de aprendizado.
        <?php endif; ?>
      </p>
    </section>

    <?php if($perfil == 'admin'): ?>
    <!-- Stats Section para Admin -->
    <section class="stats-section">
      <h2>Painel Administrativo</h2>
      
      <div class="stats-grid">
        <div class="stats-card">
          <div class="stats-icon"><i class="fas fa-graduation-cap"></i></div>
          <div class="stats-number"><?= $total_cursos ?></div>
          <div class="stats-label">Cursos Ativos</div>
        </div>
        
        <div class="stats-card">
          <div class="stats-icon"><i class="fas fa-users"></i></div>
          <div class="stats-number"><?= $total_usuarios ?></div>
          <div class="stats-label">Usuários Totais</div>
        </div>
        
        <div class="stats-card">
          <div class="stats-icon"><i class="fas fa-chalkboard-teacher"></i></div>
          <div class="stats-number"><?= $total_professores ?></div>
          <div class="stats-label">Professores</div>
        </div>
        
        <div class="stats-card">
          <div class="stats-icon"><i class="fas fa-user-graduate"></i></div>
          <div class="stats-number"><?= $total_alunos ?></div>
          <div class="stats-label">Alunos</div>
        </div>
        
        <div class="stats-card">
          <div class="stats-icon"><i class="fas fa-wifi"></i></div>
          <div class="stats-number"><?= $sessoes_ativas ?></div>
          <div class="stats-label">Sessões Ativas</div>
        </div>
      </div>

      <div class="quick-actions">
        <a href="usuarios.php" class="quick-action-btn">
          <i class="fas fa-user-plus"></i> Gerenciar Usuários
        </a>
        <a href="cursos.php" class="quick-action-btn">
          <i class="fas fa-plus"></i> Novo Curso
        </a>
        <a href="backup.php" class="quick-action-btn">
          <i class="fas fa-database"></i> Backup Sistema
        </a>
        <a href="relatorios.php" class="quick-action-btn">
          <i class="fas fa-chart-line"></i> Relatórios
        </a>
      </div>
    </section>

    <!-- Seção de Atividades Recentes -->
    <section class="features-section">
      <h2><i class="fas fa-clock"></i> Atividades Recentes do Sistema</h2>
      
      <?php
      $atividades = $conn->query("SELECT u.nome, sa.data_login, sa.ativo 
                                 FROM sessoes_ativas sa 
                                 JOIN usuario u ON sa.usuario_id = u.id 
                                 ORDER BY sa.data_login DESC LIMIT 5");
      ?>
      
      <div class="activity-list">
        <?php if($atividades && $atividades->num_rows > 0): ?>
          <?php while($atividade = $atividades->fetch_assoc()): ?>
          <div class="activity-item">
            <div class="activity-icon">
              <i class="fas fa-<?= $atividade['ativo'] ? 'circle text-success' : 'circle text-muted' ?>"></i>
            </div>
            <div class="activity-content">
              <strong><?= htmlspecialchars($atividade['nome']) ?></strong>
              <span class="activity-status"><?= $atividade['ativo'] ? 'Online' : 'Offline' ?></span>
              <small class="text-muted"><?= date('d/m/Y H:i', strtotime($atividade['data_login'])) ?></small>
            </div>
          </div>
          <?php endwhile; ?>
        <?php else: ?>
          <div class="empty-state">
            <p>Nenhuma atividade recente registrada.</p>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <?php elseif($perfil == 'professor'): ?>
    <!-- Stats Section para Professor -->
    <section class="stats-section">
      <h2>Minha Área de Ensino</h2>
      
      <div class="stats-grid">
        <div class="stats-card">
          <div class="stats-icon"><i class="fas fa-chalkboard"></i></div>
          <div class="stats-number"><?= $meus_cursos ?></div>
          <div class="stats-label">Meus Cursos</div>
        </div>
        
        <div class="stats-card">
          <div class="stats-icon"><i class="fas fa-user-graduate"></i></div>
          <div class="stats-number"><?= $total_alunos ?></div>
          <div class="stats-label">Alunos Ativos</div>
        </div>
        
        <div class="stats-card">
          <div class="stats-icon"><i class="fas fa-book-open"></i></div>
          <div class="stats-number"><?= $total_materias ?></div>
          <div class="stats-label">Materiais Criados</div>
        </div>
        
        <div class="stats-card">
          <div class="stats-icon"><i class="fas fa-question-circle"></i></div>
          <div class="stats-number"><?= $total_questoes ?></div>
          <div class="stats-label">Questões Criadas</div>
        </div>
      </div>

      <div class="quick-actions">
        <a href="materias.php" class="quick-action-btn">
          <i class="fas fa-plus"></i> Nova Matéria
        </a>
        <a href="questoes.php" class="quick-action-btn">
          <i class="fas fa-question"></i> Criar Questão
        </a>
        <a href="alunos.php" class="quick-action-btn">
          <i class="fas fa-users"></i> Meus Alunos
        </a>
        <a href="relatorios_professor.php" class="quick-action-btn">
          <i class="fas fa-chart-bar"></i> Desempenho
        </a>
      </div>
    </section>

    <!-- Meus Cursos -->
    <section class="courses-section">
      <h2><i class="fas fa-graduation-cap"></i> Meus Cursos</h2>
      
      <?php
      $cursos_professor = $conn->query("SELECT * FROM cursos WHERE professor_id = $usuario_id ORDER BY nome");
      ?>
      
      <?php if($cursos_professor && $cursos_professor->num_rows > 0): ?>
        <ul class="courses-list">
          <?php while($curso = $cursos_professor->fetch_assoc()): ?>
          <li class="course-item">
            <i class="fas fa-chalkboard"></i>
            <?= htmlspecialchars($curso['nome']) ?>
            <span style="margin-left: auto; color: #4A90E2; font-weight: 600;">
              <i class="fas fa-cog"></i> Gerenciar
            </span>
          </li>
          <?php endwhile; ?>
        </ul>
      <?php else: ?>
        <div class="empty-state">
          <p>Você ainda não possui cursos atribuídos.<br>Entre em contato com o administrador.</p>
        </div>
      <?php endif; ?>
    </section>

    <?php else: ?>
    <!-- Stats Section para Aluno -->
    <section class="stats-section">
      <h2>Meu Progresso de Estudos</h2>
      
      <div class="stats-grid">
        <div class="stats-card">
          <div class="stats-icon"><i class="fas fa-graduation-cap"></i></div>
          <div class="stats-number"><?= $meus_cursos ?></div>
          <div class="stats-label">Cursos Matriculado</div>
        </div>
        
        <div class="stats-card">
          <div class="stats-icon"><i class="fas fa-check-circle"></i></div>
          <div class="stats-number"><?= $materias_concluidas ?></div>
          <div class="stats-label">Matérias Concluídas</div>
        </div>
        
        <div class="stats-card">
          <div class="stats-icon"><i class="fas fa-book"></i></div>
          <div class="stats-number"><?= $total_materias ?></div>
          <div class="stats-label">Total de Matérias</div>
        </div>
        
        <div class="stats-card">
          <div class="stats-icon"><i class="fas fa-clock"></i></div>
          <div class="stats-number"><?= round($tempo_estudo / 60, 1) ?>h</div>
          <div class="stats-label">Tempo de Estudo</div>
        </div>
      </div>

      <div class="quick-actions">
        <a href="cursos.php" class="quick-action-btn">
          <i class="fas fa-play"></i> Continuar Estudos
        </a>
        <a href="simulados.php" class="quick-action-btn">
          <i class="fas fa-clipboard-check"></i> Fazer Simulado
        </a>
        <a href="certificados.php" class="quick-action-btn">
          <i class="fas fa-certificate"></i> Certificados
        </a>
        <a href="meu_progresso.php" class="quick-action-btn">
          <i class="fas fa-chart-line"></i> Meu Progresso
        </a>
      </div>
    </section>

    <!-- Progresso Detalhado -->
    <section class="progress-section">
      <h2><i class="fas fa-chart-line"></i> Progresso por Curso</h2>
      
      <?php
      $cursos_aluno = $conn->query("SELECT c.nome, c.id,
                                   (SELECT COUNT(*) FROM materias WHERE curso_id = c.id) as total_materias,
                                   (SELECT COUNT(*) FROM materias_concluidas mc 
                                    JOIN materias m ON mc.materia_id = m.id 
                                    WHERE m.curso_id = c.id AND mc.user_id = $usuario_id) as concluidas
                                   FROM cursos c 
                                   JOIN aluno_cursos ac ON c.id = ac.curso_id 
                                   WHERE ac.aluno_id = $usuario_id AND ac.ativo = 1");
      ?>
      
      <?php if($cursos_aluno && $cursos_aluno->num_rows > 0): ?>
        <?php while($curso = $cursos_aluno->fetch_assoc()): ?>
          <?php 
          $progresso = $curso['total_materias'] > 0 ? ($curso['concluidas'] / $curso['total_materias']) * 100 : 0;
          ?>
          <div class="progress-item">
            <span><?= htmlspecialchars($curso['nome']) ?></span>
            <div class="progress-bar">
              <div class="progress-fill" style="width: <?= $progresso ?>%"></div>
            </div>
            <span><?= round($progresso) ?>%</span>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="empty-state">
          <p>Você ainda não possui progresso registrado.</p>
        </div>
      <?php endif; ?>
    </section>

    <!-- Meus Cursos -->
    <section class="courses-section">
      <h2><i class="fas fa-book"></i> Meus Cursos</h2>
      
      <?php
      $cursos_matriculado = $conn->query("SELECT c.* FROM cursos c 
                                        JOIN aluno_cursos ac ON c.id = ac.curso_id 
                                        WHERE ac.aluno_id = $usuario_id AND ac.ativo = 1 
                                        ORDER BY c.nome");
      ?>
      
      <?php if($cursos_matriculado && $cursos_matriculado->num_rows > 0): ?>
        <ul class="courses-list">
          <?php while($curso = $cursos_matriculado->fetch_assoc()): ?>
          <li class="course-item">
            <i class="fas fa-play-circle"></i>
            <?= htmlspecialchars($curso['nome']) ?>
            <span style="margin-left: auto; color: #4A90E2; font-weight: 600;">
              <i class="fas fa-arrow-right"></i> Estudar
            </span>
          </li>
          <?php endwhile; ?>
        </ul>
      <?php else: ?>
        <div class="empty-state">
          <p>Você ainda não está matriculado em nenhum curso.<br>Entre em contato com seu professor.</p>
        </div>
      <?php endif; ?>
    </section>
    <?php endif; ?>
  </main>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const menuBtn = document.getElementById("menu-toggle");
      const navLinks = document.getElementById("navLinks");

      if (menuBtn && navLinks) {
        menuBtn.addEventListener("click", function() {
          navLinks.classList.toggle("show");
        });
      }

      // Animação das barras de progresso
      const progressBars = document.querySelectorAll('.progress-fill');
      progressBars.forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0%';
        setTimeout(() => {
          bar.style.width = width;
        }, 500);
      });

      document.documentElement.style.scrollBehavior = 'smooth';
    });
  </script>
</body>
</html>
