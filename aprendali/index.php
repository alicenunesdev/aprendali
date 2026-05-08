<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AprendAli - Transforme sua Carreira com Nossos Cursos</title>
    <meta name="description" content="Plataforma completa de preparação para concursos públicos com cursos, simulados e informações atualizadas">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- SDK do Mercado Pago v2 -->
    <script src="https://sdk.mercadopago.com/js/v2"></script>
    
    <style>
        /* ===== RESET E BASE ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #0a0e1a;
            color: #ffffff;
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        /* ===== EFEITO DE REDE 3D ===== */
        .network-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
            opacity: 0.4;
        }
        
        .network-line {
            position: absolute;
            background: linear-gradient(90deg, 
                transparent 0%, 
                rgba(59, 130, 246, 0.3) 20%, 
                rgba(99, 102, 241, 0.5) 50%, 
                rgba(59, 130, 246, 0.3) 80%, 
                transparent 100%);
            border-radius: 1px;
        }
        
        .network-line.horizontal {
            width: 100%;
            height: 1px;
        }
        
        .network-line.vertical {
            width: 1px;
            height: 100%;
        }
        
        .network-dot {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(99, 102, 241, 0.8);
            border-radius: 50%;
            box-shadow: 0 0 12px rgba(99, 102, 241, 0.6);
            animation: pulse 3s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { 
                opacity: 0.6; 
                transform: scale(1); 
            }
            50% { 
                opacity: 1; 
                transform: scale(1.5); 
            }
        }
        
        /* ===== HEADER ===== */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(10, 14, 26, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(99, 102, 241, 0.2);
            z-index: 1000;
            padding: 1rem 0;
            transition: all 0.3s ease;
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
        }
        
        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }
        
        .nav-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .nav-links a:hover {
            color: #6366f1;
            transform: translateY(-2px);
        }
        
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            transition: width 0.3s ease;
        }
        
        .nav-links a:hover::after {
            width: 100%;
        }
        
        .login-btn {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
            color: white;
        }
        
        /* ===== HERO SECTION ===== */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 120px 2rem 80px;
            position: relative;
            background: linear-gradient(135deg, #0a0e1a 0%, #1e1b4b 50%, #312e81 100%);
        }
        
        .hero-content {
            max-width: 1200px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            position: relative;
            z-index: 10;
        }
        
        .hero-text h1 {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #ffffff 0%, #a5b4fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-text p {
            font-size: 1.3rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 2rem;
            line-height: 1.7;
        }
        
        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .btn-primary, .btn-secondary {
            padding: 16px 32px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(99, 102, 241, 0.4);
            color: white;
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-3px);
            color: white;
        }
        
        /* ===== CARD PRINCIPAL ===== */
        .main-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 
                0 25px 50px -12px rgba(0, 0, 0, 0.4),
                0 8px 16px -8px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #1f2937;
        }
        
        .main-card h2 {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .main-card p {
            color: #6b7280;
            text-align: center;
            margin-bottom: 2rem;
        }
        
        /* ===== SEÇÕES ===== */
        .concursos-section, .cursos-section {
            padding: 80px 2rem;
            position: relative;
            z-index: 10;
        }
        
        .cursos-section {
            background: rgba(255, 255, 255, 0.02);
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #ffffff 0%, #a5b4fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .section-title p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.2rem;
        }
        
        /* ===== CONCURSOS ===== */
        .concursos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .concurso-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .concurso-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.3);
        }
        
        .concurso-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        }
        
        .concurso-orgao {
            font-size: 0.9rem;
            color: #a5b4fc;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .concurso-titulo {
            font-size: 1.3rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1rem;
            line-height: 1.3;
        }
        
        .concurso-info {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }
        
        .info-item i {
            color: #6366f1;
            width: 16px;
        }
        
        .concurso-status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }
        
        .status-aberto {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }
        
        .status-previsto {
            background: rgba(251, 191, 36, 0.2);
            color: #fbbf24;
            border: 1px solid rgba(251, 191, 36, 0.3);
        }
        
        .concurso-link {
            color: #6366f1;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .concurso-link:hover {
            color: #8b5cf6;
            transform: translateX(5px);
        }
        
        /* ===== CURSOS ===== */
        .cursos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .curso-card {
            background: rgba(255, 255, 255, 0.98);
            color: #1f2937;
            border-radius: 20px;
            padding: 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        
        .curso-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.3);
        }
        
        .curso-header {
            padding: 1.5rem;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .professor-badge {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .professor-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .professor-info {
            display: flex;
            flex-direction: column;
        }
        
        .professor-name {
            font-weight: 600;
            color: #1f2937;
            font-size: 0.9rem;
        }
        
        .professor-title {
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .curso-preco {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .curso-body {
            padding: 1.5rem;
            flex: 1;
        }
        
        .curso-titulo {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            color: #1f2937;
            line-height: 1.3;
        }
        
        .curso-descricao {
            color: #6b7280;
            margin-bottom: 1.5rem;
            line-height: 1.6;
            font-size: 0.9rem;
        }
        
        .curso-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .stat-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: #6b7280;
        }
        
        .stat-item i {
            color: #6366f1;
            width: 12px;
        }
        
        .curso-footer {
            padding: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }
        
        .btn-comprar {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 600;
            width: 100%;
            text-align: center;
            display: block;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
        }
        
        .btn-comprar:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
            color: white;
        }
        
        /* ===== ESTADOS DE LOADING ===== */
        .loading {
            text-align: center;
            padding: 3rem;
            color: rgba(255, 255, 255, 0.8);
        }
        
        .spinner {
            border: 4px solid rgba(255, 255, 255, 0.1);
            border-top: 4px solid #6366f1;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .no-courses {
            text-align: center;
            padding: 4rem 2rem;
            color: rgba(255, 255, 255, 0.8);
            grid-column: 1 / -1;
        }
        
        .no-courses i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #6366f1;
        }
        
        .no-courses h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: white;
        }
        
        .error-message {
            text-align: center;
            padding: 2rem;
            color: #ef4444;
            grid-column: 1 / -1;
        }
        
        .error-message button {
            background: #6366f1;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            margin-left: 1rem;
            transition: all 0.3s ease;
        }
        
        .error-message button:hover {
            background: #4f46e5;
        }
        
        /* ===== MODAL DE COMPRA ===== */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(12px);
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
            animation: modalFadeIn 0.3s ease-out;
        }
        
        .modal.ativo {
            display: flex;
        }
        
        @keyframes modalFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .modal-content {
            background: white;
            border-radius: 24px;
            padding: 0;
            max-width: 600px;
            width: 95%;
            max-height: 90vh;
            overflow-y: auto;
            color: #333;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: modalSlideUp 0.4s ease-out;
        }
        
        @keyframes modalSlideUp {
            from {
                opacity: 0;
                transform: translateY(60px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        .modal-header {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            padding: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 24px 24px 0 0;
        }
        
        .modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .btn-close {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 8px 12px;
            border-radius: 50%;
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-close:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }
        
        .modal-body {
            padding: 2rem;
        }
        
        .dados-curso {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border: 1px solid #e5e7eb;
        }
        
        /* ===== FORMULÁRIO ===== */
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #374151;
        }
        
        .form-group input, .form-group select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        /* ===== MÉTODOS DE PAGAMENTO ===== */
        .payment-methods {
            margin: 2rem 0;
        }
        
        .payment-method-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #374151;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .payment-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .payment-option {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            position: relative;
        }
        
        .payment-option:hover {
            border-color: #6366f1;
            transform: translateY(-2px);
        }
        
        .payment-option.selected {
            border-color: #6366f1;
            background: linear-gradient(135deg, #f0f4ff 0%, #e0e7ff 100%);
        }
        
        .payment-option input[type="radio"] {
            display: none;
        }
        
        .payment-option .payment-icon {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: #6366f1;
        }
        
        .payment-option .payment-name {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.25rem;
        }
        
        .payment-option .payment-desc {
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .payment-option .payment-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #10b981;
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        
        /* ===== CAMPOS DO CARTÃO ===== */
        .card-form {
            display: none;
        }
        
        .card-form.active {
            display: block;
        }
        
        .mp-field {
            margin-bottom: 1.5rem;
        }
        
        .mp-field .container {
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px 16px;
            min-height: 48px;
            background: white;
            transition: all 0.3s ease;
        }
        
        .mp-field .container:focus-within {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        
        /* ===== PIX ===== */
        .pix-form {
            display: none;
        }
        
        .pix-form.active {
            display: block;
        }
        
        .pix-info {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            border: 1px solid #10b981;
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .pix-icon {
            font-size: 3rem;
            color: #10b981;
            margin-bottom: 1rem;
        }
        
        .pix-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #065f46;
            margin-bottom: 0.5rem;
        }
        
        .pix-desc {
            color: #047857;
            font-size: 0.9rem;
        }
        
        .pix-result {
            display: none;
            text-align: center;
            padding: 2rem;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }
        
        .pix-result.active {
            display: block;
        }
        
        .qr-code-container {
            margin: 2rem 0;
        }
        
        .qr-code {
            max-width: 200px;
            height: auto;
            border: 4px solid #10b981;
            border-radius: 12px;
        }
        
        .pix-code {
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
            font-family: monospace;
            font-size: 0.8rem;
            word-break: break-all;
            color: #374151;
        }
        
        .copy-button {
            background: #10b981;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .copy-button:hover {
            background: #059669;
        }
        
        /* ===== BOTÕES ===== */
        .btn-finalizar {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 16px 32px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            width: 100%;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-finalizar:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }
        
        .btn-finalizar:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        
        .loading-compra {
            display: none;
            text-align: center;
            padding: 2rem;
        }
        
        .loading-compra.ativo {
            display: block;
        }
        
        .loading-compra .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #6366f1;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }
        
        /* ===== FOOTER ===== */
        .footer {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: white;
            padding: 3rem 0 1rem;
            text-align: center;
            position: relative;
            z-index: 10;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-links a:hover {
            color: #6366f1;
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 2rem;
            color: rgba(255, 255, 255, 0.7);
        }
        
        /* ===== RESPONSIVIDADE ===== */
        @media (max-width: 768px) {
            .hero-content {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 2rem;
            }
            
            .hero-text h1 {
                font-size: 2.5rem;
            }
            
            .nav-links {
                display: none;
            }
            
            .hero-buttons {
                justify-content: center;
            }
            
            .curso-stats {
                grid-template-columns: 1fr;
            }
            
            .footer-links {
                flex-direction: column;
                gap: 1rem;
            }
            
            .concursos-grid {
                grid-template-columns: 1fr;
            }
            
            .modal-content {
                width: 98%;
                margin: 10px auto;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .payment-options {
                grid-template-columns: 1fr;
            }
        }
        
        /* ===== ANIMAÇÕES ===== */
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
        
        .curso-card, .concurso-card {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body>
    <!-- Efeito de rede 3D -->
    <div class="network-bg"></div>
    
    <!-- Header -->
    <header class="header">
        <nav class="nav-container">
            <a href="#" class="logo">AprendAli</a>
            <ul class="nav-links">
                <li><a href="#home">Início</a></li>
                <li><a href="#concursos">Concursos</a></li>
                <li><a href="#cursos">Cursos</a></li>
                <li><a href="cursos-gratuitos.php">Cursos Gratuitos</a></li>
                <li><a href="#sobre">Sobre</a></li>
            </ul>
            <a href="inicio.html" class="login-btn">
                <i class="fas fa-user"></i> Entrar
            </a>
        </nav>
    </header>
    
    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <div class="hero-text">
                <h1>Transforme sua Carreira com o AprendAli</h1>
                <p>A plataforma mais completa para sua aprovação em concursos públicos. Cursos atualizados, simulados práticos e informações em tempo real sobre editais abertos.</p>
                <div class="hero-buttons">
                    <a href="#cursos" class="btn-primary">
                        <i class="fas fa-rocket"></i> Começar Agora
                    </a>
                    <a href="#concursos" class="btn-secondary">
                        <i class="fas fa-search"></i> Ver Concursos
                    </a>
                </div>
            </div>
            <div class="main-card">
                <h2>Concursos em Destaque</h2>
                <p>Confira os últimos editais publicados e não perca nenhuma oportunidade</p>
                <div id="concursosDestaque">
                    <div class="loading">
                        <div class="spinner"></div>
                        <p>Carregando concursos...</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Seção de Concursos -->
    <section class="concursos-section" id="concursos">
        <div class="section-title">
            <h2>Concursos Abertos</h2>
            <p>Informações atualizadas dos principais concursos públicos do Brasil</p>
        </div>
        <div class="concursos-grid" id="concursosList">
            <!-- Concursos serão carregados aqui -->
        </div>
    </section>
    
    <!-- Seção de Cursos -->
    <section class="cursos-section" id="cursos">
        <div class="section-title">
            <h2>Nossos Cursos</h2>
            <p>Preparação completa com os melhores professores do mercado</p>
        </div>
        
        <!-- Loading state -->
        <div id="cursosLoading" class="loading">
            <div class="spinner"></div>
            <p>Carregando cursos disponíveis...</p>
        </div>
        
        <!-- Error state -->
        <div id="cursosError" class="error-message" style="display: none;">
            <p>Erro ao carregar cursos. <button onclick="carregarCursos()">Tentar novamente</button></p>
        </div>
        
        <!-- Cursos grid -->
        <div class="cursos-grid" id="cursosList">
            <!-- Cursos serão carregados aqui -->
        </div>
    </section>
    
    <!-- Modal de Compra -->
    <div class="modal" id="modalCompra">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">
                    <i class="fas fa-shopping-cart"></i>
                    Finalizar Compra
                </h2>
                <button class="btn-close" onclick="fecharModal()">×</button>
            </div>
            
            <div class="modal-body">
                <div id="dadosCurso" class="dados-curso">
                    <!-- Dados do curso selecionado -->
                </div>
                
                <form id="formCompra">
                    <!-- Dados Pessoais -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nome Completo *</label>
                            <input type="text" id="nomeCompleto" name="nome" required placeholder="Seu nome completo">
                        </div>
                        <div class="form-group">
                            <label>E-mail *</label>
                            <input type="email" id="emailComprador" name="email" required placeholder="seu@email.com">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Telefone</label>
                            <input type="tel" id="telefoneComprador" name="telefone" placeholder="(11) 99999-9999">
                        </div>
                        <div class="form-group">
                            <label>CPF *</label>
                            <input type="text" id="cpfComprador" name="cpf" required placeholder="000.000.000-00">
                        </div>
                    </div>

                    <!-- ===== CAMPOS OCULTOS OBRIGATÓRIOS PARA MERCADO PAGO v2 ===== -->
                    <input type="hidden" id="form-checkout__identificationType" value="CPF">
                    <input type="hidden" id="form-checkout__identificationNumber" name="identificationNumber">

                    <!-- Métodos de Pagamento -->
                    <div class="payment-methods">
                        <div class="payment-method-title">
                            <i class="fas fa-credit-card"></i>
                            Escolha a forma de pagamento
                        </div>
                        
                        <div class="payment-options">
                            <div class="payment-option selected" data-method="card">
                                <input type="radio" name="payment_method" value="card" id="card" checked>
                                <label for="card">
                                    <div class="payment-icon">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <div class="payment-name">Cartão de Crédito</div>
                                    <div class="payment-desc">Parcelamento disponível</div>
                                </label>
                            </div>
                            
                            <div class="payment-option" data-method="pix">
                                <input type="radio" name="payment_method" value="pix" id="pix">
                                <label for="pix">
                                    <div class="payment-icon">
                                        <i class="fas fa-qrcode"></i>
                                    </div>
                                    <div class="payment-name">PIX</div>
                                    <div class="payment-desc">Aprovação imediata</div>
                                    <div class="payment-badge">5% OFF</div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Formulário do Cartão -->
                    <div class="card-form active" id="cardForm">
                        <h3 style="margin: 1rem 0; color: #374151; font-weight: 700;">
                            <i class="fas fa-credit-card" style="color: #6366f1; margin-right: 8px;"></i>
                            Dados do Cartão
                        </h3>
                        
                        <div class="mp-field">
                            <label>Número do Cartão *</label>
                            <div id="form-checkout__cardNumber" class="container"></div>
                        </div>
                        
                        <div class="form-row">
                            <div class="mp-field">
                                <label>Validade *</label>
                                <div id="form-checkout__expirationDate" class="container"></div>
                            </div>
                            <div class="mp-field">
                                <label>CVV *</label>
                                <div id="form-checkout__securityCode" class="container"></div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Nome no Cartão *</label>
                            <input type="text" id="form-checkout__cardholderName" required placeholder="Nome exatamente como está no cartão">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Banco Emissor</label>
                                <select id="form-checkout__issuer">
                                    <option value="">Selecione o banco</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Parcelas</label>
                                <select id="form-checkout__installments">
                                    <option value="">Selecione as parcelas</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Formulário do PIX -->
                    <div class="pix-form" id="pixForm">
                        <div class="pix-info">
                            <div class="pix-icon">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <div class="pix-title">Pagamento via PIX</div>
                            <div class="pix-desc">
                                Pague com 5% de desconto usando PIX.<br>
                                Aprovação imediata após o pagamento.
                            </div>
                        </div>
                        
                        <div class="pix-result" id="pixResult">
                            <h4 style="color: #10b981; margin-bottom: 1rem;">
                                <i class="fas fa-qrcode"></i> PIX Gerado com Sucesso!
                            </h4>
                            
                            <div class="qr-code-container">
                                <img id="qrCodeImage" class="qr-code" alt="QR Code PIX">
                            </div>
                            
                            <p style="margin-bottom: 1rem; color: #6b7280;">
                                <strong>Ou copie e cole o código PIX:</strong>
                            </p>
                            
                            <div class="pix-code" id="pixCode">
                                <!-- Código PIX será inserido aqui -->
                            </div>
                            
                            <button type="button" class="copy-button" onclick="copiarPixCode()">
                                <i class="fas fa-copy"></i> Copiar Código PIX
                            </button>
                            
                            <div style="margin-top: 2rem; padding: 1rem; background: #fef3c7; border-radius: 8px; border: 1px solid #f59e0b;">
                                <p style="color: #92400e; font-size: 0.9rem;">
                                    <i class="fas fa-info-circle"></i>
                                    <strong>Importante:</strong> Após realizar o pagamento via PIX, 
                                    seu acesso será liberado automaticamente em até 2 minutos.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Campos ocultos -->
                    <input type="hidden" id="cursoId" name="curso_id">
                    <input type="hidden" id="cursoNome" name="curso_nome">
                    <input type="hidden" id="cursoPreco" name="curso_preco">
                    
                    <!-- Loading -->
                    <div class="loading-compra" id="loadingCompra">
                        <div class="spinner"></div>
                        <h4 style="color: #6366f1; margin-bottom: 0.5rem;">Processando pagamento...</h4>
                        <p style="color: #6b7280;">Aguarde enquanto confirmamos sua compra</p>
                    </div>
                    
                    <!-- Botão finalizar -->
                    <button type="submit" class="btn-finalizar" id="btnFinalizar">
                        <i class="fas fa-lock"></i>
                        Finalizar Compra Segura
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-links">
                <a href="#sobre">Sobre</a>
                <a href="#contato">Contato</a>
                <a href="#privacidade">Privacidade</a>
                <a href="#termos">Termos</a>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 AprendAli. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <script>
        // ===== CONFIGURAÇÕES GLOBAIS =====
        const MP_PUBLIC_KEY = 'TEST-003aae53-de01-4cd0-9118-b15e52effd66'; // Substitua pela sua chave real
        let mp = null;
        let cardForm = null;
        let isInitialized = false;
        let cursoSelecionado = {};
        let selectedPaymentMethod = 'card';
        let formSubmitting = false;

        // ===== DADOS SIMULADOS DE CURSOS =====
        const cursosSimulados = [
            {
                id: 1,
                nome: 'Curso Preparatório IDECAN',
                descricao: 'Preparação completa para concursos IDECAN com teoria e exercícios.',
                professor_nome: 'Prof. João Silva',
                preco: 197.90,
                carga_horaria: 120,
                total_materias: 15,
                total_alunos: 450,
                total_simulados: 8
            },
            {
                id: 2,
                nome: 'Matemática para Concursos',
                descricao: 'Matemática básica e avançada para concursos públicos.',
                professor_nome: 'Prof. Maria Santos',
                preco: 97.50,
                carga_horaria: 80,
                total_materias: 10,
                total_alunos: 320,
                total_simulados: 5
            },
            {
                id: 3,
                nome: 'Português para Concursos',
                descricao: 'Gramática completa e interpretação de textos.',
                professor_nome: 'Prof. Ana Costa',
                preco: 127.90,
                carga_horaria: 100,
                total_materias: 12,
                total_alunos: 280,
                total_simulados: 6
            }
        ];

        // ===== DADOS SIMULADOS DE CONCURSOS =====
        const concursosExemplo = [
            {
                orgao: "Tribunal Regional Federal",
                titulo: "TRF 1ª Região - Analista Judiciário",
                vagas: 120,
                salario: "R$ 8.500,00",
                inscricoes: "15/08/2025",
                status: "aberto",
                link: "https://exemplo.com/trf1"
            },
            {
                orgao: "Ministério da Fazenda",
                titulo: "Auditor Fiscal da Receita Federal",
                vagas: 230,
                salario: "R$ 21.000,00",
                inscricoes: "22/08/2025",
                status: "aberto",
                link: "https://exemplo.com/receita"
            },
            {
                orgao: "Polícia Federal",
                titulo: "Agente de Polícia Federal",
                vagas: 500,
                salario: "R$ 12.500,00",
                inscricoes: "30/08/2025",
                status: "previsto",
                link: "https://exemplo.com/pf"
            }
        ];

        // ===== INICIALIZAÇÃO DO MERCADO PAGO =====
        function initMercadoPago() {
            if (isInitialized || !window.MercadoPago) {
                return false;
            }
            
            try {
                mp = new MercadoPago(MP_PUBLIC_KEY);
                isInitialized = true;
                console.log('✅ Mercado Pago inicializado com sucesso');
                return true;
            } catch (error) {
                console.error('❌ Erro ao inicializar Mercado Pago:', error);
                return false;
            }
        }

        // ===== EFEITO VISUAL DE REDE 3D =====
        function createNetworkEffect() {
            const container = document.querySelector('.network-bg');
            if (!container) return;
            
            container.innerHTML = '';
            
            const spacing = 60;
            const rows = Math.ceil(window.innerHeight / spacing);
            const cols = Math.ceil(window.innerWidth / spacing);
            
            // Criar linhas horizontais
            for (let i = 0; i < rows; i++) {
                const line = document.createElement('div');
                line.className = 'network-line horizontal';
                line.style.top = (i * spacing) + 'px';
                line.style.opacity = Math.random() * 0.3 + 0.1;
                container.appendChild(line);
            }
            
            // Criar linhas verticais
            for (let i = 0; i < cols; i++) {
                const line = document.createElement('div');
                line.className = 'network-line vertical';
                line.style.left = (i * spacing) + 'px';
                line.style.opacity = Math.random() * 0.3 + 0.1;
                container.appendChild(line);
            }
            
            // Criar pontos de interseção
            for (let i = 0; i < rows; i++) {
                for (let j = 0; j < cols; j++) {
                    if (Math.random() > 0.85) {
                        const dot = document.createElement('div');
                        dot.className = 'network-dot';
                        dot.style.left = (j * spacing - 2) + 'px';
                        dot.style.top = (i * spacing - 2) + 'px';
                        dot.style.animationDelay = Math.random() * 3 + 's';
                        container.appendChild(dot);
                    }
                }
            }
        }

        // ===== CARREGAR CONCURSOS =====
        function carregarConcursos() {
            const container = document.getElementById('concursosList');
            const destaque = document.getElementById('concursosDestaque');
            
            if (!container || !destaque) return;
            
            setTimeout(() => {
                container.innerHTML = '';
                
                concursosExemplo.forEach(concurso => {
                    const card = `
                        <div class="concurso-card">
                            <div class="concurso-orgao">${concurso.orgao}</div>
                            <h3 class="concurso-titulo">${concurso.titulo}</h3>
                            <div class="concurso-status status-${concurso.status}">
                                ${concurso.status === 'aberto' ? 'Inscrições Abertas' : 'Edital Previsto'}
                            </div>
                            <div class="concurso-info">
                                <div class="info-item">
                                    <i class="fas fa-users"></i>
                                    <span>${concurso.vagas} vagas</span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-dollar-sign"></i>
                                    <span>${concurso.salario}</span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-calendar"></i>
                                    <span>Até ${concurso.inscricoes}</span>
                                </div>
                            </div>
                            <a href="${concurso.link}" class="concurso-link" target="_blank">
                                Ver Edital <i class="fas fa-external-link-alt"></i>
                            </a>
                        </div>
                    `;
                    container.innerHTML += card;
                });
                
                const destaqueHtml = concursosExemplo.slice(0, 2).map(concurso => `
                    <div style="margin-bottom: 1rem; padding: 1rem; background: rgba(99, 102, 241, 0.1); border-radius: 10px; border-left: 4px solid #6366f1;">
                        <strong style="color: #6366f1;">${concurso.orgao}</strong><br>
                        <small style="color: #6b7280;">${concurso.titulo}</small><br>
                        <span style="color: #22c55e; font-weight: 600;">${concurso.vagas} vagas • ${concurso.salario}</span>
                    </div>
                `).join('');
                
                destaque.innerHTML = destaqueHtml;
            }, 1000);
        }

        // ===== CARREGAMENTO DE CURSOS =====
        async function carregarCursos() {
            const container = document.getElementById('cursosList');
            const loading = document.getElementById('cursosLoading');
            const error = document.getElementById('cursosError');
            
            if (!container || !loading || !error) return;
            
            try {
                loading.style.display = 'block';
                error.style.display = 'none';
                container.innerHTML = '';
                
                let cursosData = [];
                
                // Tentar carregar da API real
                try {
                    const response = await fetch('api/cursos_venda.php');
                    if (response.ok) {
                        const result = await response.json();
                        if (result.success && result.data) {
                            cursosData = result.data;
                        }
                    }
                } catch (apiError) {
                    console.log('🔄 API não disponível, usando dados simulados');
                }
                
                // Usar dados simulados se API não funcionar
                if (cursosData.length === 0) {
                    cursosData = cursosSimulados;
                }
                
                // Simular delay de carregamento
                setTimeout(() => {
                    loading.style.display = 'none';
                    
                    if (cursosData.length === 0) {
                        container.innerHTML = `
                            <div class="no-courses">
                                <i class="fas fa-graduation-cap"></i>
                                <h3>Nenhum curso disponível</h3>
                                <p>Novos cursos serão adicionados em breve!</p>
                            </div>
                        `;
                        return;
                    }
                    
                    cursosData.forEach((curso) => {
                        if (curso && curso.nome) {
                            const card = createCourseCard(curso);
                            if (card) {
                                container.innerHTML += card;
                            }
                        }
                    });
                }, 1500);
                
            } catch (err) {
                console.error('❌ Erro ao carregar cursos:', err);
                loading.style.display = 'none';
                error.style.display = 'block';
                error.innerHTML = `
                    <p>Erro ao carregar cursos: ${err.message}</p>
                    <button onclick="carregarCursos()">Tentar novamente</button>
                `;
            }
        }

        // ===== CRIAÇÃO DE CARD DE CURSO =====
        function createCourseCard(curso) {
            if (!curso || !curso.nome) {
                return '';
            }
            
            const professorInitial = (curso.professor_nome || 'P').charAt(0).toUpperCase();
            const preco = parseFloat(curso.preco || 0).toFixed(2).replace('.', ',');
            
            return `
                <div class="curso-card" data-curso-id="${curso.id}">
                    <div class="curso-header">
                        <div class="professor-badge">
                            <div class="professor-avatar">
                                ${professorInitial}
                            </div>
                            <div class="professor-info">
                                <span class="professor-name">${curso.professor_nome || 'Professor'}</span>
                                <span class="professor-title">Professor Especialista</span>
                            </div>
                        </div>
                        <div class="curso-preco">R$ ${preco}</div>
                    </div>
                    
                    <div class="curso-body">
                        <h3 class="curso-titulo">${curso.nome}</h3>
                        <p class="curso-descricao">${curso.descricao || 'Sem descrição disponível'}</p>
                        
                        <div class="curso-stats">
                            <div class="stat-item">
                                <i class="fas fa-book"></i>
                                <span>${curso.total_materias || 0} matérias</span>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-clock"></i>
                                <span>${curso.carga_horaria || 0}h</span>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-users"></i>
                                <span>${curso.total_alunos || 0} alunos</span>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-file-alt"></i>
                                <span>${curso.total_simulados || 0} simulados</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="curso-footer">
                        <button class="btn-comprar" onclick="abrirModalCompra('${curso.id}', '${curso.nome.replace(/'/g, "\\'")}', '${curso.descricao ? curso.descricao.replace(/'/g, "\\'") : ''}', '${curso.professor_nome ? curso.professor_nome.replace(/'/g, "\\'") : 'Professor'}', ${curso.preco})">
                            <i class="fas fa-shopping-cart"></i> Comprar Agora
                        </button>
                    </div>
                </div>
            `;
        }

        // ===== MODAL DE COMPRA =====
        function abrirModalCompra(cursoId, cursoNome, cursoDescricao, professorNome, cursoPreco) {
            console.log('🚀 Abrindo modal de compra para:', cursoNome);
            
            cursoSelecionado = {
                id: cursoId,
                nome: cursoNome,
                descricao: cursoDescricao,
                professor: professorNome,
                preco: parseFloat(cursoPreco)
            };
            
            document.getElementById('cursoId').value = cursoId;
            document.getElementById('cursoNome').value = cursoNome;
            document.getElementById('cursoPreco').value = cursoPreco;
            
            const valorOriginal = parseFloat(cursoPreco);
            const valorComDesconto = valorOriginal * 0.95;
            
            document.getElementById('dadosCurso').innerHTML = `
                <h4 style="color: #6366f1; margin-bottom: 0.5rem; font-weight: 700;">
                    <i class="fas fa-graduation-cap" style="margin-right: 8px;"></i>
                    ${cursoNome}
                </h4>
                <p style="color: #6b7280; margin-bottom: 0.5rem;">${cursoDescricao}</p>
                <p style="color: #374151; margin-bottom: 1rem;">
                    <i class="fas fa-chalkboard-teacher" style="color: #6366f1; margin-right: 8px;"></i>
                    ${professorNome}
                </p>
                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #e5e7eb;">
                    <div>
                        <span style="color: #6b7280; font-weight: 500;">Cartão:</span>
                        <span style="font-size: 1.2rem; font-weight: 700; color: #374151; margin-left: 8px;">R$ ${valorOriginal.toFixed(2).replace('.', ',')}</span>
                    </div>
                    <div>
                        <span style="color: #10b981; font-weight: 500;">PIX (5% OFF):</span>
                        <span style="font-size: 1.5rem; font-weight: 800; color: #10b981; margin-left: 8px;">R$ ${valorComDesconto.toFixed(2).replace('.', ',')}</span>
                    </div>
                </div>
            `;
            
            document.getElementById('modalCompra').classList.add('ativo');
            document.body.style.overflow = 'hidden';
            
            formSubmitting = false;
            selectedPaymentMethod = 'card';
            updatePaymentMethod();
            
            setTimeout(() => {
                if (isInitialized) {
                    initCardForm();
                } else {
                    console.log('⚠️ MP não inicializado, tentando inicializar...');
                    if (initMercadoPago()) {
                        setTimeout(() => initCardForm(), 500);
                    } else {
                        alert('Erro ao inicializar sistema de pagamento. Recarregue a página.');
                    }
                }
            }, 1000);
        }

        // ===== FECHAR MODAL =====
        function fecharModal() {
            console.log('🚪 Fechando modal de compra');
            
            document.getElementById('modalCompra').classList.remove('ativo');
            document.body.style.overflow = 'auto';
            document.getElementById('formCompra').reset();
            document.getElementById('loadingCompra').classList.remove('ativo');
            document.getElementById('pixResult').classList.remove('active');
            
            formSubmitting = false;
            selectedPaymentMethod = 'card';
            
            document.querySelector('.payment-option[data-method="card"]').classList.add('selected');
            document.querySelector('.payment-option[data-method="pix"]').classList.remove('selected');
            document.getElementById('card').checked = true;
            updatePaymentMethod();
            
            if (cardForm) {
                cardForm = null;
            }
        }

        // ===== ATUALIZAR MÉTODO DE PAGAMENTO =====
        function updatePaymentMethod() {
            const cardForm = document.getElementById('cardForm');
            const pixForm = document.getElementById('pixForm');
            const btnText = document.querySelector('#btnFinalizar');
            
            if (selectedPaymentMethod === 'card') {
                cardForm.classList.add('active');
                pixForm.classList.remove('active');
                btnText.innerHTML = '<i class="fas fa-credit-card"></i> Finalizar Compra no Cartão';
            } else {
                cardForm.classList.remove('active');
                pixForm.classList.add('active');
                btnText.innerHTML = '<i class="fas fa-qrcode"></i> Gerar PIX e Finalizar';
            }
        }

        // ===== INICIALIZAR FORMULÁRIO DO CARTÃO (CORRIGIDO PARA v2) =====
        function initCardForm() {
            if (!mp || cardForm || selectedPaymentMethod !== 'card') {
                console.log('⚠️ Condições não atendidas para inicializar cardForm');
                return;
            }
            
            try {
                console.log('🔄 Inicializando CardForm v2...');
                
                // ===== CORREÇÃO PRINCIPAL: Preencher CPF antes de criar cardForm =====
                const cpfValue = document.getElementById('cpfComprador').value.replace(/\D/g, '');
                if (cpfValue) {
                    document.getElementById('form-checkout__identificationNumber').value = cpfValue;
                }
                
                cardForm = mp.cardForm({
                    amount: cursoSelecionado.preco.toString(),
                    autoMount: true,
                    form: {
                        id: "formCompra",
                        cardholderName: {
                            id: "form-checkout__cardholderName",
                            placeholder: "Nome exatamente como está no cartão",
                        },
                        cardNumber: {
                            id: "form-checkout__cardNumber",
                            placeholder: "1234 5678 9012 3456",
                        },
                        expirationDate: {
                            id: "form-checkout__expirationDate",
                            placeholder: "MM/AA",
                        },
                        securityCode: {
                            id: "form-checkout__securityCode",
                            placeholder: "123",
                        },
                        installments: {
                            id: "form-checkout__installments",
                            placeholder: "Parcelas",
                        },
                        issuer: {
                            id: "form-checkout__issuer",
                            placeholder: "Banco emissor",
                        },
                        // ===== CAMPOS DE IDENTIFICAÇÃO OBRIGATÓRIOS =====
                        identificationType: {
                            id: "form-checkout__identificationType",
                        },
                        identificationNumber: {
                            id: "form-checkout__identificationNumber",
                            placeholder: "CPF",
                        }
                    },
                    callbacks: {
                        onFormMounted: error => {
                            if (error) {
                                console.warn("⚠️ Erro ao montar formulário:", error);
                                return;
                            }
                            console.log("✅ CardForm v2 montado com sucesso");
                        },
                        onSubmit: event => {
                            event.preventDefault();
                            if (!formSubmitting) {
                                processarCompra();
                            }
                        },
                        onFetching: (resource) => {
                            console.log("🔄 Buscando recurso:", resource);
                        },
                        onCardTokenReceived: (error, token) => {
                            if (error) {
                                console.error("❌ Erro ao receber token:", error);
                            } else {
                                console.log("✅ Token recebido:", token);
                            }
                        },
                        onError: (error) => {
                            console.error("❌ Erro no CardForm:", error);
                            alert('Erro no formulário de pagamento. Verifique os dados e tente novamente.');
                        }
                    }
                });
                
                console.log('✅ CardForm v2 inicializado com sucesso');
                
            } catch (error) {
                console.error('❌ Erro ao inicializar CardForm:', error);
                alert('Erro ao carregar formulário de pagamento. Recarregue a página e tente novamente.');
            }
        }

        // ===== PROCESSAR COMPRA (CORRIGIDA PARA v2) =====
        async function processarCompra() {
            if (formSubmitting) {
                console.log('⚠️ Formulário já está sendo enviado...');
                return;
            }

            try {
                formSubmitting = true;
                document.getElementById('loadingCompra').classList.add('ativo');
                document.getElementById('btnFinalizar').disabled = true;
                
                console.log('🔄 Iniciando processamento da compra...');
                
                const formData = new FormData(document.getElementById('formCompra'));
                const nome = formData.get('nome')?.trim();
                const email = formData.get('email')?.trim();
                const cpf = formData.get('cpf')?.trim();
                const telefone = formData.get('telefone')?.trim() || '';
                
                console.log('📋 Dados básicos coletados:', {
                    nome: nome ? 'OK' : 'VAZIO',
                    email: email ? 'OK' : 'VAZIO',
                    cpf: cpf ? 'OK' : 'VAZIO',
                    metodo: selectedPaymentMethod
                });
                
                // Validações básicas
                if (!nome) throw new Error('Nome completo é obrigatório');
                if (!email) throw new Error('E-mail é obrigatório');
                if (!cpf) throw new Error('CPF é obrigatório');
                
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    throw new Error('E-mail deve ter um formato válido');
                }
                
                const cpfLimpo = cpf.replace(/\D/g, '');
                if (cpfLimpo.length !== 11) {
                    throw new Error('CPF deve ter 11 dígitos');
                }
                
                console.log('✅ Validações básicas OK');
                
                let dadosCompra = {
                    nome: nome,
                    email: email,
                    telefone: telefone,
                    cpf: cpfLimpo,
                    curso_id: cursoSelecionado.id,
                    curso_nome: cursoSelecionado.nome,
                    payment_method: selectedPaymentMethod
                };
                
                if (selectedPaymentMethod === 'card') {
                    if (!cardForm) {
                        throw new Error('Formulário de cartão não inicializado. Recarregue a página.');
                    }
                    
                    const cardholderName = document.getElementById('form-checkout__cardholderName').value?.trim();
                    if (!cardholderName) {
                        throw new Error('Nome no cartão é obrigatório');
                    }
                    
                    // ===== CORREÇÃO PRINCIPAL: ATUALIZAR CPF ANTES DE OBTER TOKEN =====
                    console.log('🔄 Atualizando CPF no campo de identificação...');
                    document.getElementById('form-checkout__identificationNumber').value = cpfLimpo;
                    document.getElementById('form-checkout__identificationType').value = 'CPF';
                    
                    // Pequena pausa para garantir que os campos foram atualizados
                    await new Promise(resolve => setTimeout(resolve, 100));
                    
                    console.log('🔄 Obtendo dados do cartão...');
                    
                    let cardFormData;
                    try {
                        cardFormData = cardForm.getCardFormData();
                        console.log('✅ Dados do cartão obtidos:', {
                            hasToken: !!cardFormData.token,
                            paymentMethodId: cardFormData.paymentMethodId,
                            issuerId: cardFormData.issuerId,
                            installments: cardFormData.installments
                        });
                    } catch (tokenError) {
                        console.error('❌ Erro ao obter dados do cartão:', tokenError);
                        throw new Error('Erro ao processar dados do cartão. Verifique se todos os campos estão preenchidos corretamente.');
                    }
                    
                    if (!cardFormData.token) {
                        throw new Error('Token do cartão não foi gerado. Verifique os dados do cartão.');
                    }
                    
                    dadosCompra = {
                        ...dadosCompra,
                        token: cardFormData.token,
                        issuer_id: cardFormData.issuerId,
                        payment_method_id: cardFormData.paymentMethodId,
                        transaction_amount: cursoSelecionado.preco,
                        installments: Number(cardFormData.installments || 1),
                        cardholderName: cardholderName
                    };
                    
                } else {
                    // PIX
                    dadosCompra = {
                        ...dadosCompra,
                        payment_method_id: 'pix',
                        transaction_amount: cursoSelecionado.preco * 0.95
                    };
                }
                
                console.log('📤 Enviando dados para processamento...');
                
                const response = await fetch('processar_pagamento.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(dadosCompra)
                });
                
                if (!response.ok) {
                    throw new Error(`Erro HTTP: ${response.status}`);
                }
                
                const result = await response.json();
                console.log('📥 Resposta do servidor:', result);
                
                if (result.success) {
                    if (selectedPaymentMethod === 'pix') {
                        mostrarPixGerado(result.data);
                    } else {
                        alert(`✅ PAGAMENTO APROVADO!\n\n🎉 Parabéns! Sua compra foi realizada com sucesso!\n\n📋 Detalhes:\n• Curso: ${result.data.curso_nome}\n• Valor: R$ ${result.data.valor_pago.toFixed(2).replace('.', ',')}\n• ID da Venda: ${result.data.venda_id}\n\n📧 Você receberá um e-mail com as instruções de acesso.\n🚀 Seu acesso ao curso já foi liberado!`);
                        fecharModal();
                    }
                } else {
                    throw new Error(result.message || 'Erro desconhecido no processamento');
                }
                
            } catch (error) {
                console.error('❌ Erro no processamento da compra:', error);
                alert(`❌ ERRO NO PAGAMENTO\n\n${error.message}\n\nVerifique os dados e tente novamente.`);
                
            } finally {
                formSubmitting = false;
                document.getElementById('loadingCompra').classList.remove('ativo');
                document.getElementById('btnFinalizar').disabled = false;
            }
        }

        // ===== MOSTRAR PIX GERADO =====
        function mostrarPixGerado(data) {
            const pixResult = document.getElementById('pixResult');
            const qrCodeImage = document.getElementById('qrCodeImage');
            const pixCode = document.getElementById('pixCode');
            
            if (data.qr_code_base64) {
                qrCodeImage.src = `data:image/png;base64,${data.qr_code_base64}`;
            }
            
            if (data.qr_code) {
                pixCode.textContent = data.qr_code;
            }
            
            document.getElementById('loadingCompra').classList.remove('ativo');
            pixResult.classList.add('active');
            document.getElementById('btnFinalizar').style.display = 'none';
            
            if (data.payment_id) {
                verificarStatusPagamento(data.payment_id);
            }
        }

        // ===== COPIAR CÓDIGO PIX =====
        function copiarPixCode() {
            const pixCode = document.getElementById('pixCode');
            const code = pixCode.textContent;
            
            if (navigator.clipboard) {
                navigator.clipboard.writeText(code).then(() => {
                    alert('✅ Código PIX copiado com sucesso!');
                });
            } else {
                const textArea = document.createElement('textarea');
                textArea.value = code;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                alert('✅ Código PIX copiado com sucesso!');
            }
        }

        // ===== VERIFICAR STATUS DO PAGAMENTO PIX =====
        function verificarStatusPagamento(paymentId) {
            if (!paymentId) return;
            
            const interval = setInterval(async () => {
                try {
                    const response = await fetch(`verificar_pagamento.php?payment_id=${paymentId}`);
                    const result = await response.json();
                    
                    if (result.success && result.status === 'approved') {
                        clearInterval(interval);
                        alert(`✅ PAGAMENTO PIX APROVADO!\n\n🎉 Seu pagamento foi confirmado!\n\n📧 Você receberá um e-mail com as instruções de acesso.\n🚀 Seu acesso ao curso já foi liberado!`);
                        fecharModal();
                    }
                } catch (error) {
                    console.error('❌ Erro ao verificar status:', error);
                }
            }, 5000);
            
            setTimeout(() => {
                clearInterval(interval);
            }, 600000);
        }

        // ===== MÁSCARA DO CPF (CORRIGIDA PARA SINCRONIZAR) =====
        function initMascaras() {
            const cpfInput = document.getElementById('cpfComprador');
            if (cpfInput) {
                cpfInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length <= 11) {
                        // Aplicar máscara visual
                        const maskedValue = value.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
                        e.target.value = maskedValue;
                        
                        // ===== SINCRONIZAR COM CAMPO DO MERCADO PAGO =====
                        const identificationField = document.getElementById('form-checkout__identificationNumber');
                        if (identificationField && value.length === 11) {
                            identificationField.value = value;
                            console.log('🔄 CPF sincronizado:', value);
                        }
                    }
                });
                
                // Também sincronizar quando sair do campo
                cpfInput.addEventListener('blur', function(e) {
                    const value = e.target.value.replace(/\D/g, '');
                    const identificationField = document.getElementById('form-checkout__identificationNumber');
                    if (identificationField && value.length === 11) {
                        identificationField.value = value;
                        console.log('✅ CPF final sincronizado:', value);
                    }
                });
            }
            
            // Máscara do telefone
            const phoneInput = document.getElementById('telefoneComprador');
            if (phoneInput) {
                phoneInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length <= 11) {
                        value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
                    }
                    e.target.value = value;
                });
            }
        }

        // ===== SMOOTH SCROLLING =====
        function initSmoothScrolling() {
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        }

        // ===== EVENT LISTENERS =====
        function initEventListeners() {
            // Seleção de método de pagamento
            document.querySelectorAll('.payment-option').forEach(option => {
                option.addEventListener('click', function() {
                    document.querySelectorAll('.payment-option').forEach(opt => {
                        opt.classList.remove('selected');
                    });
                    
                    this.classList.add('selected');
                    selectedPaymentMethod = this.dataset.method;
                    const radio = this.querySelector('input[type="radio"]');
                    radio.checked = true;
                    
                    updatePaymentMethod();
                    
                    if (selectedPaymentMethod === 'card' && !cardForm) {
                        setTimeout(() => initCardForm(), 100);
                    }
                });
            });
            
            // Fechar modal com ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && document.getElementById('modalCompra').classList.contains('ativo')) {
                    fecharModal();
                }
            });
            
            // Redimensionamento da janela
            window.addEventListener('resize', function() {
                try {
                    createNetworkEffect();
                } catch (error) {
                    console.error('❌ Erro no resize:', error);
                }
            });
        }

        // ===== INICIALIZAÇÃO PRINCIPAL =====
        function init() {
            try {
                console.log('🚀 Iniciando aplicação AprendAli...');
                
                createNetworkEffect();
                carregarConcursos();
                carregarCursos();
                initSmoothScrolling();
                initMascaras();
                initEventListeners();
                
                setTimeout(() => {
                    initMercadoPago();
                }, 1500);
                
                console.log('✅ Aplicação inicializada com sucesso');
                
            } catch (error) {
                console.error('❌ Erro na inicialização:', error);
            }
        }

        // ===== INICIALIZAÇÃO DA PÁGINA =====
        document.addEventListener('DOMContentLoaded', init);

        // ===== TRATAMENTO DE ERROS GLOBAIS =====
        window.addEventListener('error', function(e) {
            console.error('❌ Erro global capturado:', e.error);
        });

        window.addEventListener('unhandledrejection', function(e) {
            console.error('❌ Promise rejeitada não tratada:', e.reason);
        });
    </script>
</body>
</html>
