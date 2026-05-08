<?php
session_start();
include 'db.php';

$post_id = intval($_GET['post_id'] ?? 0);

if ($post_id && isset($_SESSION['usuario_id'])) {
    // Buscar comentários
    $stmt = $conn->prepare("
        SELECT c.*, u.nome as autor_nome, u.perfil as autor_perfil
        FROM forum_comentarios c 
        JOIN usuario u ON c.user_id = u.id 
        WHERE c.post_id = ? AND c.ativo = 1 
        ORDER BY c.data_criacao ASC
    ");
    $stmt->bind_param("i", $post_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $comentarios = $result->fetch_all(MYSQLI_ASSOC);
    
    echo '<div class="comentarios-container">';
    
    // Formulário para novo comentário
    echo '<div class="comentario-form">
            <form onsubmit="adicionarComentario(event, ' . $post_id . ')">
                <textarea name="comentario" class="comentario-textarea" placeholder="Escreva um comentário..." required></textarea>
                <button type="submit" class="btn-comentar">
                    <i class="fas fa-paper-plane"></i> Comentar
                </button>
            </form>
          </div>';
    
    // Lista de comentários
    if (!empty($comentarios)) {
        echo '<div class="comentarios-lista">';
        foreach ($comentarios as $comentario) {
            echo '<div class="comentario-item">
                    <div class="comentario-avatar">
                        ' . strtoupper(substr($comentario['autor_nome'], 0, 1)) . '
                    </div>
                    <div class="comentario-content">
                        <div class="comentario-header">
                            <strong>' . htmlspecialchars($comentario['autor_nome']) . '</strong>
                            ' . ($comentario['autor_perfil'] === 'professor' ? '<i class="fas fa-chalkboard-teacher" style="color: #4A90E2; margin-left: 5px;" title="Professor"></i>' : '') . '
                            <span class="comentario-data">
                                ' . date('d/m/Y H:i', strtotime($comentario['data_criacao'])) . '
                            </span>
                        </div>
                        <div class="comentario-texto">
                            ' . nl2br(htmlspecialchars($comentario['conteudo'])) . '
                        </div>
                    </div>
                  </div>';
        }
        echo '</div>';
    } else {
        echo '<div style="text-align: center; padding: 20px; color: #6c757d; font-style: italic;">
                Nenhum comentário ainda. Seja o primeiro a comentar!
              </div>';
    }
    
    echo '</div>';
} else {
    echo '<div style="text-align: center; padding: 20px; color: #dc3545;">
            Erro ao carregar comentários. Tente novamente.
          </div>';
}
?>
