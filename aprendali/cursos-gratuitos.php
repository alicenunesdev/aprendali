<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cursos Gratuitos - AprendAli</title>
    <meta name="description" content="Acesse cursos gratuitos de preparação para concursos públicos">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #ffffff;
            color: #1f2937;
            line-height: 1.6;
        }

        /* ===== HEADER ===== */
        .header {
            background: linear-gradient(135deg, #1e1b4b 0%, #3730a3 30%, #4338ca 60%, #6366f1 80%, #a855f7 100%);
            color: white;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(67, 56, 202, 0.3);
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
            text-decoration: none;
            color: white;
            background: linear-gradient(135deg, #60a5fa 0%, #a855f7 50%, #d946ef 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 8px;
        }

        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .login-btn {
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 30%, #a855f7 100%);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4);
            color: white;
        }

        /* ===== HERO SECTION ===== */
        .hero-section {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 30%, #3730a3 60%, #4338ca 80%, #6366f1 90%, #a855f7 100%);
            color: white;
            padding: 6rem 2rem;
            text-align: left;
            position: relative;
            overflow: hidden;
            min-height: 80vh;
            display: flex;
            align-items: center;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="1" fill="rgba(255,255,255,0.08)"/><circle cx="80" cy="30" r="2" fill="rgba(96,165,250,0.1)"/><circle cx="40" cy="70" r="1.5" fill="rgba(255,255,255,0.06)"/><circle cx="70" cy="60" r="1" fill="rgba(168,85,247,0.08)"/></svg>');
            animation: float 25s infinite linear;
        }

        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); }
            100% { transform: translateY(-100px) rotate(360deg); }
        }

        .hero-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 4rem;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.1;
            background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-content p {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 2.5rem;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-hero-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 50%, #a855f7 100%);
            color: white;
            padding: 1rem 2rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-hero-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            padding: 1rem 2rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(59, 130, 246, 0.4);
            color: white;
        }

        .btn-hero-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        /* ===== CARD DO HERO ===== */
        .hero-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .hero-card h3 {
            color: #3b82f6;
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-align: center;
        }

        .hero-card p {
            color: #6b7280;
            text-align: center;
            margin-bottom: 2rem;
            font-size: 0.95rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-top: 1rem;
        }

        .stat-item {
            text-align: center;
            padding: 1rem;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 12px;
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: 800;
            color: #3b82f6;
            display: block;
        }

        .stat-label {
            font-size: 0.8rem;
            color: #6b7280;
            margin-top: 0.25rem;
        }

        /* ===== SEÇÃO DE CURSOS ===== */
        .cursos-section {
            background: #ffffff;
            padding: 4rem 2rem;
        }

        .cursos-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #1e1b4b 0%, #3b82f6 50%, #a855f7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: #6b7280;
            max-width: 600px;
            margin: 0 auto;
        }

        /* ===== FILTROS ===== */
        .filters-section {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 50%, #faf5ff 100%);
            padding: 2rem;
            border-radius: 20px;
            margin-bottom: 3rem;
            border: 1px solid #e2e8f0;
        }

        .filters-container {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .search-box {
            flex: 1;
            min-width: 300px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 1rem 1.5rem 1rem 3rem;
            border: 2px solid #e2e8f0;
            border-radius: 30px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .search-box input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .search-box i {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: #3b82f6;
            font-size: 1.1rem;
        }

        .filter-select {
            padding: 1rem 1.5rem;
            border: 2px solid #e2e8f0;
            border-radius: 30px;
            background: white;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #374151;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .filter-select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* ===== GRID DE CURSOS ===== */
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 2rem;
        }

        .course-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: all 0.4s ease;
            border: 1px solid #f1f5f9;
            position: relative;
        }

        .course-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.15);
        }

        .course-thumbnail {
            position: relative;
            height: 220px;
            background: linear-gradient(135deg, #1e1b4b 0%, #3b82f6 50%, #a855f7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
            overflow: hidden;
        }

        .course-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .course-thumbnail::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.1) 50%, transparent 70%);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .course-duration {
            position: absolute;
            bottom: 15px;
            right: 15px;
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            backdrop-filter: blur(10px);
        }

        .course-content {
            padding: 2rem;
        }

        .course-category {
            color: #3b82f6;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.75rem;
            display: inline-block;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
        }

        .course-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 1rem;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .course-description {
            color: #6b7280;
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .course-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid #f1f5f9;
        }

        .professor-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .professor-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 50%, #a855f7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1rem;
        }

        .professor-name {
            font-size: 0.95rem;
            color: #374151;
            font-weight: 600;
        }

        .course-stats {
            display: flex;
            gap: 1.5rem;
            font-size: 0.9rem;
            color: #6b7280;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .stat-item i {
            color: #3b82f6;
            font-size: 1rem;
        }

        .btn-watch {
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 50%, #a855f7 100%);
            color: white;
            padding: 1rem 2rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            width: 100%;
            font-size: 1rem;
            position: relative;
            overflow: hidden;
        }

        .btn-watch::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn-watch:hover::before {
            left: 100%;
        }

        .btn-watch:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.4);
            color: white;
        }

        /* ===== ESTADOS DE LOADING E ERRO ===== */
        .loading {
            text-align: center;
            padding: 4rem;
            color: #6b7280;
        }

        .spinner {
            border: 4px solid #f3f4f6;
            border-top: 4px solid #3b82f6;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 0 auto 1.5rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .no-courses {
            text-align: center;
            padding: 5rem 2rem;
            color: #6b7280;
        }

        .no-courses i {
            font-size: 5rem;
            margin-bottom: 2rem;
            color: #3b82f6;
            opacity: 0.5;
        }

        .error-message {
            text-align: center;
            padding: 2rem;
            color: #dc2626;
            background: #fef2f2;
            border-radius: 12px;
            margin: 1rem;
            border: 1px solid #fecaca;
        }

        /* ===== RESPONSIVIDADE ===== */
        @media (max-width: 768px) {
            .hero-container {
                grid-template-columns: 1fr;
                gap: 2rem;
                text-align: center;
            }

            .hero-content h1 {
                font-size: 2.5rem;
            }

            .filters-container {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                min-width: 100%;
            }

            .courses-grid {
                grid-template-columns: 1fr;
            }

            .nav-links {
                display: none;
            }

            .hero-buttons {
                justify-content: center;
            }

            .stats-grid {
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

        .course-card {
            animation: fadeInUp 0.6s ease-out;
        }

        .course-card:nth-child(1) { animation-delay: 0.1s; }
        .course-card:nth-child(2) { animation-delay: 0.2s; }
        .course-card:nth-child(3) { animation-delay: 0.3s; }
        .course-card:nth-child(4) { animation-delay: 0.4s; }
        .course-card:nth-child(5) { animation-delay: 0.5s; }
        .course-card:nth-child(6) { animation-delay: 0.6s; }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="nav-container">
            <a href="index.php" class="logo">AprendAli</a>
            <ul class="nav-links">
                <li><a href="index.php">Início</a></li>
                <li><a href="#concursos">Concursos</a></li>
                <li><a href="#cursos">Cursos</a></li>
                <li><a href="cursos-gratuitos.php">Cursos Gratuitos</a></li>
                <li><a href="#sobre">Sobre</a></li>
            </ul>
            <a href="login.php" class="login-btn">
                <i class="fas fa-user"></i> Entrar
            </a>
        </nav>
    </header>

    <!-- Hero Section -->
    

    <!-- Seção de Cursos Gratuitos -->
    <section class="cursos-section" id="cursos">
        <div class="cursos-container">
                       <!-- Filtros -->
            <div class="filters-section">
                <div class="filters-container">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Buscar cursos por título, categoria ou professor...">
                    </div>
                    <select class="filter-select" id="categoryFilter">
                        <option value="">📚 Todas as categorias</option>
                        <option value="concursos">🏛️ Concursos Públicos</option>
                        <option value="programacao">💻 Programação</option>
                        <option value="matematica">🔢 Matemática</option>
                        <option value="idiomas">🌍 Idiomas</option>
                        <option value="design">🎨 Design</option>
                        <option value="marketing">📈 Marketing</option>
                    </select>
                    <select class="filter-select" id="levelFilter">
                        <option value="">📊 Todos os níveis</option>
                        <option value="basico">🟢 Básico</option>
                        <option value="intermediario">🟡 Intermediário</option>
                        <option value="avancado">🔴 Avançado</option>
                    </select>
                </div>
            </div>

            <!-- Loading -->
            <div id="loading" class="loading">
                <div class="spinner"></div>
                <h3>Carregando cursos do banco...</h3>
                <p>Conectando com a base de dados...</p>
            </div>

            <!-- Cursos Grid -->
            <div id="coursesGrid" class="courses-grid" style="display: none;">
                <!-- Cursos serão carregados aqui via JavaScript -->
            </div>

            <!-- Nenhum curso encontrado -->
            <div id="noCourses" class="no-courses" style="display: none;">
                <i class="fas fa-search"></i>
                <h3>Nenhum curso encontrado</h3>
                <p>Verifique se há cursos cadastrados no banco de dados ou ajuste os filtros de busca.</p>
            </div>

            <!-- Erro -->
            <div id="errorMessage" class="error-message" style="display: none;">
                <i class="fas fa-exclamation-triangle"></i>
                <h3>Erro de Conexão</h3>
                <p id="errorText">Erro ao conectar com o banco de dados.</p>
                <button onclick="loadFreeCourses()" style="background: #3b82f6; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer; margin-top: 1rem; font-weight: 600;">
                    <i class="fas fa-redo"></i> Tentar Novamente
                </button>
            </div>
        </div>
    </section>

    <script>
        // Variáveis globais
        let allCourses = [];
        let filteredCourses = [];

        // Aguardar DOM carregar
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🚀 AprendAli - Iniciando...');
            loadFreeCourses();
            setupFilters();
            setupSmoothScroll();
        });

        // ===== CARREGAR CURSOS =====
        async function loadFreeCourses() {
            const grid = document.getElementById('coursesGrid');
            const loading = document.getElementById('loading');
            const noCourses = document.getElementById('noCourses');
            const errorMessage = document.getElementById('errorMessage');
            
            try {
                console.log('📡 Buscando cursos...');
                
                // Mostrar loading
                if (loading) loading.style.display = 'block';
                if (grid) grid.style.display = 'none';
                if (noCourses) noCourses.style.display = 'none';
                if (errorMessage) errorMessage.style.display = 'none';
                
                const response = await fetch('api/cursos_gratuitos.php', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });
                
                console.log('📊 Status:', response.status);
                
                if (!response.ok) {
                    const errorText = await response.text();
                    console.error('Erro da API:', errorText);
                    throw new Error(`HTTP ${response.status}`);
                }
                
                const text = await response.text();
                console.log('📝 Resposta:', text.substring(0, 200) + '...');
                
                let result;
                try {
                    result = JSON.parse(text);
                } catch (parseError) {
                    console.error('❌ Erro JSON:', parseError);
                    throw new Error('Resposta inválida do servidor');
                }
                
                if (!result.success) {
                    throw new Error(result.error || 'Erro na API');
                }
                
                const courses = result.data || [];
                allCourses = courses;
                filteredCourses = courses;
                
                // Atualizar contador
                const totalHero = document.getElementById('totalCursosHero');
                if (totalHero) {
                    totalHero.textContent = courses.length;
                }
                
                if (loading) loading.style.display = 'none';
                
                if (courses.length === 0) {
                    if (noCourses) noCourses.style.display = 'block';
                    return;
                }
                
                displayCourses(courses);
                if (grid) grid.style.display = 'grid';
                
                console.log(`✅ ${courses.length} cursos carregados!`);
                
            } catch (error) {
                console.error('❌ Erro:', error);
                
                if (loading) loading.style.display = 'none';
                if (errorMessage) {
                    const errorText = document.getElementById('errorText');
                    if (errorText) {
                        errorText.textContent = error.message;
                    }
                    errorMessage.style.display = 'block';
                }
            }
        }

        // ===== EXIBIR CURSOS =====
        function displayCourses(courses) {
            const grid = document.getElementById('coursesGrid');
            if (!grid) return;
            
            grid.innerHTML = '';
            
            courses.forEach((course, index) => {
                const card = createCourseCard(course, index);
                grid.appendChild(card);
            });
        }

        // ===== CRIAR CARD =====
        function createCourseCard(course, index) {
            const card = document.createElement('div');
            card.className = 'course-card';
            card.style.animationDelay = `${(index % 6) * 0.1}s`;
            
            const professorInitial = (course.professor_nome || 'P').charAt(0).toUpperCase();
            const totalAulas = course.total_aulas || 0;
            const duracao = course.duracao_total || '2h';
            
            const categoryEmojis = {
                'concursos': '🏛️',
                'programacao': '💻',
                'matematica': '🔢',
                'idiomas': '🌍',
                'design': '🎨',
                'marketing': '📈',
                'geral': '📚'
            };
            
            const categoryEmoji = categoryEmojis[course.categoria] || '📚';
            
            let thumbnailContent;
            if (course.thumbnail && course.thumbnail.trim() !== '') {
                thumbnailContent = `
                    <img src="${course.thumbnail}" 
                         alt="${course.titulo}" 
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div style="display: none; width: 100%; height: 100%; align-items: center; justify-content: center; font-size: 4rem;">
                        ${categoryEmoji}
                    </div>
                `;
            } else {
                thumbnailContent = categoryEmoji;
            }
            
            card.innerHTML = `
                <div class="course-thumbnail">
                    ${thumbnailContent}
                    <div class="course-duration">⏱️ ${duracao}</div>
                </div>
                <div class="course-content">
                    <div class="course-category">${course.categoria || 'Geral'}</div>
                    <h3 class="course-title">${course.titulo || 'Curso sem título'}</h3>
                    <p class="course-description">${course.descricao || 'Curso completo e gratuito.'}</p>
                    
                    <div class="course-meta">
                        <div class="professor-info">
                            <div class="professor-avatar">${professorInitial}</div>
                            <span class="professor-name">${course.professor_nome || 'Professor'}</span>
                        </div>
                        <div class="course-stats">
                            <span class="stat-item">
                                <i class="fas fa-play-circle"></i>
                                ${totalAulas} aula${totalAulas !== 1 ? 's' : ''}
                            </span>
                        </div>
                    </div>
                    
                    <button class="btn-watch" onclick="openCourse(${course.id})">
                        <i class="fas fa-play"></i>
                        Assistir Grátis
                    </button>
                </div>
            `;
            
            return card;
        }

        // ===== ABRIR CURSO =====
        function openCourse(courseId) {
            console.log(`🎯 Abrindo curso ID: ${courseId}`);
            window.location.href = `curso-gratuito.php?id=${courseId}`;
        }

        // ===== FILTROS =====
        function setupFilters() {
            const searchInput = document.getElementById('searchInput');
            const categoryFilter = document.getElementById('categoryFilter');
            const levelFilter = document.getElementById('levelFilter');
            
            let filterTimeout;
            
            function applyFilters() {
                clearTimeout(filterTimeout);
                filterTimeout = setTimeout(filterCourses, 300);
            }
            
            if (searchInput) searchInput.addEventListener('input', applyFilters);
            if (categoryFilter) categoryFilter.addEventListener('change', applyFilters);
            if (levelFilter) levelFilter.addEventListener('change', applyFilters);
        }

        function filterCourses() {
            const searchInput = document.getElementById('searchInput');
            const categoryFilter = document.getElementById('categoryFilter');
            const levelFilter = document.getElementById('levelFilter');
            
            const searchTerm = searchInput ? searchInput.value.toLowerCase().trim() : '';
            const selectedCategory = categoryFilter ? categoryFilter.value : '';
            const selectedLevel = levelFilter ? levelFilter.value : '';
            
            const filtered = allCourses.filter(course => {
                const matchesSearch = !searchTerm || 
                    (course.titulo && course.titulo.toLowerCase().includes(searchTerm)) ||
                    (course.descricao && course.descricao.toLowerCase().includes(searchTerm)) ||
                    (course.professor_nome && course.professor_nome.toLowerCase().includes(searchTerm));
                
                const matchesCategory = !selectedCategory || course.categoria === selectedCategory;
                const matchesLevel = !selectedLevel || course.nivel === selectedLevel;
                
                return matchesSearch && matchesCategory && matchesLevel;
            });
            
            displayCourses(filtered);
            
            const noCourses = document.getElementById('noCourses');
            const grid = document.getElementById('coursesGrid');
            
            if (filtered.length === 0) {
                if (grid) grid.style.display = 'none';
                if (noCourses) noCourses.style.display = 'block';
            } else {
                if (noCourses) noCourses.style.display = 'none';
                if (grid) grid.style.display = 'grid';
            }
        }

        // ===== SCROLL SUAVE =====
        function setupSmoothScroll() {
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

        console.log('✅ Sistema carregado!');
    </script>
</body>
</html>
