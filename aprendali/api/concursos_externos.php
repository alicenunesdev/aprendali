<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Função para buscar concursos de sites externos
function buscarConcursos() {
    $concursos = [];
    
    try {
        // Simular busca em sites de concursos
        // Em produção, você pode usar APIs como:
        // - PCI Concursos
        // - Concursos Brasil
        // - Sites de órgãos públicos
        
        // Exemplo de busca simulada
        $sites = [
            'https://www.pciconcursos.com.br/',
            'https://www.concursosbrasil.com.br/',
            'https://www.qconcursos.com/'
        ];
        
        // Dados de exemplo (substitua por scraping real ou APIs)
        $concursos = [
            [
                'id' => 1,
                'orgao' => 'Tribunal Regional Federal',
                'titulo' => 'TRF 1ª Região - Analista Judiciário',
                'vagas' => 120,
                'salario' => 'R$ 8.500,00',
                'inscricoes_inicio' => '2025-07-20',
                'inscricoes_fim' => '2025-08-15',
                'status' => 'aberto',
                'link' => 'https://exemplo.com/trf1',
                'fonte' => 'PCI Concursos',
                'data_atualizacao' => date('Y-m-d H:i:s')
            ],
            [
                'id' => 2,
                'orgao' => 'Ministério da Fazenda',
                'titulo' => 'Auditor Fiscal da Receita Federal',
                'vagas' => 230,
                'salario' => 'R$ 21.000,00',
                'inscricoes_inicio' => '2025-07-25',
                'inscricoes_fim' => '2025-08-22',
                'status' => 'aberto',
                'link' => 'https://exemplo.com/receita',
                'fonte' => 'Concursos Brasil',
                'data_atualizacao' => date('Y-m-d H:i:s')
            ],
            [
                'id' => 3,
                'orgao' => 'Polícia Federal',
                'titulo' => 'Agente de Polícia Federal',
                'vagas' => 500,
                'salario' => 'R$ 12.500,00',
                'inscricoes_inicio' => '2025-08-01',
                'inscricoes_fim' => '2025-08-30',
                'status' => 'previsto',
                'link' => 'https://exemplo.com/pf',
                'fonte' => 'Q Concursos',
                'data_atualizacao' => date('Y-m-d H:i:s')
            ]
        ];
        
        return [
            'success' => true,
            'data' => $concursos,
            'total' => count($concursos),
            'ultima_atualizacao' => date('Y-m-d H:i:s')
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'error' => $e->getMessage(),
            'data' => []
        ];
    }
}

// Executar busca
$resultado = buscarConcursos();
echo json_encode($resultado, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
