<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Desabilitar exibição de erros no output
error_reporting(0);
ini_set('display_errors', 0);

class AIContentGenerator {
    private $strategies = [];
    
    public function __construct() {
        // Estratégias em ordem de preferência
        $this->strategies = [
            'cohere' => new CohereStrategy(),
            'template' => new TemplateStrategy()
        ];
    }
    
    public function gerarConteudo($tipo, $titulo, $descricao = '') {
        $ultimoErro = '';
        
        foreach ($this->strategies as $nome => $strategy) {
            try {
                $resultado = $strategy->gerar($tipo, $titulo, $descricao);
                if ($resultado && !empty($resultado)) {
                    return [
                        'success' => true,
                        'data' => $resultado,
                        'modelo_usado' => $nome,
                        'timestamp' => date('Y-m-d H:i:s')
                    ];
                }
            } catch (Exception $e) {
                $ultimoErro = $e->getMessage();
                continue; // Tenta próxima estratégia
            }
        }
        
        throw new Exception('Todas as estratégias falharam. Último erro: ' . $ultimoErro);
    }
}

// Nova Estratégia Cohere
class CohereStrategy {
    private $apiKey = 'MACCuz7nBctprfBmu3eGtwKuy8IbrclwT5SpyNpT';
    private $baseUrl = 'https://api.cohere.ai/v1';
    private $model = 'command-r'; // Modelo mais atual do Cohere
    
    public function gerar($tipo, $titulo, $descricao) {
        switch ($tipo) {
            case 'resumo':
                return $this->gerarResumo($titulo, $descricao);
            case 'pontos':
                return $this->gerarPontos($titulo, $descricao);
            case 'exercicios':
                return $this->gerarExercicios($titulo, $descricao);
            case 'completo':
                return $this->gerarCompleto($titulo, $descricao);
            default:
                throw new Exception('Tipo inválido');
        }
    }
    
    private function gerarCompleto($titulo, $descricao) {
        $resumo = $this->gerarResumo($titulo, $descricao);
        $pontos = $this->gerarPontos($titulo, $descricao);
        $exercicios = $this->gerarExercicios($titulo, $descricao);
        
        return [
            'resumo' => $resumo['conteudo'] ?? '',
            'pontos' => $pontos['pontos'] ?? [],
            'exercicios' => $exercicios['exercicios'] ?? []
        ];
    }
    
    private function gerarResumo($titulo, $descricao) {
        $prompt = "Você é um especialista em educação. Baseado no título do vídeo educativo: '{$titulo}'" . 
                 ($descricao ? " e descrição: '{$descricao}'" : "") . 
                 "\n\nCrie um resumo educativo completo de 400-600 palavras sobre este tema, seguindo esta estrutura:\n\n" .
                 "## RESUMO EDUCATIVO\n\n" .
                 "### 1. Contexto e Importância\n" .
                 "Explique por que este tema é relevante e importante para os estudantes.\n\n" .
                 "### 2. Conceitos Fundamentais\n" .
                 "Descreva os principais conceitos que serão abordados no conteúdo.\n\n" .
                 "### 3. Aplicações Práticas\n" .
                 "Mostre como usar esse conhecimento na prática e em situações reais.\n\n" .
                 "### 4. Benefícios do Aprendizado\n" .
                 "Explique o que o estudante ganhará ao dominar este conteúdo.\n\n" .
                 "### 5. Pontos de Atenção\n" .
                 "Destaque aspectos importantes para fixação e compreensão.\n\n" .
                 "Seja didático, claro e estruturado. Use linguagem acessível para estudantes.";
        
        $response = $this->chamadaApi($prompt);
        return ['conteudo' => $response];
    }
    
    private function gerarPontos($titulo, $descricao) {
        $prompt = "Baseado no título: '{$titulo}'" . 
                 ($descricao ? " e descrição: '{$descricao}'" : "") . 
                 "\n\nListe EXATAMENTE 6-8 pontos principais que este conteúdo educativo deve abordar.\n\n" .
                 "REGRAS IMPORTANTES:\n" .
                 "- Responda APENAS com os pontos, um por linha\n" .
                 "- Não use numeração (1., 2., etc.)\n" .
                 "- Não use marcadores (-, *, •)\n" .
                 "- Cada ponto deve ser uma frase completa e específica\n" .
                 "- Ordene por importância (mais importante primeiro)\n" .
                 "- Foque em conceitos práticos e aplicáveis\n" .
                 "- Cada linha deve ter entre 50-150 caracteres\n\n" .
                 "Exemplo de formato correto:\n" .
                 "Conceito fundamental de variáveis e tipos de dados\n" .
                 "Estruturas de controle condicionais e loops\n" .
                 "Manipulação de arrays e objetos\n\n" .
                 "Agora liste os pontos para o tema solicitado:";
        
        $response = $this->chamadaApi($prompt);
        
        // Processar pontos
        $linhas = explode("\n", $response);
        $pontos = [];
        foreach ($linhas as $linha) {
            $linha = trim($linha);
            if (!empty($linha) && strlen($linha) > 20) {
                // Remover possível numeração ou marcadores que possam ter sobrado
                $linha = preg_replace('/^[-•*]\s*/', '', $linha);
                $linha = preg_replace('/^\d+\.\s*/', '', $linha);
                if (!preg_match('/^(Com base|Baseado|Pontos|Lista|Exemplo)/i', $linha)) {
                    $pontos[] = $linha;
                }
            }
        }
        
        return ['pontos' => array_slice($pontos, 0, 8)]; // Max 8 pontos
    }
    
    private function gerarExercicios($titulo, $descricao) {
        $prompt = "Baseado no título: '{$titulo}'" . 
                 ($descricao ? " e descrição: '{$descricao}'" : "") . 
                 "\n\nCrie EXATAMENTE 5 exercícios de múltipla escolha sobre este tema educativo.\n\n" .
                 "IMPORTANTE: Responda APENAS com JSON válido no formato especificado abaixo, sem texto adicional.\n\n" .
                 "Cada exercício deve testar:\n" .
                 "1. Conceitos fundamentais\n" .
                 "2. Aplicação prática\n" .
                 "3. Análise e interpretação\n" .
                 "4. Resolução de problemas\n" .
                 "5. Síntese do conhecimento\n\n" .
                 "Formato JSON EXATO (copie esta estrutura):\n" .
                 "{\n" .
                 "  \"exercicios\": [\n" .
                 "    {\n" .
                 "      \"questao\": \"Pergunta clara e objetiva sobre o tema?\",\n" .
                 "      \"opcao_a\": \"Primeira alternativa\",\n" .
                 "      \"opcao_b\": \"Segunda alternativa\",\n" .
                 "      \"opcao_c\": \"Terceira alternativa\",\n" .
                 "      \"opcao_d\": \"Quarta alternativa\",\n" .
                 "      \"opcao_e\": \"Quinta alternativa\",\n" .
                 "      \"resposta_correta\": \"a\",\n" .
                 "      \"explicacao\": \"Explicação detalhada da resposta correta\"\n" .
                 "    }\n" .
                 "  ]\n" .
                 "}";
        
        $response = $this->chamadaApi($prompt);
        
        // Tentar extrair JSON limpo
        $cleanJson = trim($response);
        
        // Se não começar com {, tentar encontrar o JSON dentro da resposta
        if (!str_starts_with($cleanJson, '{')) {
            preg_match('/\{.*\}/s', $response, $matches);
            if (isset($matches[0])) {
                $cleanJson = $matches[0];
            }
        }
        
        $exercicios = json_decode($cleanJson, true);
        
        if ($exercicios && isset($exercicios['exercicios']) && is_array($exercicios['exercicios'])) {
            return ['exercicios' => $exercicios['exercicios']];
        }
        
        // Fallback: Se JSON falhar, gerar exercícios básicos
        return $this->gerarExerciciosFallback($titulo);
    }
    
    private function gerarExerciciosFallback($titulo) {
        return ['exercicios' => [
            [
                "questao" => "Qual é o principal conceito abordado em '{$titulo}'?",
                "opcao_a" => "Conceito fundamental relacionado ao tema",
                "opcao_b" => "Aplicação prática específica",
                "opcao_c" => "Teoria avançada do assunto",
                "opcao_d" => "Metodologia de ensino",
                "opcao_e" => "Análise crítica do conteúdo",
                "resposta_correta" => "a",
                "explicacao" => "O conceito fundamental é a base para compreender todo o conteúdo apresentado."
            ],
            [
                "questao" => "Como aplicar o conhecimento de '{$titulo}' na prática?",
                "opcao_a" => "Apenas através de teoria",
                "opcao_b" => "Por meio de exercícios práticos e aplicação real",
                "opcao_c" => "Somente em contextos acadêmicos",
                "opcao_d" => "Exclusivamente em pesquisas",
                "opcao_e" => "Apenas em situações controladas",
                "resposta_correta" => "b",
                "explicacao" => "A aplicação prática através de exercícios e situações reais é fundamental para fixar o aprendizado."
            ]
        ]];
    }
    
    private function chamadaApi($prompt) {
        $url = $this->baseUrl . '/generate';
        
        $data = [
            "model" => $this->model,
            "prompt" => $prompt,
            "max_tokens" => 2000,
            "temperature" => 0.3,
            "k" => 0,
            "stop_sequences" => [],
            "return_likelihoods" => "NONE"
        ];
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->apiKey,
                'Content-Type: application/json',
                'Accept: application/json'
            ],
            CURLOPT_TIMEOUT => 60,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_FOLLOWLOCATION => true
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        if ($curlError) {
            throw new Exception("Erro cURL: " . $curlError);
        }
        
        if ($httpCode !== 200) {
            $errorInfo = $response ? json_decode($response, true) : null;
            $errorMsg = "Erro HTTP: " . $httpCode;
            if ($errorInfo && isset($errorInfo['error'])) {
                $errorMsg .= " - " . $errorInfo['error'];
            }
            throw new Exception($errorMsg);
        }
        
        $result = json_decode($response, true);
        
        if (!$result || !isset($result['generations'][0]['text'])) {
            throw new Exception("Resposta inválida da API Cohere: " . ($response ?: 'Resposta vazia'));
        }
        
        return trim($result['generations'][0]['text']);
    }
}

// Estratégia Template (sempre funciona como fallback)
class TemplateStrategy {
    public function gerar($tipo, $titulo, $descricao) {
        switch ($tipo) {
            case 'resumo':
                return $this->gerarResumoTemplate($titulo);
            case 'pontos':
                return $this->gerarPontosTemplate($titulo);
            case 'exercicios':
                return $this->gerarExerciciosTemplate($titulo);
            case 'completo':
                return [
                    'resumo' => $this->gerarResumoTemplate($titulo)['conteudo'],
                    'pontos' => $this->gerarPontosTemplate($titulo)['pontos'],
                    'exercicios' => $this->gerarExerciciosTemplate($titulo)['exercicios']
                ];
            default:
                throw new Exception('Tipo inválido');
        }
    }
    
    private function gerarResumoTemplate($titulo) {
        $resumo = "## RESUMO EDUCATIVO: {$titulo}\n\n";
        $resumo .= "### 1. Contexto e Importância\n";
        $resumo .= "Este tema é fundamental para o desenvolvimento acadêmico e profissional, oferecendo conhecimentos essenciais que podem ser aplicados em diversas situações práticas. O domínio deste conteúdo permite uma compreensão mais profunda da área de estudo.\n\n";
        
        $resumo .= "### 2. Conceitos Fundamentais\n";
        $resumo .= "Os principais conceitos abordados incluem definições básicas, princípios teóricos e fundamentos práticos relacionados ao tema '{$titulo}'. Estes elementos formam a base necessária para a compreensão completa do assunto.\n\n";
        
        $resumo .= "### 3. Aplicações Práticas\n";
        $resumo .= "Este conhecimento pode ser aplicado em situações reais do cotidiano profissional e acadêmico, auxiliando na resolução de problemas específicos e no desenvolvimento de habilidades técnicas relevantes para a área.\n\n";
        
        $resumo .= "### 4. Benefícios do Aprendizado\n";
        $resumo .= "Ao dominar este conteúdo, o estudante desenvolverá competências importantes para sua formação, ampliando suas possibilidades de atuação e crescimento profissional na área de interesse.\n\n";
        
        $resumo .= "### 5. Pontos de Atenção\n";
        $resumo .= "É importante dedicar atenção especial aos conceitos-chave, praticar regularmente os exercícios propostos e buscar aplicações práticas do conhecimento adquirido para uma fixação adequada do conteúdo.";
        
        return ['conteudo' => $resumo];
    }
    
    private function gerarPontosTemplate($titulo) {
        return ['pontos' => [
            "Compreensão dos conceitos fundamentais e definições básicas do tema",
            "Aplicação prática dos conhecimentos adquiridos em situações reais",
            "Desenvolvimento de habilidades específicas relacionadas à área de estudo",
            "Capacidade de análise crítica e interpretação do conteúdo apresentado",
            "Estabelecimento de conexões entre este tema e outros assuntos relacionados",
            "Preparação para estudos mais avançados e especializados na área",
            "Desenvolvimento do pensamento estratégico e resolução de problemas"
        ]];
    }
    
    private function gerarExerciciosTemplate($titulo) {
        return ['exercicios' => [
            [
                "questao" => "Qual é o principal objetivo ao estudar o tema '{$titulo}'?",
                "opcao_a" => "Memorizar informações sem compreendê-las profundamente",
                "opcao_b" => "Desenvolver compreensão profunda e aplicação prática do conhecimento",
                "opcao_c" => "Apenas obter aprovação em avaliações acadêmicas",
                "opcao_d" => "Decorar definições isoladas sem contexto",
                "opcao_e" => "Evitar o desenvolvimento do pensamento crítico",
                "resposta_correta" => "b",
                "explicacao" => "O objetivo principal é desenvolver uma compreensão profunda que permita a aplicação prática do conhecimento adquirido em situações reais."
            ],
            [
                "questao" => "Como melhor fixar o aprendizado sobre este conteúdo?",
                "opcao_a" => "Lendo o material apenas uma vez rapidamente",
                "opcao_b" => "Decorando informações sem buscar compreensão",
                "opcao_c" => "Praticando regularmente e aplicando os conceitos estudados",
                "opcao_d" => "Ignorando exemplos práticos apresentados",
                "opcao_e" => "Estudando de forma isolada sem discussão",
                "resposta_correta" => "c",
                "explicacao" => "A prática regular e a aplicação dos conceitos são fundamentais para a fixação efetiva e duradoura do aprendizado."
            ],
            [
                "questao" => "Qual a importância de conectar este tema com outros assuntos?",
                "opcao_a" => "Não há importância, deve ser estudado isoladamente",
                "opcao_b" => "Facilita a compreensão e cria uma visão mais ampla do conhecimento",
                "opcao_c" => "Apenas complica o processo de aprendizagem",
                "opcao_d" => "Serve apenas para ocupar mais tempo de estudo",
                "opcao_e" => "É relevante apenas para especialistas na área",
                "resposta_correta" => "b",
                "explicacao" => "Conectar temas facilita a compreensão, cria uma visão integrada do conhecimento e permite aplicações mais efetivas em situações complexas."
            ]
        ]];
    }
}

// Processamento principal
try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método não permitido');
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Dados inválidos - JSON malformado');
    }
    
    $tipo = $input['tipo'] ?? '';
    $titulo = $input['titulo'] ?? '';
    $descricao = $input['descricao'] ?? '';
    
    if (empty($titulo)) {
        throw new Exception('Título é obrigatório');
    }
    
    $generator = new AIContentGenerator();
    $resultado = $generator->gerarConteudo($tipo, $titulo, $descricao);
    
    echo json_encode($resultado);
    
} catch (Exception $e) {
    http_response_code(200); // Sempre retorna 200 para evitar erro HTML
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'debug' => [
            'php_version' => PHP_VERSION,
            'curl_version' => curl_version()['version'] ?? 'não disponível',
            'timestamp' => date('Y-m-d H:i:s'),
            'memory_usage' => memory_get_usage(true)
        ]
    ]);
}
?>
