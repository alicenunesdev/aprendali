<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AprenDALI - Sua aprovação em concursos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 80px 20px;
            border-radius: 10px;
            margin-bottom: 40px;
        }
        
        .hero h1 {
            font-size: 3em;
            margin-bottom: 20px;
        }
        
        .hero p {
            font-size: 1.3em;
            margin-bottom: 30px;
        }
        
        .produtos {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
        
        .produto {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            position: relative;
        }
        
        .produto h3 {
            color: #333;
            font-size: 1.8em;
            margin-bottom: 15px;
        }
        
        .produto .preco {
            font-size: 2.5em;
            color: #27ae60;
            font-weight: bold;
            margin: 20px 0;
        }
        
        .produto .preco-original {
            text-decoration: line-through;
            color: #999;
            font-size: 1.2em;
            margin-right: 10px;
        }
        
        .btn-comprar {
            background: #e74c3c;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            font-size: 1.2em;
            cursor: pointer;
            transition: background 0.3s;
            width: 100%;
        }
        
        .btn-comprar:hover {
            background: #c0392b;
        }
        
        .form-pagamento {
            background: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            display: none;
            margin-top: 30px;
        }
        
        .form-pagamento.ativo {
            display: block;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        
        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
        }
        
        .loading.ativo {
            display: block;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: none;
        }
        
        .alert.sucesso {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert.erro {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert.ativo {
            display: block;
        }

        /* Estilos para os campos do Mercado Pago */
        .mp-field {
            margin-bottom: 20px;
        }
        
        .mp-field .container {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 12px;
            min-height: 20px;
        }
        
        .btn-voltar {
            background: #6c757d;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="hero">
            <h1>AprenDALI</h1>
            <p>A plataforma mais completa para sua aprovação em concursos públicos</p>
            <p>Cursos atualizados, simulados práticos e informações em tempo real sobre editais abertos.</p>
        </div>

        <div id="produtos-container">
            <h2>Concursos em Destaque</h2>
            <p>Confira os últimos editais publicados e não perca nenhuma oportunidade</p>
            
            <div class="produtos" id="lista-produtos">
                <!-- Produtos serão carregados aqui -->
            </div>
        </div>

        <!-- Formulário de Pagamento -->
        <div id="form-pagamento" class="form-pagamento">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h2>Finalizar Compra</h2>
                <button class="btn-voltar" onclick="voltarProdutos()">← Voltar</button>
            </div>
            
            <div id="alert-container"></div>
            
            <form id="form-checkout">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nome Completo *</label>
                        <input type="text" name="nome" id="nome" required>
                    </div>
                    <div class="form-group">
                        <label>E-mail *</label>
                        <input type="email" name="email" id="email" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Telefone</label>
                        <input type="tel" name="telefone" id="telefone">
                    </div>
                    <div class="form-group">
                        <label>CPF</label>
                        <input type="text" name="cpf" id="cpf">
                    </div>
                </div>

                <h3>Dados do Cartão</h3>
                
                <div class="form-group mp-field">
                    <label>Número do Cartão *</label>
                    <div id="form-checkout__cardNumber" class="container"></div>
                </div>
                
                <div class="form-row">
                    <div class="form-group mp-field">
                        <label>Validade *</label>
                        <div id="form-checkout__expirationDate" class="container"></div>
                    </div>
                    <div class="form-group mp-field">
                        <label>Código de Segurança *</label>
                        <div id="form-checkout__securityCode" class="container"></div>
                    </div>
                </div>
                
                <div class="form-group mp-field">
                    <label>Nome no Cartão *</label>
                    <input type="text" id="form-checkout__cardholderName" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Banco Emissor *</label>
                        <select id="form-checkout__issuer" required></select>
                    </div>
                    <div class="form-group">
                        <label>Parcelas *</label>
                        <select id="form-checkout__installments" required></select>
                    </div>
                </div>

                <input type="hidden" id="produto-id" name="produto_id">
                <input type="hidden" id="produto-preco" name="produto_preco">
                <input type="hidden" id="produto-nome" name="produto_nome">
                
                <div class="loading" id="loading">
                    <p>Processando pagamento...</p>
                </div>
                
                <button type="submit" class="btn-comprar" id="btn-finalizar">
                    Finalizar Compra
                </button>
            </form>
        </div>
    </div>

    <script src="https://sdk.mercadolibre.com/js/v2"></script>
    
    <script>
        // SUA PUBLIC KEY REAL
        const MP_PUBLIC_KEY = 'TEST-003aae53-de01-4cd0-9118-b15e52effd66';
        
        // Produtos de exemplo (substitua pela consulta ao seu banco)
        const produtos = [
            {
                id: 1,
                nome: 'Curso Completo - IDECAN',
                preco: 197.00,
                preco_original: 397.00,
                descricao: 'Preparação completa com os melhores professores do mercado'
            },
            {
                id: 2,
                nome: 'Simulados Práticos',
                preco: 97.00,
                preco_original: 197.00,
                descricao: 'Simulados baseados em provas reais'
            },
            {
                id: 3,
                nome: 'Curso Básico - Matemática',
                preco: 67.00,
                preco_original: 127.00,
                descricao: 'Matemática básica para concursos'
            }
        ];
        
        // Inicializar Mercado Pago
        const mp = new MercadoPago(MP_PUBLIC_KEY);
        let cardForm;
        
        // Carregar produtos
        function carregarProdutos() {
            const container = document.getElementById('lista-produtos');
            
            produtos.forEach(produto => {
                const produtoHTML = `
                    <div class="produto">
                        <h3>${produto.nome}</h3>
                        <p>${produto.descricao}</p>
                        <div class="preco">
                            <span class="preco-original">R$ ${produto.preco_original.toFixed(2).replace('.', ',')}</span>
                            R$ ${produto.preco.toFixed(2).replace('.', ',')}
                        </div>
                        <button class="btn-comprar" onclick="iniciarCompra(${produto.id}, '${produto.nome}', ${produto.preco})">
                            Comprar Agora
                        </button>
                    </div>
                `;
                container.innerHTML += produtoHTML;
            });
        }
        
        // Iniciar processo de compra
        function iniciarCompra(produtoId, produtoNome, produtoPreco) {
            document.getElementById('produto-id').value = produtoId;
            document.getElementById('produto-preco').value = produtoPreco;
            document.getElementById('produto-nome').value = produtoNome;
            
            document.getElementById('produtos-container').style.display = 'none';
            document.getElementById('form-pagamento').classList.add('ativo');
            
            // Inicializar formulário do Mercado Pago
            inicializarFormularioMP(produtoPreco);
        }
        
        // Voltar para produtos
        function voltarProdutos() {
            document.getElementById('form-pagamento').classList.remove('ativo');
            document.getElementById('produtos-container').style.display = 'block';
            
            // Limpar formulário
            document.getElementById('form-checkout').reset();
            document.getElementById('alert-container').innerHTML = '';
        }
        
        // Inicializar formulário do Mercado Pago
        function inicializarFormularioMP(valor) {
            cardForm = mp.cardForm({
                amount: valor.toString(),
                autoMount: true,
                form: {
                    id: "form-checkout",
                    cardholderName: {
                        id: "form-checkout__cardholderName",
                        placeholder: "Titular do cartão",
                    },
                    cardNumber: {
                        id: "form-checkout__cardNumber",
                        placeholder: "Número do cartão",
                    },
                    expirationDate: {
                        id: "form-checkout__expirationDate",
                        placeholder: "MM/YY",
                    },
                    securityCode: {
                        id: "form-checkout__securityCode",
                        placeholder: "Código de segurança",
                    },
                    installments: {
                        id: "form-checkout__installments",
                        placeholder: "Parcelas",
                    },
                    issuer: {
                        id: "form-checkout__issuer",
                        placeholder: "Banco emissor",
                    },
                },
                callbacks: {
                    onFormMounted: error => {
                        if (error) return console.warn("Form Mounted handling error: ", error);
                        console.log("Form mounted");
                    },
                    onSubmit: event => {
                        event.preventDefault();
                        processarPagamento();
                    },
                    onFetching: (resource) => {
                        console.log("Fetching resource: ", resource);
                        // Não mostrar loading aqui pois pode ser chamado várias vezes
                    }
                },
            });
        }
        
        // Processar pagamento
        async function processarPagamento() {
            try {
                mostrarLoading(true);
                
                const cardFormData = cardForm.getCardFormData();
                
                const dadosPagamento = {
                    // Dados do Mercado Pago
                    token: cardFormData.token,
                    issuer_id: cardFormData.issuerId,
                    payment_method_id: cardFormData.paymentMethodId,
                    transaction_amount: Number(cardFormData.amount),
                    installments: Number(cardFormData.installments),
                    
                    // Dados pessoais
                    nome: document.getElementById('nome').value,
                    email: document.getElementById('email').value,
                    telefone: document.getElementById('telefone').value,
                    cpf: document.getElementById('cpf').value,
                    produto_id: document.getElementById('produto-id').value,
                    produto_nome: document.getElementById('produto-nome').value,
                    
                    // Dados do pagador
                    cardholderName: cardFormData.cardholderName
                };
                
                console.log('Enviando dados:', dadosPagamento);
                
                const response = await fetch('processar_compra.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(dadosPagamento)
                });
                
                const resultado = await response.json();
                
                mostrarLoading(false);
                
                if (resultado.success) {
                    mostrarAlerta('✅ Pagamento aprovado! Acesso liberado com sucesso.', 'sucesso');
                    
                    // Limpar formulário
                    document.getElementById('form-checkout').reset();
                    
                    // Aguardar 3 segundos e redirecionar
                    setTimeout(() => {
                        alert('Verifique seu e-mail para acessar o curso!\n\nID da Venda: ' + resultado.data.venda_id);
                        voltarProdutos();
                    }, 3000);
                    
                } else {
                    mostrarAlerta('❌ Erro no pagamento: ' + resultado.message, 'erro');
                }
                
            } catch (error) {
                mostrarLoading(false);
                mostrarAlerta('❌ Erro inesperado. Tente novamente.', 'erro');
                console.error('Erro:', error);
            }
        }
        
        // Funções auxiliares
        function mostrarLoading(mostrar) {
            const loading = document.getElementById('loading');
            const botao = document.getElementById('btn-finalizar');
            
            if (mostrar) {
                loading.classList.add('ativo');
                botao.disabled = true;
                botao.textContent = 'Processando...';
            } else {
                loading.classList.remove('ativo');
                botao.disabled = false;
                botao.textContent = 'Finalizar Compra';
            }
        }
        
        function mostrarAlerta(mensagem, tipo) {
            const container = document.getElementById('alert-container');
            container.innerHTML = `
                <div class="alert ${tipo} ativo">
                    ${mensagem}
                </div>
            `;
            
            // Scroll para o alerta
            container.scrollIntoView({ behavior: 'smooth' });
            
            // Remover alerta após 8 segundos se for sucesso
            if (tipo === 'sucesso') {
                setTimeout(() => {
                    container.innerHTML = '';
                }, 8000);
            }
        }
        
        // Inicializar página
        document.addEventListener('DOMContentLoaded', function() {
            carregarProdutos();
        });
    </script>
</body>
</html>
