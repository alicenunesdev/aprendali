<?php
session_start();
include 'db.php';


// Função para mostrar página de acesso negado
function showAccessDenied() {
    ?>
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
      <meta charset="UTF-8">
      <title>Acesso Negado - AprendaAli</title>
      <link rel="stylesheet" href="assets/style.css">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <style>
        body {
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
          background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
          color: #2c3e50;
          line-height: 1.6;
          margin: 0;
          min-height: 100vh;
          display: flex;
          align-items: center;
          justify-content: center;
        }

        .access-denied-container {
          max-width: 600px;
          text-align: center;
          background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
          padding: 60px 40px;
          border-radius: 20px;
          box-shadow: 0 8px 32px rgba(0, 0, 0, 0.06);
          border: 1px solid rgba(255, 255, 255, 0.8);
          backdrop-filter: blur(10px);
          animation: fadeInUp 0.6s ease-out forwards;
        }

        .access-denied-title {
          font-size: 2.2rem;
          font-weight: 700;
          color: #dc3545;
          margin-bottom: 15px;
          letter-spacing: -0.5px;
        }

        .access-denied-message {
          font-size: 1.1rem;
          color: #6c757d;
          margin-bottom: 30px;
          line-height: 1.7;
        }

        .back-button {
          background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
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
          box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
          letter-spacing: 0.3px;
        }

        .back-button:hover {
          transform: translateY(-2px);
          box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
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

        @media (max-width: 768px) {
          .access-denied-container {
            margin: 20px;
            padding: 40px 30px;
          }

          .access-denied-title {
            font-size: 1.8rem;
          }

          .access-denied-message {
            font-size: 1rem;
          }
        }
      </style>
    </head>
    <body>
      <?php include 'menu.php'; ?>

              <div class="access-denied-container">
        <div class="access-denied-title">Acesso Negado</div>
        <h1 class="access-denied-title">Acesso Negado</h1>
        <p class="access-denied-message">
          Desculpe, você não tem permissão para acessar esta área.<br>
          O acesso ao sistema de backup é restrito apenas para administradores.
        </p>
        <a href="index.php" class="back-button">
          Voltar ao Início
        </a>
      </div>

      <script>
        // Script do botão hamburguer
        document.addEventListener("DOMContentLoaded", function() {
          const menuBtn = document.getElementById("menu-toggle");
          const navLinks = document.getElementById("navLinks");

          if (menuBtn && navLinks) {
            menuBtn.addEventListener("click", function() {
              navLinks.classList.toggle("show");
            });
          }

          // Add smooth scroll behavior
          document.documentElement.style.scrollBehavior = 'smooth';
        });
      </script>
    </body>
    </html>
    <?php
    return;
}

// Configurações de backup
$backup_dir = 'backups/';
$code_backup_dir = $backup_dir . 'code/';
$db_backup_dir = $backup_dir . 'database/';

// Criar diretórios se não existirem
if (!is_dir($backup_dir)) mkdir($backup_dir, 0755, true);
if (!is_dir($code_backup_dir)) mkdir($code_backup_dir, 0755, true);
if (!is_dir($db_backup_dir)) mkdir($db_backup_dir, 0755, true);

// Processar ações de backup
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'backup_code':
            $result = createCodeBackup();
            $message = $result['success'] ? 'Backup do código criado com sucesso!' : 'Erro ao criar backup do código: ' . $result['error'];
            break;
            
        case 'backup_database':
            $result = createDatabaseBackup();
            $message = $result['success'] ? 'Backup do banco de dados criado com sucesso!' : 'Erro ao criar backup do banco: ' . $result['error'];
            break;
            
        case 'backup_full':
            $code_result = createCodeBackup();
            $db_result = createDatabaseBackup();
            if ($code_result['success'] && $db_result['success']) {
                $message = 'Backup completo criado com sucesso!';
            } else {
                $message = 'Erro ao criar backup completo. Verifique os logs.';
            }
            break;
            
        case 'delete_backup':
            $filename = $_POST['filename'] ?? '';
            $result = deleteBackup($filename);
            $message = $result['success'] ? 'Backup excluído com sucesso!' : 'Erro ao excluir backup: ' . $result['error'];
            break;
    }
}

// Função para criar backup do código
function createCodeBackup() {
    global $code_backup_dir;
    
    try {
        $timestamp = date('Y-m-d_H-i-s');
        $backup_filename = "code_backup_{$timestamp}.zip";
        $backup_path = $code_backup_dir . $backup_filename;
        
        $zip = new ZipArchive();
        if ($zip->open($backup_path, ZipArchive::CREATE) !== TRUE) {
            return ['success' => false, 'error' => 'Não foi possível criar o arquivo ZIP'];
        }
        
        // Adicionar arquivos PHP, CSS, JS ao backup
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator('.'),
            RecursiveIteratorIterator::LEAVES_ONLY
        );
        
        foreach ($files as $name => $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen(realpath('.')) + 1);
                
                // Excluir diretório de backups e outros arquivos desnecessários
                if (!preg_match('/^backups\/|\.git\/|node_modules\/|\.DS_Store/', $relativePath)) {
                    $zip->addFile($filePath, $relativePath);
                }
            }
        }
        
        $zip->close();
        
        return ['success' => true, 'filename' => $backup_filename];
        
    } catch (Exception $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// Função para criar backup do banco de dados
function createDatabaseBackup() {
    global $db_backup_dir, $conn;
    
    try {
        $timestamp = date('Y-m-d_H-i-s');
        $backup_filename = "database_backup_{$timestamp}.sql";
        $backup_path = $db_backup_dir . $backup_filename;
        
        // Obter lista de tabelas
        $tables = [];
        $result = $conn->query("SHOW TABLES");
        while ($row = $result->fetch_row()) {
            $tables[] = $row[0];
        }
        
        $output = "-- Backup do Banco de Dados AprendaAli\n";
        $output .= "-- Data: " . date('Y-m-d H:i:s') . "\n\n";
        $output .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
        
        foreach ($tables as $table) {
            // Estrutura da tabela
            $result = $conn->query("SHOW CREATE TABLE `$table`");
            $row = $result->fetch_row();
            $output .= "DROP TABLE IF EXISTS `$table`;\n";
            $output .= $row[1] . ";\n\n";
            
            // Dados da tabela
            $result = $conn->query("SELECT * FROM `$table`");
            if ($result->num_rows > 0) {
                $output .= "INSERT INTO `$table` VALUES\n";
                $first = true;
                while ($row = $result->fetch_row()) {
                    if (!$first) $output .= ",\n";
                    $output .= "(";
                    for ($i = 0; $i < count($row); $i++) {
                        if ($i > 0) $output .= ", ";
                        $output .= $row[$i] === null ? "NULL" : "'" . $conn->real_escape_string($row[$i]) . "'";
                    }
                    $output .= ")";
                    $first = false;
                }
                $output .= ";\n\n";
            }
        }
        
        $output .= "SET FOREIGN_KEY_CHECKS=1;\n";
        
        file_put_contents($backup_path, $output);
        
        return ['success' => true, 'filename' => $backup_filename];
        
    } catch (Exception $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// Função para excluir backup
function deleteBackup($filename) {
    global $backup_dir;
    
    try {
        $file_path = $backup_dir . 'code/' . $filename;
        if (!file_exists($file_path)) {
            $file_path = $backup_dir . 'database/' . $filename;
        }
        
        if (file_exists($file_path)) {
            unlink($file_path);
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => 'Arquivo não encontrado'];
        }
        
    } catch (Exception $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// Listar backups existentes
function listBackups() {
    global $code_backup_dir, $db_backup_dir;
    
    $backups = [];
    
    // Backups de código
    if (is_dir($code_backup_dir)) {
        $files = scandir($code_backup_dir);
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..') {
                $backups[] = [
                    'filename' => $file,
                    'type' => 'Código',
                    'size' => formatBytes(filesize($code_backup_dir . $file)),
                    'date' => date('d/m/Y H:i:s', filemtime($code_backup_dir . $file)),
                    'path' => 'code/' . $file
                ];
            }
        }
    }
    
    // Backups de banco de dados
    if (is_dir($db_backup_dir)) {
        $files = scandir($db_backup_dir);
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..') {
                $backups[] = [
                    'filename' => $file,
                    'type' => 'Banco de Dados',
                    'size' => formatBytes(filesize($db_backup_dir . $file)),
                    'date' => date('d/m/Y H:i:s', filemtime($db_backup_dir . $file)),
                    'path' => 'database/' . $file
                ];
            }
        }
    }
    
    // Ordenar por data (mais recente primeiro)
    usort($backups, function($a, $b) {
        return strcmp($b['date'], $a['date']);
    });
    
    return $backups;
}

// Função para formatar bytes
function formatBytes($bytes, $precision = 2) {
    $units = array('B', 'KB', 'MB', 'GB', 'TB');
    
    for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
        $bytes /= 1024;
    }
    
    return round($bytes, $precision) . ' ' . $units[$i];
}

$backups = listBackups();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Backup do Sistema - AprendaAli</title>
  <link rel="stylesheet" href="assets/style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
      display: flex;
      flex-direction: column;
      gap: 30px;
    }

    /* Header Section */
    .header-section {
      text-align: center;
      background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
      padding: 50px 40px;
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.06);
      border: 1px solid rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(10px);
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

    /* Alert Messages */
    .alert {
      padding: 15px 20px;
      margin-bottom: 20px;
      border-radius: 8px;
      font-weight: 500;
    }

    .alert-success {
      background: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }

    .alert-error {
      background: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }

    /* Backup Actions Section */
    .backup-actions {
      background: #ffffff;
      border-radius: 16px;
      padding: 35px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
      border: 1px solid #e9ecef;
      display: flex;
      flex-direction: column;
      gap: 25px;
    }

    .backup-actions h2 {
      font-size: 1.8rem;
      font-weight: 600;
      color: #2c3e50;
      margin: 0;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .backup-actions h2::before {
      content: '';
      width: 4px;
      height: 24px;
      background: linear-gradient(135deg, #007bff, #0056b3);
      border-radius: 2px;
    }

    .backup-buttons {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 15px;
    }

    .backup-button {
      background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
      color: white;
      border: none;
      padding: 18px 24px;
      border-radius: 12px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      box-shadow: 0 4px 15px rgba(0, 123, 255, 0.2);
      position: relative;
      overflow: hidden;
    }

    .backup-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(0, 123, 255, 0.3);
    }

    .backup-button:disabled {
      opacity: 0.6;
      cursor: not-allowed;
      transform: none;
    }

    .backup-button.processing {
      background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
      color: #212529;
    }

    .backup-button.success {
      background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
      box-shadow: 0 4px 15px rgba(40, 167, 69, 0.2);
    }

    .backup-button.success:hover {
      box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
    }

    .backup-button.warning {
      background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
      color: #212529;
      box-shadow: 0 4px 15px rgba(255, 193, 7, 0.2);
    }

    .backup-button.warning:hover {
      box-shadow: 0 6px 20px rgba(255, 193, 7, 0.3);
    }

    /* Backup List Section */
    .backup-list {
      background: #ffffff;
      border-radius: 16px;
      padding: 35px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
      border: 1px solid #e9ecef;
    }

    .backup-list h2 {
      font-size: 1.8rem;
      font-weight: 600;
      color: #2c3e50;
      margin: 0 0 25px 0;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .backup-list h2::before {
      content: '';
      width: 4px;
      height: 24px;
      background: linear-gradient(135deg, #6f42c1, #5a32a3);
      border-radius: 2px;
    }

    .backup-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    .backup-table th,
    .backup-table td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #e9ecef;
    }

    .backup-table th {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      font-weight: 600;
      color: #2c3e50;
    }

    .backup-table tr:hover {
      background: #f8f9fa;
    }

    .backup-type {
      padding: 4px 10px;
      border-radius: 6px;
      font-size: 0.85rem;
      font-weight: 500;
    }

    .backup-type.code {
      background: #e3f2fd;
      color: #1565c0;
    }

    .backup-type.database {
      background: #f3e5f5;
      color: #7b1fa2;
    }

    .backup-actions-cell {
      display: flex;
      gap: 8px;
    }

    .action-btn {
      padding: 6px 12px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 0.85rem;
      font-weight: 500;
      border: none;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .action-btn.download {
      background: #28a745;
      color: white;
    }

    .action-btn.download:hover {
      background: #218838;
    }

    .action-btn.delete {
      background: #dc3545;
      color: white;
    }

    .action-btn.delete:hover {
      background: #c82333;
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

    /* Progress Bar Styles */
    .progress-container {
      margin-top: 20px;
      display: none;
    }

    .progress-info {
      background: #f8f9fa;
      border: 1px solid #dee2e6;
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 15px;
    }

    .progress-title {
      font-weight: 600;
      color: #2c3e50;
      margin-bottom: 10px;
    }

    .progress-details {
      font-size: 0.9rem;
      color: #6c757d;
      margin-bottom: 15px;
    }

    .progress-bar-container {
      background: #e9ecef;
      border-radius: 10px;
      height: 20px;
      overflow: hidden;
      margin-bottom: 10px;
    }

    .progress-bar {
      height: 100%;
      background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
      transition: width 0.3s ease;
      border-radius: 10px;
      position: relative;
    }

    .progress-bar::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      animation: progress-shine 2s infinite;
    }

    @keyframes progress-shine {
      0% { transform: translateX(-100%); }
      100% { transform: translateX(100%); }
    }

    .progress-percentage {
      text-align: center;
      font-weight: 600;
      color: #495057;
      font-size: 0.9rem;
    }

    .backup-status {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-top: 15px;
      padding: 10px;
      border-radius: 6px;
      font-size: 0.9rem;
      font-weight: 500;
    }

    .backup-status.processing {
      background: #fff3cd;
      color: #856404;
      border: 1px solid #ffeaa7;
    }

    .backup-status.success {
      background: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }

    .backup-status.error {
      background: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }

    .spinner {
      width: 16px;
      height: 16px;
      border: 2px solid #ffc107;
      border-top: 2px solid transparent;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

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

      .backup-actions, .backup-list {
        padding: 25px 20px;
      }

      .backup-buttons {
        grid-template-columns: 1fr;
      }

      .backup-table {
        font-size: 0.9rem;
      }

      .backup-table th,
      .backup-table td {
        padding: 10px 8px;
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
  </style>
</head>
<body>

  <?php include 'menu.php'; ?>

  <main class="main-content">
    <!-- Header Section -->
    <section class="header-section">
      <h1>Backup do Sistema</h1>
      <p>Gerencie backups do seu sistema AprendaAli. Mantenha seus dados seguros com backups regulares do código e banco de dados.</p>
    </section>

    <!-- Alert Messages -->
    <?php if (isset($message)): ?>
      <div class="alert <?= (strpos($message, 'sucesso') !== false) ? 'alert-success' : 'alert-error' ?>">
        <?= htmlspecialchars($message) ?>
      </div>
    <?php endif; ?>

    <!-- Backup Actions Section -->
    <section class="backup-actions">
      <h2>Criar Backup</h2>
      
      <div class="backup-buttons">
        <form method="post" style="display: inline;" onsubmit="return startBackup(this, 'code')">
          <input type="hidden" name="action" value="backup_code">
          <button type="submit" class="backup-button" id="btn-code">
            Backup do Código
          </button>
        </form>

        <form method="post" style="display: inline;" onsubmit="return startBackup(this, 'database')">
          <input type="hidden" name="action" value="backup_database">
          <button type="submit" class="backup-button" id="btn-database">
            Backup do Banco
          </button>
        </form>

        <form method="post" style="display: inline;" onsubmit="return startBackup(this, 'full')">
          <input type="hidden" name="action" value="backup_full">
          <button type="submit" class="backup-button success" id="btn-full">
            Backup Completo
          </button>
        </form>
      </div>

      <!-- Progress Container -->
      <div class="progress-container" id="progressContainer">
        <div class="progress-info">
          <div class="progress-title" id="progressTitle">Preparando backup...</div>
          <div class="progress-details" id="progressDetails">Inicializando processo de backup</div>
          <div class="progress-bar-container">
            <div class="progress-bar" id="progressBar" style="width: 0%"></div>
          </div>
          <div class="progress-percentage" id="progressPercentage">0%</div>
          <div class="backup-status processing" id="backupStatus">
            <div class="spinner"></div>
            <span>Processando backup...</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Backup List Section -->
    <section class="backup-list">
      <h2>Backups Existentes</h2>
      
      <?php if (!empty($backups)): ?>
        <table class="backup-table">
          <thead>
            <tr>
              <th>Nome do Arquivo</th>
              <th>Tipo</th>
              <th>Tamanho</th>
              <th>Data</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($backups as $backup): ?>
              <tr>
                <td><?= htmlspecialchars($backup['filename']) ?></td>
                <td>
                  <span class="backup-type <?= $backup['type'] === 'Código' ? 'code' : 'database' ?>">
                    <?= $backup['type'] ?>
                  </span>
                </td>
                <td><?= $backup['size'] ?></td>
                <td><?= $backup['date'] ?></td>
                <td class="backup-actions-cell">
                  <a href="backups/<?= $backup['path'] ?>" class="action-btn download" download>
                    Download
                  </a>
                  <form method="post" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir este backup?')">
                    <input type="hidden" name="action" value="delete_backup">
                    <input type="hidden" name="filename" value="<?= htmlspecialchars($backup['filename']) ?>">
                    <button type="submit" class="action-btn delete">
                      Excluir
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div class="empty-state">
          <p>Nenhum backup encontrado.<br>Crie seu primeiro backup usando os botões acima!</p>
        </div>
      <?php endif; ?>
    </section>
  </main>

  <script>
    // Script do botão hamburguer
    document.addEventListener("DOMContentLoaded", function() {
      const menuBtn = document.getElementById("menu-toggle");
      const navLinks = document.getElementById("navLinks");

      if (menuBtn && navLinks) {
        menuBtn.addEventListener("click", function() {
          navLinks.classList.toggle("show");
        });
      }

      // Add smooth scroll behavior
      document.documentElement.style.scrollBehavior = 'smooth';

      // Auto-hide alert messages after 5 seconds
      const alerts = document.querySelectorAll('.alert');
      alerts.forEach(alert => {
        setTimeout(() => {
          alert.style.transition = 'opacity 0.5s ease';
          alert.style.opacity = '0';
          setTimeout(() => {
            alert.remove();
          }, 500);
        }, 5000);
      });
    });

    // Função para iniciar o backup com barra de progresso
    function startBackup(form, type) {
      const progressContainer = document.getElementById('progressContainer');
      const progressTitle = document.getElementById('progressTitle');
      const progressDetails = document.getElementById('progressDetails');
      const progressBar = document.getElementById('progressBar');
      const progressPercentage = document.getElementById('progressPercentage');
      const backupStatus = document.getElementById('backupStatus');
      
      // Desabilitar todos os botões
      const buttons = document.querySelectorAll('.backup-button');
      buttons.forEach(btn => {
        btn.disabled = true;
        btn.classList.add('processing');
      });

      // Mostrar container de progresso
      progressContainer.style.display = 'block';
      progressContainer.scrollIntoView({ behavior: 'smooth' });

      // Configurar mensagens baseadas no tipo
      let title, details;
      switch(type) {
        case 'code':
          title = 'Criando Backup do Código';
          details = 'Compactando arquivos PHP, CSS, JS e recursos...';
          break;
        case 'database':
          title = 'Criando Backup do Banco de Dados';
          details = 'Exportando tabelas e dados do banco...';
          break;
        case 'full':
          title = 'Criando Backup Completo';
          details = 'Preparando backup do código e banco de dados...';
          break;
      }

      progressTitle.textContent = title;
      progressDetails.textContent = details;

      // Simular progresso
      let progress = 0;
      const interval = setInterval(() => {
        progress += Math.random() * 15;
        if (progress > 90) progress = 90;
        
        progressBar.style.width = progress + '%';
        progressPercentage.textContent = Math.round(progress) + '%';
        
        // Atualizar detalhes baseado no progresso
        if (progress > 20 && progress < 50) {
          if (type === 'code') {
            progressDetails.textContent = 'Compactando arquivos do sistema...';
          } else if (type === 'database') {
            progressDetails.textContent = 'Exportando estrutura das tabelas...';
          } else {
            progressDetails.textContent = 'Processando backup do código...';
          }
        } else if (progress > 50 && progress < 80) {
          if (type === 'code') {
            progressDetails.textContent = 'Finalizando compactação...';
          } else if (type === 'database') {
            progressDetails.textContent = 'Exportando dados das tabelas...';
          } else {
            progressDetails.textContent = 'Processando backup do banco...';
          }
        } else if (progress > 80) {
          progressDetails.textContent = 'Finalizando backup...';
        }
      }, 200);

      // Submeter o formulário
      const formData = new FormData(form);
      fetch(window.location.href, {
        method: 'POST',
        body: formData
      })
      .then(response => response.text())
      .then(data => {
        clearInterval(interval);
        
        // Completar progresso
        progressBar.style.width = '100%';
        progressPercentage.textContent = '100%';
        
        // Verificar se foi sucesso
        if (data.includes('sucesso')) {
          progressTitle.textContent = 'Backup Concluído com Sucesso!';
          progressDetails.textContent = 'O backup foi criado e está disponível para download.';
          backupStatus.className = 'backup-status success';
          backupStatus.innerHTML = '<span>✓</span><span>Backup concluído com sucesso!</span>';
          
          // Recarregar página após 2 segundos
          setTimeout(() => {
            location.reload();
          }, 2000);
        } else {
          progressTitle.textContent = 'Erro no Backup';
          progressDetails.textContent = 'Ocorreu um erro durante o processo de backup.';
          backupStatus.className = 'backup-status error';
          backupStatus.innerHTML = '<span>✗</span><span>Erro ao criar backup</span>';
          
          // Reabilitar botões após 3 segundos
          setTimeout(() => {
            buttons.forEach(btn => {
              btn.disabled = false;
              btn.classList.remove('processing');
            });
            progressContainer.style.display = 'none';
          }, 3000);
        }
      })
      .catch(error => {
        clearInterval(interval);
        progressTitle.textContent = 'Erro no Backup';
        progressDetails.textContent = 'Falha na conexão durante o backup.';
        backupStatus.className = 'backup-status error';
        backupStatus.innerHTML = '<span>✗</span><span>Erro de conexão</span>';
        
        // Reabilitar botões
        setTimeout(() => {
          buttons.forEach(btn => {
            btn.disabled = false;
            btn.classList.remove('processing');
          });
          progressContainer.style.display = 'none';
        }, 3000);
      });

      return false; // Prevenir submit padrão
    }
  </script>
</body>
</html>