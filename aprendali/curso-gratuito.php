<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curso Gratuito - AprendAli</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            color: #1f2937;
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .header {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 1rem 0;
            margin-bottom: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .header nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header a {
            color: #6b7280;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .header a:hover {
            color: #7c3aed;
        }

        .logo {
            color: #1f2937 !important;
            font-size: 1.5rem;
            font-weight: 800;
        }

        .logo span {
            background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .curso-layout {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .video-player-container {
            background: #ffffff;
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .video-player {
            width: 100%;
            aspect-ratio: 16/9;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 1.5rem;
            background: #f9fafb;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .video-info h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #1f2937;
        }

        .video-meta {
            display: flex;
            gap: 2rem;
            margin-bottom: 1.5rem;
            color: #6b7280;
            font-size: 0.9rem;
            flex-wrap: wrap;
        }

        .video-meta span {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .video-meta i {
            color: #7c3aed;
        }

        .resumo-ia {
            background: #f8fafc;
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 1.5rem;
            border-left: 4px solid #7c3aed;
            border: 1px solid #e5e7eb;
        }

        .resumo-ia h3 {
            color: #7c3aed;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.1rem;
        }

        .resumo-ia .conteudo {
            line-height: 1.6;
            color: #374151;
        }

        .sidebar {
            background: #ffffff;
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid #e5e7eb;
            height: fit-content;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .sidebar h3 {
            color: #1f2937;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.1rem;
        }

        .sidebar h3 i {
            color: #7c3aed;
        }

        .playlist {
            max-height: 600px;
            overflow-y: auto;
        }

        .playlist::-webkit-scrollbar {
            width: 6px;
        }

        .playlist::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 3px;
        }

        .playlist::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
            border-radius: 3px;
        }

        .video-item {
            display: flex;
            gap: 1rem;
            padding: 1rem;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 0.5rem;
            border: 1px solid transparent;
            background: #f9fafb;
        }

        .video-item:hover {
            background: #f0f9ff;
            border-color: #a855f7;
            transform: translateX(4px);
        }

        .video-item.active {
            background: linear-gradient(135deg, #ede9fe 0%, #f3e8ff 100%);
            border-color: #7c3aed;
        }

        .video-thumbnail {
            width: 80px;
            height: 45px;
            border-radius: 8px;
            background: #e5e7eb;
            background-size: cover;
            background-position: center;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #7c3aed;
            font-size: 1.2rem;
            position: relative;
            overflow: hidden;
        }

        .video-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
        }

        .video-thumbnail .play-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0, 0, 0, 0.7);
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            opacity: 0.9;
        }

        .video-item-info {
            flex: 1;
        }

        .video-item-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.4;
        }

        .video-item-meta {
            font-size: 0.8rem;
            color: #6b7280;
            display: flex;
            gap: 1rem;
        }

        .video-item-meta span {
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .video-item-meta i {
            color: #7c3aed;
        }

        .tabs-container {
            margin-top: 2rem;
        }

        .tabs {
            display: flex;
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 1.5rem;
            background: #f9fafb;
            border-radius: 12px 12px 0 0;
            padding: 0.5rem;
        }

        .tab {
            padding: 1rem 1.5rem;
            background: none;
            border: none;
            color: #6b7280;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            border-radius: 8px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .tab i {
            color: #7c3aed;
        }

        .tab.active {
            color: #7c3aed;
            background: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .tab:hover:not(.active) {
            color: #374151;
            background: rgba(124, 58, 237, 0.05);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .pontos-principais {
            list-style: none;
            padding: 0;
        }

        .pontos-principais li {
            padding: 0.75rem 0;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            color: #374151;
        }

        .pontos-principais li:last-child {
            border-bottom: none;
        }

        .pontos-principais li::before {
            content: '▶';
            color: #7c3aed;
            font-size: 0.8rem;
            margin-top: 0.1rem;
            flex-shrink: 0;
        }

        .back-button {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #6b7280;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .back-button:hover {
            color: #7c3aed;
        }

        .back-button i {
            color: #7c3aed;
        }

        .loading {
            text-align: center;
            padding: 2rem;
            color: #6b7280;
        }

        .spinner {
            border: 3px solid #f3f4f6;
            border-top: 3px solid #7c3aed;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .no-content {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
        }

        .no-content i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #a855f7;
        }

        .error-state {
            background: #fef2f2;
            color: #dc2626;
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid #fecaca;
            text-align: center;
        }

        .exercicio-item {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .exercicio-opcao {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.75rem;
            margin-bottom: 0.5rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .exercicio-opcao:hover {
            background: #f8fafc;
            border-color: #e5e7eb;
        }

        .opcao-letra {
            background: #7c3aed;
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 600;
            margin-right: 0.5rem;
            flex-shrink: 0;
        }

        @media (max-width: 1024px) {
            .curso-layout {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                order: -1;
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
            }
            
            .video-meta {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .tabs {
                flex-direction: column;
                padding: 0;
            }
            
            .tab {
                border-radius: 0;
                justify-content: center;
            }
            
            .video-item {
                flex-direction: column;
                text-align: center;
            }
            
            .video-thumbnail {
                width: 100%;
                height: 120px;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .video-player-container,
        .sidebar {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav>
                <a href="cursos-gratuitos.php" class="back-button">
                    <i class="fas fa-arrow-left"></i> Voltar aos Cursos
                </a>
                <a href="index.php" class="logo">
                    <span>AprendAli</span>
                </a>
                <a href="login.php">Login</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="curso-layout">
                <div class="video-player-container">
                    <div class="video-player" id="videoPlayer">
                        <i class="fas fa-play-circle" style="font-size: 4rem; color: #a855f7;"></i>
                    </div>
                    
                    <div class="video-info">
                        <h1 id="videoTitle">Carregando...</h1>
                        <div class="video-meta">
                            <span><i class="fas fa-play"></i> <span id="videoOrder">-</span></span>
                            <span><i class="fas fa-clock"></i> <span id="videoDuration">-</span></span>
                            <span><i class="fas fa-calendar"></i> <span id="videoDate">-</span></span>
                        </div>
                    </div>

                    <div class="tabs-container">
                        <div class="tabs">
                            <button class="tab active" data-tab="resumo">
                                <i class="fas fa-robot"></i> Resumo IA
                            </button>
                            <button class="tab" data-tab="pontos">
                                <i class="fas fa-list"></i> Pontos Principais
                            </button>
                            <button class="tab" data-tab="exercicios">
                                <i class="fas fa-dumbbell"></i> Exercícios
                            </button>
                        </div>

                        <div id="resumo" class="tab-content active">
                            <div class="resumo-ia">
                                <h3><i class="fas fa-robot"></i> Resumo Gerado por IA</h3>
                                <div class="conteudo" id="resumoConteudo">
                                    <div class="loading">
                                        <div class="spinner"></div>
                                        <p>Carregando resumo...</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="pontos" class="tab-content">
                            <div class="resumo-ia">
                                <h3><i class="fas fa-list"></i> Pontos Principais</h3>
                                <ul class="pontos-principais" id="pontosConteudo">
                                    <li>Carregando pontos principais...</li>
                                </ul>
                            </div>
                        </div>

                        <div id="exercicios" class="tab-content">
                            <div class="resumo-ia">
                                <h3><i class="fas fa-dumbbell"></i> Exercícios Sugeridos</h3>
                                <div class="conteudo" id="exerciciosConteudo">
                                    <div class="loading">
                                        <div class="spinner"></div>
                                        <p>Carregando exercícios...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sidebar">
                    <h3><i class="fas fa-list"></i> Lista de Aulas</h3>
                    <div class="playlist" id="playlist">
                        <div class="loading">
                            <div class="spinner"></div>
                            <p>Carregando aulas...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Variáveis globais
        let cursoData = null;
        let videoAtual = null;
        const cursoId = new URLSearchParams(window.location.search).get('id');

        // Inicialização
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🚀 Carregando curso ID:', cursoId);
            
            if (cursoId) {
                carregarCurso(cursoId);
            } else {
                mostrarErro('ID do curso não encontrado na URL');
            }
            
            // Configurar tabs
            configurarTabs();
        });

        // Configurar sistema de tabs
        function configurarTabs() {
            const tabs = document.querySelectorAll('.tab');
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');
                    mostrarTab(tabId, this);
                });
            });
        }

        // Carregar curso
        async function carregarCurso(id) {
            try {
                console.log('📚 Buscando curso:', id);
                
                const response = await fetch(`api/curso_gratuito_detalhes.php?id=${id}`);
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const result = await response.json();
                console.log('📦 Dados recebidos:', result);
                
                if (result.success) {
                    cursoData = result.data;
                    document.title = `${cursoData.titulo} - AprendAli`;
                    
                    carregarPlaylist(cursoData.videos || []);
                    
                    if (cursoData.videos && cursoData.videos.length > 0) {
                        reproduzirVideo(cursoData.videos[0]);
                    } else {
                        mostrarConteudoPadrao();
                    }
                } else {
                    throw new Error(result.error || 'Erro ao carregar curso');
                }
                
            } catch (error) {
                console.error('❌ Erro ao carregar curso:', error);
                mostrarErro('Erro ao carregar curso: ' + error.message);
            }
        }

        // Obter thumbnail do vídeo
        function getVideoThumbnail(video) {
            if (video.thumbnail && video.thumbnail !== '') {
                return video.thumbnail;
            }
            
            if (video.video_id && video.video_id !== '') {
                return `https://img.youtube.com/vi/${video.video_id}/maxresdefault.jpg`;
            }
            
            return null;
        }

        // Carregar playlist
        function carregarPlaylist(videos) {
            const playlist = document.getElementById('playlist');
            
            if (!videos || videos.length === 0) {
                playlist.innerHTML = `
                    <div class="no-content">
                        <i class="fas fa-video"></i>
                        <h4>Nenhuma aula disponível</h4>
                        <p>Este curso ainda não possui aulas cadastradas.</p>
                    </div>
                `;
                return;
            }
            
            playlist.innerHTML = videos.map((video, index) => {
                const thumbnail = getVideoThumbnail(video);
                
                return `
                    <div class="video-item ${index === 0 ? 'active' : ''}" 
                         onclick="reproduzirVideoClique(${index})">
                        <div class="video-thumbnail">
                            ${thumbnail ? 
                                `<img src="${thumbnail}" 
                                     alt="${escapeHtml(video.titulo)}" 
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                 <div class="play-overlay">
                                     <i class="fas fa-play"></i>
                                 </div>` :
                                '<i class="fas fa-play"></i>'
                            }
                        </div>
                        <div class="video-item-info">
                            <div class="video-item-title">${escapeHtml(video.titulo)}</div>
                            <div class="video-item-meta">
                                <span><i class="fas fa-play"></i> Aula ${video.ordem || index + 1}</span>
                                <span><i class="fas fa-clock"></i> ${video.duracao || '5min'}</span>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Reproduzir vídeo via clique (corrigido)
        function reproduzirVideoClique(index) {
            if (cursoData && cursoData.videos && cursoData.videos[index]) {
                reproduzirVideo(cursoData.videos[index], index);
            }
        }

        // Reproduzir vídeo
        function reproduzirVideo(video, videoIndex = 0) {
            console.log('▶️ Reproduzindo vídeo:', video.titulo);
            videoAtual = video;
            
            const videoPlayer = document.getElementById('videoPlayer');
            
            if (video.video_id) {
                videoPlayer.innerHTML = `
                    <iframe 
                        width="100%" 
                        height="100%" 
                        src="https://www.youtube.com/embed/${video.video_id}?autoplay=1" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                `;
            } else {
                videoPlayer.innerHTML = `
                    <div style="text-align: center; color: #6b7280;">
                        <i class="fas fa-video" style="font-size: 4rem; margin-bottom: 1rem; color: #a855f7;"></i>
                        <h3>${escapeHtml(video.titulo)}</h3>
                        <p>Vídeo será disponibilizado em breve</p>
                    </div>
                `;
            }
            
            // Atualizar informações do vídeo
            document.getElementById('videoTitle').textContent = video.titulo;
            document.getElementById('videoOrder').textContent = `Aula ${video.ordem || 1}`;
            document.getElementById('videoDuration').textContent = video.duracao || '5min';
            document.getElementById('videoDate').textContent = new Date().toLocaleDateString('pt-BR');
            
            // Atualizar estado ativo na playlist
            document.querySelectorAll('.video-item').forEach(item => {
                item.classList.remove('active');
            });
            
            const videoItems = document.querySelectorAll('.video-item');
            if (videoItems[videoIndex]) {
                videoItems[videoIndex].classList.add('active');
            }
            
            // Carregar conteúdo da IA se vídeo tem ID
            if (video.id) {
                carregarResumosIA(video.id);
            } else {
                mostrarConteudoPadrao();
            }
        }

        // Carregar resumos e exercícios da IA
        async function carregarResumosIA(videoId) {
            console.log('🤖 Carregando conteúdo IA para vídeo:', videoId);
            
            try {
                // Mostrar loading
                document.getElementById('resumoConteudo').innerHTML = `
                    <div class="loading">
                        <div class="spinner"></div>
                        <p>Carregando resumo...</p>
                    </div>
                `;
                
                document.getElementById('pontosConteudo').innerHTML = '<li>Carregando pontos principais...</li>';
                document.getElementById('exerciciosConteudo').innerHTML = `
                    <div class="loading">
                        <div class="spinner"></div>
                        <p>Carregando exercícios...</p>
                    </div>
                `;
                
                const response = await fetch(`api/buscar_resumos_exercicios.php?video_id=${videoId}`);
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: Erro no servidor`);
                }
                
                const result = await response.json();
                console.log('🎯 Dados da IA recebidos:', result);
                
                if (result.success) {
                    const data = result.data;
                    
                    // Exibir resumo
                    if (data.resumo && data.resumo.resumo_texto) {
                        document.getElementById('resumoConteudo').innerHTML = `
                            <div style="line-height: 1.8; color: #374151;">
                                ${data.resumo.resumo_texto.replace(/\n/g, '<br>')}
                            </div>
                        `;
                        
                        // Exibir pontos principais
                        if (data.resumo.pontos_principais) {
                            const pontos = data.resumo.pontos_principais.split('\n').filter(p => p.trim());
                            document.getElementById('pontosConteudo').innerHTML = 
                                pontos.map(ponto => `<li>${escapeHtml(ponto)}</li>`).join('');
                        } else {
                            document.getElementById('pontosConteudo').innerHTML = `
                                <li style="color: #6b7280; font-style: italic;">Pontos principais não disponíveis.</li>
                            `;
                        }
                    } else {
                        mostrarConteudoPadrao();
                    }
                    
                    // Exibir exercícios
                    if (data.exercicios && data.exercicios.length > 0) {
                        document.getElementById('exerciciosConteudo').innerHTML = 
                            gerarHTMLExercicios(data.exercicios);
                    } else {
                        document.getElementById('exerciciosConteudo').innerHTML = `
                            <div style="text-align: center; color: #6b7280; padding: 2rem;">
                                <i class="fas fa-clipboard-question" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                                <p>Exercícios ainda não disponíveis.</p>
                            </div>
                        `;
                    }
                    
                } else {
                    throw new Error(result.error || 'Erro desconhecido do servidor');
                }
                
            } catch (error) {
                console.error('❌ Erro ao carregar resumos:', error);
                mostrarConteudoPadrao();
            }
        }

        // Gerar HTML dos exercícios
        function gerarHTMLExercicios(exercicios) {
            return `
                <div style="margin-bottom: 2rem;">
                    <div style="background: #f8fafc; padding: 1rem; border-radius: 8px; text-align: center; margin-bottom: 1.5rem;">
                        <h4 style="color: #7c3aed; margin-bottom: 0.5rem;">
                            🧠 ${exercicios.length} Exercício${exercicios.length > 1 ? 's' : ''} Disponível${exercicios.length > 1 ? 'eis' : ''}
                        </h4>
                    </div>
                    ${exercicios.map((exercicio, index) => `
                        <div class="exercicio-item">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 1px solid #f1f5f9;">
                                <h4 style="color: #7c3aed; margin: 0;">Questão ${index + 1}</h4>
                                <span id="status_${exercicio.id}" style="font-size: 1.2rem;">❓</span>
                            </div>
                            
                            <div style="margin-bottom: 1.5rem;">
                                <p style="font-size: 1rem; line-height: 1.6; color: #374151;">${escapeHtml(exercicio.questao)}</p>
                            </div>
                            
                            <div style="margin-bottom: 1.5rem;">
                                ${['a', 'b', 'c', 'd', 'e'].filter(opcao => exercicio[`opcao_${opcao}`]).map(opcao => `
                                    <label class="exercicio-opcao">
                                        <input type="radio" name="exercicio_${exercicio.id}" value="${opcao}" style="margin-top: 0.1rem;">
                                        <div style="flex: 1;">
                                            <span class="opcao-letra">${opcao.toUpperCase()}</span>
                                            <span style="color: #374151;">${escapeHtml(exercicio[`opcao_${opcao}`] || '')}</span>
                                        </div>
                                    </label>
                                `).join('')}
                            </div>
                            
                            <div style="text-align: center;">
                                <button onclick="verificarResposta(${exercicio.id}, '${exercicio.resposta_correta}', '${escapeHtml(exercicio.explicacao || '').replace(/'/g, "\\'")}')" 
                                        style="background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600; cursor: pointer;">
                                    ✓ Responder
                                </button>
                            </div>
                            
                            <div id="resultado_${exercicio.id}" style="display: none; margin-top: 1rem;"></div>
                        </div>
                    `).join('')}
                </div>
            `;
        }

        // Verificar resposta do exercício
        function verificarResposta(exercicioId, respostaCorreta, explicacao) {
            const radioSelecionado = document.querySelector(`input[name="exercicio_${exercicioId}"]:checked`);
            
            if (!radioSelecionado) {
                alert('Selecione uma alternativa!');
                return;
            }
            
            const respostaUsuario = radioSelecionado.value;
            const acertou = respostaUsuario === respostaCorreta;
            
            const statusElement = document.getElementById(`status_${exercicioId}`);
            const resultadoElement = document.getElementById(`resultado_${exercicioId}`);
            
            // Desabilitar todos os inputs e colorir as respostas
            document.querySelectorAll(`input[name="exercicio_${exercicioId}"]`).forEach(input => {
                input.disabled = true;
                const label = input.closest('label');
                
                if (input.value === respostaCorreta) {
                    label.style.background = '#dcfce7';
                    label.style.borderColor = '#16a34a';
                } else if (input.checked && input.value !== respostaCorreta) {
                    label.style.background = '#fee2e2';
                    label.style.borderColor = '#dc2626';
                }
            });
            
            // Atualizar status
            statusElement.innerHTML = acertou ? '✅' : '❌';
            
            // Mostrar resultado
            resultadoElement.innerHTML = `
                <div style="padding: 1rem; border-radius: 8px; border-left: 4px solid ${acertou ? '#16a34a' : '#dc2626'}; background: ${acertou ? '#dcfce7' : '#fee2e2'}; color: ${acertou ? '#166534' : '#991b1b'};">
                    <div style="font-weight: 600; margin-bottom: 0.5rem;">
                        ${acertou ? '✅ Correto!' : '❌ Incorreto'}
                    </div>
                    <p><strong>Resposta:</strong> ${respostaCorreta.toUpperCase()}</p>
                    ${explicacao ? `<p><strong>Explicação:</strong> ${explicacao}</p>` : ''}
                </div>
            `;
            
            resultadoElement.style.display = 'block';
            
            // Esconder botão
            const botao = resultadoElement.parentElement.querySelector('button');
            if (botao) botao.style.display = 'none';
        }

        // Mostrar tab (corrigido)
        function mostrarTab(tabId, tabElement) {
            // Remover classe active de todas as tabs
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remover classe active de todos os conteúdos
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Adicionar classe active na tab clicada
            tabElement.classList.add('active');
            
            // Mostrar conteúdo correspondente
            const content = document.getElementById(tabId);
            if (content) {
                content.classList.add('active');
            }
        }

        // Mostrar erro
        function mostrarErro(mensagem) {
            const playlist = document.getElementById('playlist');
            playlist.innerHTML = `
                <div class="error-state">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p><strong>Erro:</strong> ${mensagem}</p>
                </div>
            `;
        }

        // Mostrar conteúdo padrão quando não há dados
        function mostrarConteudoPadrao() {
            document.getElementById('resumoConteudo').innerHTML = `
                <div style="text-align: center; color: #6b7280; padding: 2rem;">
                    <i class="fas fa-info-circle" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                    <p>Resumo ainda não disponível para este vídeo.</p>
                </div>
            `;
            
            document.getElementById('pontosConteudo').innerHTML = `
                <li style="color: #6b7280; font-style: italic;">Pontos principais ainda não disponíveis.</li>
            `;
            
            document.getElementById('exerciciosConteudo').innerHTML = `
                <div style="text-align: center; color: #6b7280; padding: 2rem;">
                    <i class="fas fa-clipboard-question" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                    <p>Exercícios ainda não disponíveis.</p>
                </div>
            `;
        }

        // Função para escapar HTML (segurança)
        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, function(m) { return map[m]; });
        }

        console.log('✅ Sistema de curso carregado com sucesso!');
    </script>
</body>
</html>
