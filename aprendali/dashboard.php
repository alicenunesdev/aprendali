<?php
session_start();
require_once 'config.php';
require_once 'includes/auth_check.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$cursos_usuario = listarCursosUsuario($usuario_id);

include 'menu.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AprendAli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-10 offset-md-2">
                <div class="dashboard-content p-4">
                    <h1>Meus Cursos</h1>
                    
                    <div class="row">
                        <?php foreach ($cursos_usuario as $curso): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($curso['nome']); ?></h5>
                                    <p class="card-text">
                                        <strong>Professor:</strong> <?php echo htmlspecialchars($curso['professor_nome']); ?>
                                    </p>
                                    <p class="card-text">
                                        <small class="text-muted">
                                            Acesso liberado em: <?php echo date('d/m/Y', strtotime($curso['data_liberacao'])); ?>
                                        </small>
                                    </p>
                                    <a href="curso.php?id=<?php echo $curso['id']; ?>" class="btn btn-primary">
                                        Acessar Curso
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <?php if (empty($cursos_usuario)): ?>
                    <div class="alert alert-info">
                        <h4>Nenhum curso encontrado</h4>
                        <p>Você ainda não possui acesso a nenhum curso. <a href="landing.php">Clique aqui para ver os cursos disponíveis</a>.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
