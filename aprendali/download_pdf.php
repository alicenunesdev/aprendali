<?php
// CONFIGURAÇÕES CRÍTICAS PARA HOSTINGER
ini_set('display_errors', 0);
error_reporting(0);

// Limpar qualquer buffer existente
while (ob_get_level()) {
    ob_end_clean();
}

ob_start();
session_start();

// Verificações básicas
if (!isset($_SESSION['usuario_id'])) {
    ob_end_clean();
    die('Acesso negado');
}

if (!isset($_GET['simulado_id']) || !is_numeric($_GET['simulado_id'])) {
    ob_end_clean();
    die('Dados inválidos');
}

$simulado_id = (int)$_GET['simulado_id'];

try {
    // Verificar se FPDF existe
    if (!file_exists('fpdf/fpdf.php')) {
        ob_end_clean();
        die('FPDF não encontrado. Instale o FPDF na pasta fpdf/');
    }
    
    require_once('fpdf/fpdf.php');
    
    // Buscar dados do banco
    require_once 'db.php';
    $pdo = getPDOConnection();
    
    // Buscar simulado
    $stmt = $pdo->prepare("SELECT s.*, c.nome as curso_nome FROM simulados s LEFT JOIN cursos c ON s.curso_id = c.id WHERE s.id = ?");
    $stmt->execute([$simulado_id]);
    $simulado = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$simulado) {
        ob_end_clean();
        die('Simulado não encontrado');
    }
    
    // Buscar questões
    $stmt = $pdo->prepare("SELECT id, pergunta, resposta_A, resposta_B, resposta_C, resposta_D, resposta_E FROM questoes_simulado WHERE simulado_id = ? ORDER BY id");
    $stmt->execute([$simulado_id]);
    $questoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($questoes)) {
        ob_end_clean();
        die('Nenhuma questão encontrada');
    }
    
    ob_end_clean();
    
    // Função para texto seguro
    function textoSeguro($texto) {
        if (empty($texto)) return '';
        $texto = strip_tags($texto);
        $texto = html_entity_decode($texto, ENT_QUOTES, 'UTF-8');
        $texto = str_replace(['á', 'à', 'ã', 'â', 'ä'], 'a', $texto);
        $texto = str_replace(['é', 'è', 'ê', 'ë'], 'e', $texto);
        $texto = str_replace(['í', 'ì', 'î', 'ï'], 'i', $texto);
        $texto = str_replace(['ó', 'ò', 'õ', 'ô', 'ö'], 'o', $texto);
        $texto = str_replace(['ú', 'ù', 'û', 'ü'], 'u', $texto);
        $texto = str_replace(['ç'], 'c', $texto);
        $texto = str_replace(['Á', 'À', 'Ã', 'Â', 'Ä'], 'A', $texto);
        $texto = str_replace(['É', 'È', 'Ê', 'Ë'], 'E', $texto);
        $texto = str_replace(['Í', 'Ì', 'Î', 'Ï'], 'I', $texto);
        $texto = str_replace(['Ó', 'Ò', 'Õ', 'Ô', 'Ö'], 'O', $texto);
        $texto = str_replace(['Ú', 'Ù', 'Û', 'Ü'], 'U', $texto);
        $texto = str_replace(['Ç'], 'C', $texto);
        return $texto;
    }
    
    // Criar PDF
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 18);
    
    // Título
    $pdf->Cell(0, 15, textoSeguro('SIMULADO - QUESTOES'), 0, 1, 'C');
    $pdf->Ln(5);
    
    // Informações
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 10, textoSeguro('Titulo: ' . $simulado['titulo']), 0, 1);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 8, textoSeguro('Curso: ' . ($simulado['curso_nome'] ?? 'Nao informado')), 0, 1);
    $pdf->Cell(0, 8, textoSeguro('Questoes: ' . count($questoes)), 0, 1);
    $pdf->Cell(0, 8, textoSeguro('Data: ' . date('d/m/Y H:i')), 0, 1);
    $pdf->Ln(10);
    
    // Linha separadora
    $pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
    $pdf->Ln(10);
    
    // Questões
    $num = 1;
    foreach ($questoes as $q) {
        if ($pdf->GetY() > 240) {
            $pdf->AddPage();
        }
        
        $pdf->SetFont('Arial', 'B', 12);
        $pergunta = textoSeguro($num . '. ' . $q['pergunta']);
        $pdf->MultiCell(0, 8, $pergunta);
        $pdf->Ln(3);
        
        $pdf->SetFont('Arial', '', 11);
        $opts = ['A', 'B', 'C', 'D', 'E'];
        
        foreach ($opts as $letra) {
            $resp = $q['resposta_' . $letra] ?? '';
            if (!empty($resp)) {
                $resposta = textoSeguro('   ' . $letra . ') ' . $resp);
                $pdf->MultiCell(0, 6, $resposta);
            }
        }
        
        $pdf->Ln(8);
        $num++;
        
        if ($num <= count($questoes)) {
            $pdf->Line(20, $pdf->GetY(), 190, $pdf->GetY());
            $pdf->Ln(5);
        }
    }
    
    // Rodapé
    $pdf->SetY(-20);
    $pdf->SetFont('Arial', 'I', 8);
    $pdf->Cell(0, 10, textoSeguro('Gerado em: ' . date('d/m/Y H:i:s')), 0, 0, 'C');
    
    // Configurações para download
    $nome_arquivo = 'simulado_' . $simulado_id . '_' . date('Ymd_His') . '.pdf';
    
    // Headers para Hostinger
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $nome_arquivo . '"');
    header('Content-Transfer-Encoding: binary');
    header('Accept-Ranges: bytes');
    header('Cache-Control: private, no-transform, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    // Gerar PDF
    $pdf->Output('D', $nome_arquivo);
    
} catch (Exception $e) {
    ob_end_clean();
    error_log('Erro PDF: ' . $e->getMessage());
    http_response_code(500);
    die('Erro ao gerar PDF');
}
?>
