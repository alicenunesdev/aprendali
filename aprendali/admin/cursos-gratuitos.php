<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar Cursos Gratuitos - AprendAli</title>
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
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100vh;
            background: #ffffff;
            padding: 2rem 0;
            border-right: 1px solid #e5e7eb;
            z-index: 1000;
            overflow-y: auto;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .sidebar-header {
            padding: 0 2rem 2rem;
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 2rem;
        }

        .sidebar-header h2 {
            background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 1.5rem;
            font-weight: 800;
        }

        .sidebar-menu {
            padding: 0 1rem;
        }

        .menu-item {
            display: block;
            padding: 1rem 1.5rem;
            color: #6b7280;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }

        .menu-item:hover,
        .menu-item.active {
            background: #f3e8ff;
            color: #7c3aed;
            transform: translateX(5px);
        }

        .menu-item i {
            width: 20px;
            margin-right: 1rem;
            color: #7c3aed;
        }

        .main-content {
            margin-left: 280px;
            padding: 2rem;
            min-height: 100vh;
        }

        .header {
            background: white;
            padding: 1.5rem 2rem;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #e5e7eb;
        }

        .header h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1f2937;
        }

        .btn-primary {
            background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(124, 58, 237, 0.3);
            color: white;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
            border: 1px solid #e5e7eb;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #374151;
        }

        .form-control {
            padding: 0.75rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #7c3aed;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
        }

        .videos-container {
            border: 2px dashed #e5e7eb;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            margin: 1.5rem 0;
            background: #f9fafb;
            min-height: 120px;
        }

        .video-item {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: 1rem;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .video-item-sortable {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            display: grid;
            grid-template-columns: auto auto 1fr auto;
            gap: 1rem;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            cursor: move;
        }

        .video-item-sortable:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        .video-item-sortable.dragging {
            opacity: 0.5;
            transform: rotate(2deg);
        }

        .drag-handle {
            cursor: grab;
            padding: 0.5rem;
            color: #7c3aed;
            font-size: 1.2rem;
        }

        .drag-handle:active {
            cursor: grabbing;
        }

        .video-thumbnail {
            width: 80px;
            height: 45px;
            background: #e5e7eb;
            border-radius: 4px;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #7c3aed;
            font-size: 1.2rem;
        }

        .video-info h4 {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 0.3rem;
            color: #1f2937;
        }

        .video-info span {
            font-size: 0.8rem;
            color: #6b7280;
        }

        .video-ordem-input {
            width: 60px;
            padding: 2px 4px;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            text-align: center;
            font-size: 0.8rem;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .table th,
        .table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        .table th {
            background: #f9fafb;
            font-weight: 600;
            color: #374151;
        }

        .table tbody tr:hover {
            background: #f9fafb;
        }

        .status-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }

        .status-ativo {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #166534;
            border: 1px solid #a7f3d0;
        }

        .status-ativo::before {
            content: '●';
            color: #22c55e;
        }

        .status-desativado {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border: 1px solid #f87171;
        }

        .status-desativado::before {
            content: '●';
            color: #ef4444;
        }

        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 30px;
            margin-right: 0.5rem;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ef4444;
            transition: .4s;
            border-radius: 34px;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .toggle-slider {
            background-color: #22c55e;
        }

        input:checked + .toggle-slider:before {
            transform: translateX(30px);
        }

        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            max-width: 800px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .modal-header h3 {
            margin: 0;
            color: #1f2937;
            font-size: 1.3rem;
        }

        .btn-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #6b7280;
            padding: 0.5rem;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .btn-close:hover {
            background: #f3f4f6;
            color: #374151;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        .btn-edit {
            background: #f59e0b;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            margin-right: 0.5rem;
        }

        .btn-edit:hover {
            background: #d97706;
            transform: translateY(-1px);
        }

        .btn-delete {
            background: #dc2626;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }

        .btn-delete:hover {
            background: #b91c1c;
            transform: translateY(-1px);
        }

        .loading {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
        }

        .spinner {
            border: 4px solid #f3f4f6;
            border-top: 4px solid #7c3aed;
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

        .alert {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 320px;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideIn 0.4s ease-out;
            border-left: 4px solid;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .alert-success {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #166534;
            border-left-color: #22c55e;
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.2);
        }

        .alert-error {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border-left-color: #ef4444;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }

        .exercicio-form {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 250px;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }

            .header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .video-item-sortable {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .toggle-switch {
                width: 50px;
                height: 25px;
            }

            .toggle-slider:before {
                height: 18px;
                width: 18px;
                left: 3px;
                bottom: 3px;
            }

            input:checked + .toggle-slider:before {
                transform: translateX(25px);
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>AprendAli Admin</h2>
            <p style="color: #6b7280; font-size: 0.9rem;">Cursos Gratuitos</p>
        </div>
        <nav class="sidebar-menu">
            <a href="#" class="menu-item active">
                <i class="fas fa-video"></i> Gerenciar Cursos
            </a>
            <a href="#" class="menu-item" onclick="abrirModalNovoCurso()">
                <i class="fas fa-plus"></i> Novo Curso
            </a>
            <a href="../cursos-gratuitos.php" class="menu-item">
                <i class="fas fa-arrow-left"></i> Ver Site
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1>Gerenciar Cursos Gratuitos</h1>
            <button class="btn-primary" onclick="abrirModalNovoCurso()">
                <i class="fas fa-plus"></i> Novo Curso
            </button>
        </div>

        <!-- Seção Gerenciar Cursos -->
        <div class="card">
            <h3 style="margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-video" style="color: #7c3aed;"></i> Cursos Cadastrados
                <span style="background: #f3f4f6; color: #6b7280; padding: 0.25rem 0.5rem; border-radius: 12px; font-size: 0.8rem; margin-left: auto;" id="totalCursos">0 cursos</span>
            </h3>
            
            <div id="loadingCursos" class="loading">
                <div class="spinner"></div>
                <p>Carregando cursos...</p>
            </div>
            
            <div id="cursosContainer" style="display: none;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Curso</th>
                            <th>Categoria</th>
                            <th>Nível</th>
                            <th>Aulas</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody id="cursosTable">
                        <!-- Cursos serão carregados aqui -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Novo Curso -->
    <div class="modal" id="modalNovoCurso">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-plus" style="color: #7c3aed;"></i> Cadastrar Novo Curso</h3>
                <button class="btn-close" onclick="fecharModal()">&times;</button>
            </div>
            
            <form id="formNovoCurso">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Título do Curso *</label>
                        <input type="text" class="form-control" name="titulo" required placeholder="Ex: Curso de Matemática Básica">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Categoria *</label>
                        <select class="form-control" name="categoria" required>
                            <option value="">Selecione...</option>
                            <option value="programacao">Programação</option>
                            <option value="matematica">Matemática</option>
                            <option value="concursos">Concursos</option>
                            <option value="idiomas">Idiomas</option>
                            <option value="design">Design</option>
                            <option value="marketing">Marketing</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Nível *</label>
                        <select class="form-control" name="nivel" required>
                            <option value="">Selecione...</option>
                            <option value="basico">Básico</option>
                            <option value="intermediario">Intermediário</option>
                            <option value="avancado">Avançado</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Professor</label>
                        <select class="form-control" name="professor_id" id="selectProfessor">
                            <option value="">Selecione...</option>
                        </select>
                    </div>
                    
                    <div class="form-group full-width">
                        <label class="form-label">Descrição *</label>
                        <textarea class="form-control" name="descricao" rows="3" required placeholder="Descreva o conteúdo e objetivos do curso"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">URL da Thumbnail</label>
                        <input type="url" class="form-control" name="thumbnail" placeholder="https://exemplo.com/imagem.jpg">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Tags (separadas por vírgula)</label>
                        <input type="text" class="form-control" name="tags" placeholder="matemática, básico, concurso">
                    </div>
                </div>

                <!-- Seção de Vídeos -->
                <div style="margin-top: 2rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h4 style="color: #374151;"><i class="fas fa-play" style="color: #7c3aed;"></i> Vídeos do Curso</h4>
                        <button type="button" class="btn-primary" onclick="adicionarVideo()">
                            <i class="fas fa-plus"></i> Adicionar Vídeo
                        </button>
                    </div>
                    
                    <div id="videosContainer" class="videos-container">
                        <i class="fas fa-video" style="font-size: 2rem; color: #7c3aed; margin-bottom: 1rem;"></i>
                        <p style="color: #6b7280;">Clique em "Adicionar Vídeo" para incluir aulas do YouTube</p>
                    </div>
                </div>

                <div style="display: flex; gap: 1rem; margin-top: 2rem; justify-content: flex-end;">
                    <button type="button" class="btn-danger" onclick="fecharModal()">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button type="submit" class="btn-primary" id="btnSalvar">
                        <i class="fas fa-save"></i> Salvar Curso
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Editar Curso -->
    <div class="modal" id="modalEditarCurso">
        <div class="modal-content" style="max-width: 900px;">
            <div class="modal-header">
                <h3><i class="fas fa-edit" style="color: #7c3aed;"></i> Editar Curso</h3>
                <button class="btn-close" onclick="fecharModalEdicao()">&times;</button>
            </div>
            
            <form id="formEditarCurso">
                <input type="hidden" id="editCursoId" name="curso_id">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Título do Curso *</label>
                        <input type="text" class="form-control" id="editTitulo" name="titulo" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Categoria *</label>
                        <select class="form-control" id="editCategoria" name="categoria" required>
                            <option value="">Selecione...</option>
                            <option value="programacao">Programação</option>
                            <option value="matematica">Matemática</option>
                            <option value="concursos">Concursos</option>
                            <option value="idiomas">Idiomas</option>
                            <option value="design">Design</option>
                            <option value="marketing">Marketing</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Nível *</label>
                        <select class="form-control" id="editNivel" name="nivel" required>
                            <option value="">Selecione...</option>
                            <option value="basico">Básico</option>
                            <option value="intermediario">Intermediário</option>
                            <option value="avancado">Avançado</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Professor</label>
                        <select class="form-control" id="editProfessor" name="professor_id">
                            <option value="">Selecione...</option>
                        </select>
                    </div>
                    
                    <div class="form-group full-width">
                        <label class="form-label">Descrição *</label>
                        <textarea class="form-control" id="editDescricao" name="descricao" rows="3" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">URL da Thumbnail</label>
                        <input type="url" class="form-control" id="editThumbnail" name="thumbnail">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Tags (separadas por vírgula)</label>
                        <input type="text" class="form-control" id="editTags" name="tags">
                    </div>
                </div>

                <!-- Seção de Vídeos com Ordenação -->
                <div style="margin-top: 2rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h4 style="color: #374151;">
                            <i class="fas fa-sort" style="color: #7c3aed;"></i> 
                            Vídeos do Curso (Arraste para reordenar)
                        </h4>
                        <button type="button" class="btn-primary" onclick="adicionarVideo()">
                            <i class="fas fa-plus"></i> Adicionar Vídeo
                        </button>
                    </div>
                           
                    <div id="videosEdicaoContainer" class="videos-container">
                        <p style="color: #6b7280;">Nenhum vídeo adicionado ainda</p>
                    </div>
                </div>

                <div style="display: flex; gap: 1rem; margin-top: 2rem; justify-content: flex-end;">
                    <button type="button" class="btn-danger" onclick="fecharModalEdicao()">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i> Salvar Alterações
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Adicionar Vídeo (COM IA GEMINI) -->
    <div class="modal" id="modalAdicionarVideo">
        <div class="modal-content" style="max-width: 700px;">
            <div class="modal-header">
                <h3><i class="fas fa-plus" style="color: #7c3aed;"></i> Adicionar Vídeo do YouTube</h3>
                <button class="btn-close" onclick="fecharModalVideo()">&times;</button>
            </div>
            
            <div id="formAdicionarVideo">
                <div class="form-group">
                    <label class="form-label">URL do YouTube *</label>
                    <input type="url" class="form-control" id="urlYoutube" required 
                           placeholder="https://www.youtube.com/watch?v=..." 
                           onpaste="setTimeout(extrairDadosVideo, 500)">
                    <small style="color: #7c3aed; font-size: 0.8rem; margin-top: 0.5rem; display: block;">
                        🎥 Título e duração serão carregados automaticamente
                    </small>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Título da Aula *</label>
                    <input type="text" class="form-control" id="tituloVideo" required placeholder="Nome da aula">
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Ordem</label>
                        <input type="number" class="form-control" id="ordemVideo" min="1" placeholder="1">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Duração</label>
                        <input type="text" class="form-control" id="duracaoVideo" placeholder="00:10:30">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Descrição da Aula</label>
                    <textarea class="form-control" id="descricaoVideo" rows="3" placeholder="Descreva o conteúdo desta aula"></textarea>
                </div>

                <!-- SEÇÃO: GERAÇÃO AUTOMÁTICA COM IA GEMINI -->
                <div style="background: linear-gradient(135deg, #fef7ff 0%, #fae8ff 100%); border: 2px solid #a855f7; border-radius: 12px; padding: 1.5rem; margin: 1.5rem 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h4 style="color: #7c3aed; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-brain"></i> Conteúdo Gerado com IA
                            <span style="background: linear-gradient(135deg, #a855f7, #7c3aed); color: white; padding: 0.3rem 0.8rem; border-radius: 12px; font-size: 0.75rem; font-weight: bold;">
                                🤖 GOOGLE GEMINI
                            </span>
                        </h4>
                        <button type="button" onclick="gerarConteudoIA()" class="btn-primary" id="btnGerarIA" 
                                style="background: linear-gradient(135deg, #a855f7, #7c3aed);">
                            <i class="fas fa-brain"></i> Gerar com Gemini
                        </button>
                    </div>
                    
                    <div id="statusIA" style="display: none; text-align: center; padding: 1rem; color: #7c3aed; background: #fefbff; border-radius: 8px; border: 1px solid #d8b4fe;">
                        <i class="fas fa-spinner fa-spin"></i> Gemini AI processando...
                    </div>
                    
                    <!-- Resumo Gerado -->
                    <div class="form-group">
                        <label for="resumo_video">📝 Resumo Automático</label>
                        <textarea class="form-control" id="resumo_video" name="resumo" rows="6" 
                                  placeholder="Clique em 'Gerar com Gemini' para criar um resumo automático com IA" readonly></textarea>
                    </div>
                    
                    <!-- Pontos Principais Gerados -->
                    <div class="form-group">
                        <label for="pontos_principais">🎯 Pontos Principais</label>
                        <textarea class="form-control" id="pontos_principais" name="pontos_principais" rows="4" 
                                  placeholder="Pontos principais serão gerados automaticamente" readonly></textarea>
                    </div>
                </div>

                <!-- SEÇÃO: EXERCÍCIOS GERADOS COM IA -->
                <div style="background: linear-gradient(135deg, #faf5ff 0%, #f3e8ff 100%); border: 2px solid #a855f7; border-radius: 12px; padding: 1.5rem; margin: 1.5rem 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h4 style="color: #7c3aed; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-brain"></i> Exercícios Inteligentes
                            <span id="exerciciosCount" style="background: #7c3aed; color: white; padding: 0.25rem 0.5rem; border-radius: 12px; font-size: 0.75rem;">0 exercícios</span>
                        </h4>
                        <button type="button" onclick="adicionarExercicioManual()" class="btn-primary" style="background: #7c3aed;">
                            <i class="fas fa-plus"></i> Adicionar Manual
                        </button>
                    </div>
                    
                    <div id="exercicios-container">
                        <div style="text-align: center; color: #7c3aed; padding: 2rem;">
                            <i class="fas fa-brain" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                            <p>Exercícios serão gerados automaticamente com base no conteúdo</p>
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 1rem; margin-top: 1.5rem; justify-content: flex-end;">
                    <button type="button" class="btn-danger" onclick="fecharModalVideo()">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button type="button" class="btn-primary" onclick="confirmarVideo()">
                        <i class="fas fa-check"></i> Adicionar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Variáveis globais
        let videosAdicionados = [];
        let videosEdicao = [];
        let videoIndex = 0;
        let cursoEdicaoId = null;
        let contadorExercicios = 0;

        // Inicialização
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🚀 Iniciando painel admin...');
            carregarCursos();
            carregarProfessores();
        });

        // Sistema de alertas
        function mostrarAlerta(mensagem, tipo = 'success') {
            document.querySelectorAll('.alert').forEach(alert => alert.remove());
            
            const alerta = document.createElement('div');
            alerta.className = `alert alert-${tipo}`;
            
            const icone = tipo === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-triangle';
            
            alerta.innerHTML = `
                <i class="${icone}"></i>
                <span>${mensagem}</span>
                <button onclick="this.parentElement.remove()" style="margin-left: auto; background: none; border: none; cursor: pointer; font-size: 1.2rem; color: inherit; padding: 0.25rem;">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            document.body.appendChild(alerta);
            
            setTimeout(() => {
                if (alerta.parentElement) {
                    alerta.remove();
                }
            }, 5000);
        }

        // Carregar cursos
        async function carregarCursos() {
            try {
                console.log('📚 Carregando cursos...');
                
                const loadingElement = document.getElementById('loadingCursos');
                const containerElement = document.getElementById('cursosContainer');
                
                if (loadingElement) loadingElement.style.display = 'block';
                if (containerElement) containerElement.style.display = 'none';
                
                const response = await fetch('../api/admin_cursos_gratuitos.php');
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const result = await response.json();
                
                if (result.success) {
                    exibirCursos(result.data);
                    
                    const totalElement = document.getElementById('totalCursos');
                    if (totalElement) {
                        totalElement.textContent = `${result.data.length} curso${result.data.length !== 1 ? 's' : ''}`;
                    }
                    
                    if (loadingElement) loadingElement.style.display = 'none';
                    if (containerElement) containerElement.style.display = 'block';
                } else {
                    throw new Error(result.error || 'Erro ao carregar cursos');
                }
            } catch (error) {
                console.error('❌ Erro ao carregar cursos:', error);
                const loadingElement = document.getElementById('loadingCursos');
                if (loadingElement) {
                    loadingElement.innerHTML = `
                        <div style="color: #ef4444; text-align: center;">
                            <i class="fas fa-exclamation-triangle" style="font-size: 2rem; margin-bottom: 1rem; display: block;"></i>
                            <h3>Erro ao carregar cursos</h3>
                            <p>${error.message}</p>
                            <button onclick="carregarCursos()" class="btn-primary" style="margin-top: 1rem;">
                                <i class="fas fa-redo"></i> Tentar Novamente
                            </button>
                        </div>
                    `;
                }
            }
        }

        // Carregar professores
        async function carregarProfessores() {
            try {
                const response = await fetch('../api/listar_professores.php');
                const result = await response.json();
                
                if (result.success) {
                    const selectNovo = document.getElementById('selectProfessor');
                    const selectEdit = document.getElementById('editProfessor');
                    
                    const options = '<option value="">Selecione...</option>' +
                        result.data.map(prof => `<option value="${prof.id}">${prof.nome}</option>`).join('');
                    
                    if (selectNovo) selectNovo.innerHTML = options;
                    if (selectEdit) selectEdit.innerHTML = options;
                }
            } catch (error) {
                console.error('⚠️ Erro ao carregar professores:', error);
            }
        }

        // Exibir cursos
        function exibirCursos(cursos) {
            const tbody = document.getElementById('cursosTable');
            if (!tbody) return;
            
            if (cursos.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 3rem; color: #6b7280;">
                            <i class="fas fa-video" style="font-size: 3rem; margin-bottom: 1rem; display: block; color: #a855f7;"></i>
                            <h3 style="margin-bottom: 0.5rem;">Nenhum curso cadastrado</h3>
                            <p>Clique em "Novo Curso" para começar</p>
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = cursos.map(curso => {
                const isAtivo = curso.ativo === 1 || curso.ativo === '1' || curso.ativo === true;
                
                // Função para gerar placeholder local
                const getImageSrc = (thumbnail) => {
                    if (thumbnail && thumbnail.trim() !== '') {
                        return thumbnail;
                    }
                    
                    const placeholderSVG = 'PHN2ZyB3aWR0aD0iNTAiIGhlaWdodD0iMzAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHJlY3Qgd2lkdGg9IjUwIiBoZWlnaHQ9IjMwIiByeD0iNCIgZmlsbD0iIzdjM2FlZCIvPjx0ZXh0IHg9IjI1IiB5PSIyMCIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZm9udC1zaXplPSIxNCIgZmlsbD0id2hpdGUiPkM8L3RleHQ+PC9zdmc+';
                    
                    return `data:image/svg+xml;base64,${placeholderSVG}`;
                };
                
                return `
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                               <img src="${getImageSrc(curso.thumbnail)}"
                                     style="width: 50px; height: 30px; border-radius: 6px; object-fit: cover; background: #7c3aed;"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                     alt="Thumbnail do curso">
                                <div style="width: 50px; height: 30px; border-radius: 6px; background: #7c3aed; display: none; align-items: center; justify-content: center; color: white; font-size: 14px;">C</div>
                                <div>
                                    <div style="font-weight: 600; color: #1f2937; margin-bottom: 0.25rem;">${curso.titulo}</div>
                                    <div style="font-size: 0.8rem; color: #6b7280; display: flex; align-items: center; gap: 0.5rem;">
                                        <i class="fas fa-user" style="color: #7c3aed;"></i>
                                        ${curso.professor_nome || 'Sem professor'}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="text-transform: capitalize; color: #374151; font-weight: 500;">
                                <i class="fas fa-tag" style="color: #7c3aed; margin-right: 0.5rem;"></i>
                                ${curso.categoria}
                            </span>
                        </td>
                        <td>
                            <span style="text-transform: capitalize; color: #374151; font-weight: 500;">
                                <i class="fas fa-signal" style="color: #7c3aed; margin-right: 0.5rem;"></i>
                                ${curso.nivel}
                            </span>
                        </td>
                        <td>
                            <span style="font-weight: 600; color: #7c3aed; display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-play-circle"></i>
                                ${curso.total_aulas || 0} 
                                <span style="font-weight: normal; color: #6b7280;">aula${(curso.total_aulas || 0) !== 1 ? 's' : ''}</span>
                            </span>
                        </td>
                        <td>
                            <span class="status-badge ${isAtivo ? 'status-ativo' : 'status-desativado'}">
                                ${isAtivo ? 'Ativo' : 'Desativado'}
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <label class="toggle-switch" title="${isAtivo ? 'Desativar' : 'Ativar'} curso">
                                    <input type="checkbox" ${isAtivo ? 'checked' : ''} 
                                           onchange="toggleStatus(${curso.id}, ${isAtivo})">
                                    <span class="toggle-slider"></span>
                                </label>
                                <button onclick="editarCurso(${curso.id})" class="btn-edit" title="Editar curso">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="excluirCurso(${curso.id})" class="btn-delete" title="Excluir curso">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // Toggle status
        async function toggleStatus(cursoId, statusAtual) {
            const checkbox = event.target;
            const originalState = checkbox.checked;
            
            try {
                console.log('Toggle para curso ID:', cursoId);
                
                checkbox.disabled = true;
                
                const response = await fetch('../api/toggle_status_curso.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        curso_id: cursoId
                    })
                });
                
                if (!response.ok) {
                    throw new Error(`Erro HTTP: ${response.status}`);
                }
                
                const result = await response.json();
                
                if (result.success) {
                    const acao = result.novo_status === 1 ? 'ativado' : 'desativado';
                    mostrarAlerta(`Curso ${acao} com sucesso!`, 'success');
                    
                    setTimeout(carregarCursos, 300);
                } else {
                    throw new Error(result.error);
                }
                
            } catch (error) {
                console.error('Erro no toggle:', error);
                checkbox.checked = originalState;
                mostrarAlerta('Erro ao alterar status: ' + error.message, 'error');
            } finally {
                checkbox.disabled = false;
            }
        }

        // Excluir curso
        async function excluirCurso(id) {
            if (confirm('⚠️ Tem certeza que deseja excluir este curso?\n\nEsta ação irá remover:\n• O curso completo\n• Todos os vídeos associados\n• Dados não podem ser recuperados')) {
                try {
                    const response = await fetch('../api/excluir_curso_gratuito.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ id: id })
                    });

                    const result = await response.json();
                    
                    if (result.success) {
                        mostrarAlerta('🗑️ Curso excluído com sucesso!', 'success');
                        carregarCursos();
                    } else {
                        throw new Error(result.error || 'Erro ao excluir');
                    }
                } catch (error) {
                    console.error('❌ Erro:', error);
                    mostrarAlerta('❌ Erro ao excluir curso: ' + error.message, 'error');
                }
            }
        }

        // Modal Novo Curso
        function abrirModalNovoCurso() {
            const modal = document.getElementById('modalNovoCurso');
            if (modal) {
                modal.style.display = 'flex';
                videosAdicionados = [];
                videoIndex = 0;
                const form = document.getElementById('formNovoCurso');
                if (form) form.reset();
                atualizarListaVideos();
            }
        }

        function fecharModal() {
            const modal = document.getElementById('modalNovoCurso');
            if (modal) {
                modal.style.display = 'none';
            }
        }

        // Editar curso
        async function editarCurso(id) {
            cursoEdicaoId = id;
            
            try {
                const response = await fetch(`../api/buscar_curso_edicao.php?id=${id}`);
                const result = await response.json();
                
                if (result.success) {
                    const curso = result.data;
                    
                    document.getElementById('editCursoId').value = curso.id;
                    document.getElementById('editTitulo').value = curso.titulo;
                    document.getElementById('editCategoria').value = curso.categoria;
                    document.getElementById('editNivel').value = curso.nivel;
                    document.getElementById('editProfessor').value = curso.professor_id || '';
                    document.getElementById('editDescricao').value = curso.descricao;
                    document.getElementById('editThumbnail').value = curso.thumbnail || '';
                    document.getElementById('editTags').value = curso.tags_string || '';
                    
                    videosEdicao = curso.videos || [];
                    atualizarListaVideosEdicao();
                    
                    document.getElementById('modalEditarCurso').style.display = 'flex';
                } else {
                    mostrarAlerta('❌ Erro ao carregar curso: ' + result.error, 'error');
                }
            } catch (error) {
                console.error('❌ Erro:', error);
                mostrarAlerta('❌ Erro de conexão', 'error');
            }
        }

        function fecharModalEdicao() {
            document.getElementById('modalEditarCurso').style.display = 'none';
            videosEdicao = [];
            cursoEdicaoId = null;
        }

        // Atualizar lista de vídeos edição
        function atualizarListaVideosEdicao() {
            const container = document.getElementById('videosEdicaoContainer');
            
            if (videosEdicao.length === 0) {
                container.innerHTML = `
                    <div style="text-align: center; color: #6b7280; padding: 2rem;">
                        <i class="fas fa-video" style="font-size: 2rem; margin-bottom: 1rem; color: #a855f7;"></i>
                        <p>Nenhum vídeo adicionado ainda</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = videosEdicao.map((video, index) => `
                <div class="video-item-sortable" draggable="true" data-video-id="${video.id}" data-index="${index}">
                    <div class="drag-handle">
                        <i class="fas fa-grip-vertical"></i>
                    </div>
                    <div class="video-thumbnail" style="background-image: url('${video.thumbnail || getVideoThumbnail(video)}');">
                        <i class="fas fa-play"></i>
                    </div>
                    <div class="video-info">
                        <h4>${video.titulo}</h4>
                        <span>
                            Ordem: <input type="number" value="${video.ordem}" min="1" 
                                         class="video-ordem-input" 
                                         onchange="atualizarOrdemVideo(${index}, this.value)">
                            • ${video.duracao || 'N/A'}
                        </span>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <button type="button" onclick="removerVideoEdicao(${index})" class="btn-delete" style="padding: 0.25rem 0.5rem;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `).join('');
            
            inicializarSortable();
        }

        // Função para obter thumbnail do vídeo
        function getVideoThumbnail(video) {
            if (video.thumbnail && video.thumbnail !== '') {
                return video.thumbnail;
            }
            
            if (video.video_id && video.video_id !== '') {
                return `https://img.youtube.com/vi/${video.video_id}/maxresdefault.jpg`;
            }
            
            const thumbnailSVG = 'PHN2ZyB3aWR0aD0iODAiIGhlaWdodD0iNDUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHJlY3Qgd2lkdGg9IjgwIiBoZWlnaHQ9IjQ1IiByeD0iNCIgZmlsbD0iIzdjM2FlZCIvPjx0ZXh0IHg9IjQwIiB5PSIyOCIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZm9udC1zaXplPSIxNCIgZmlsbD0id2hpdGUiPuKWtzwvdGV4dD48L3N2Zz4=';
            
            return `data:image/svg+xml;base64,${thumbnailSVG}`;
        }

        function inicializarSortable() {
            const container = document.getElementById('videosEdicaoContainer');
            let draggedElement = null;
            
            container.addEventListener('dragstart', function(e) {
                const item = e.target.closest('.video-item-sortable');
                if (item) {
                    draggedElement = item;
                    item.classList.add('dragging');
                    e.dataTransfer.effectAllowed = 'move';
                }
            });
            
            container.addEventListener('dragend', function(e) {
                const item = e.target.closest('.video-item-sortable');
                if (item) {
                    item.classList.remove('dragging');
                }
            });
            
            container.addEventListener('dragover', function(e) {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';
            });
            
            container.addEventListener('drop', function(e) {
                e.preventDefault();
                const targetElement = e.target.closest('.video-item-sortable');
                
                if (targetElement && draggedElement && targetElement !== draggedElement) {
                    const draggedIndex = parseInt(draggedElement.dataset.index);
                    const targetIndex = parseInt(targetElement.dataset.index);
                    
                    const draggedVideo = videosEdicao[draggedIndex];
                    videosEdicao.splice(draggedIndex, 1);
                    videosEdicao.splice(targetIndex, 0, draggedVideo);
                    
                    videosEdicao.forEach((video, index) => {
                        video.ordem = index + 1;
                    });
                    
                    atualizarListaVideosEdicao();
                    mostrarAlerta('📋 Ordem dos vídeos atualizada!', 'success');
                }
                
                draggedElement = null;
            });
        }

        function atualizarOrdemVideo(index, novaOrdem) {
            if (videosEdicao[index]) {
                videosEdicao[index].ordem = parseInt(novaOrdem);
                mostrarAlerta('✅ Ordem atualizada!', 'success');
            }
        }

        function removerVideoEdicao(index) {
            if (confirm('🗑️ Tem certeza que deseja remover este vídeo?')) {
                videosEdicao.splice(index, 1);
                atualizarListaVideosEdicao();
                mostrarAlerta('🗑️ Vídeo removido!', 'success');
            }
        }

        // Função de adicionar vídeo
        function adicionarVideo() {
            const modal = document.getElementById('modalAdicionarVideo');
            if (!modal) {
                console.error('❌ Modal de adicionar vídeo não encontrado');
                mostrarAlerta('Erro interno: Modal não encontrado', 'error');
                return;
            }
            
            console.log('🎬 Abrindo modal para adicionar vídeo');
            modal.style.display = 'flex';
            
            // Calcular próxima ordem com verificação
            let proximaOrdem = 1;
            if (cursoEdicaoId) {
                proximaOrdem = Math.max(videosEdicao.length, 0) + 1;
            } else {
                proximaOrdem = Math.max(videosAdicionados.length, 0) + 1;
            }
            
            // Verificar e definir valores dos campos com segurança
            const campos = [
                { id: 'ordemVideo', value: proximaOrdem, tipo: 'number' },
                { id: 'urlYoutube', value: '', tipo: 'text' },
                { id: 'tituloVideo', value: '', tipo: 'text' },
                { id: 'duracaoVideo', value: '', tipo: 'text' },
                { id: 'descricaoVideo', value: '', tipo: 'textarea' },
                { id: 'resumo_video', value: '', tipo: 'textarea' },
                { id: 'pontos_principais', value: '', tipo: 'textarea' }
            ];
            
            campos.forEach(campo => {
                const elemento = document.getElementById(campo.id);
                if (elemento) {
                    elemento.value = campo.value;
                    elemento.disabled = false;
                    elemento.readOnly = campo.id === 'resumo_video' || campo.id === 'pontos_principais';
                    
                    // Resetar placeholders específicos
                    if (campo.id === 'tituloVideo') {
                        elemento.placeholder = 'Nome da aula';
                    } else if (campo.id === 'duracaoVideo') {
                        elemento.placeholder = '00:10:30';
                    }
                } else {
                    console.warn(`⚠️ Elemento ${campo.id} não encontrado no DOM`);
                }
            });
            
            // Limpar exercícios
            const exerciciosContainer = document.getElementById('exercicios-container');
            if (exerciciosContainer) {
                exerciciosContainer.innerHTML = `
                    <div style="text-align: center; color: #7c3aed; padding: 2rem;">
                        <i class="fas fa-brain" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                        <p>Exercícios serão gerados automaticamente com base no conteúdo</p>
                    </div>
                `;
            }
            
            // Resetar contador
            contadorExercicios = 0;
            atualizarContadorExercicios();
            
            console.log('✅ Modal de vídeo aberto com ordem:', proximaOrdem);
        }

        function fecharModalVideo() {
            const modal = document.getElementById('modalAdicionarVideo');
            if (modal) {
                modal.style.display = 'none';
            }
        }

        // Função para extrair dados do YouTube
        async function extrairDadosVideo() {
            const urlInput = document.getElementById('urlYoutube');
            const tituloInput = document.getElementById('tituloVideo');
            const duracaoInput = document.getElementById('duracaoVideo');
            
            if (!urlInput || !urlInput.value) {
                console.log('⚠️ Campo URL não encontrado ou vazio');
                return;
            }
            
            const url = urlInput.value;
            const videoId = extrairVideoId(url);
            
            if (!videoId) {
                mostrarAlerta('❌ URL do YouTube inválida', 'error');
                return;
            }
            
            try {
                // Mostrar loading
                if (tituloInput) {
                    tituloInput.value = '🔄 Carregando...';
                    tituloInput.disabled = true;
                }
                if (duracaoInput) {
                    duracaoInput.value = '🔄 Carregando...';
                    duracaoInput.disabled = true;
                }
                
                console.log('🎥 Buscando dados do vídeo:', videoId);
                
                const response = await fetch(`../api/youtube_info.php?video_id=${videoId}`);
                
                if (!response.ok) {
                    throw new Error(`Erro HTTP: ${response.status}`);
                }
                
                const result = await response.json();
                
                if (result.success) {
                    // Sucesso - preencher campos
                    if (tituloInput && result.title && result.title !== 'Vídeo do YouTube') {
                        tituloInput.value = result.title;
                    } else if (tituloInput) {
                        tituloInput.value = '';
                        tituloInput.placeholder = 'Digite o título da aula manualmente';
                    }
                    
                    if (duracaoInput && result.duration && result.duration !== 'N/A') {
                        duracaoInput.value = result.duration;
                    } else if (duracaoInput) {
                        duracaoInput.value = '';
                        duracaoInput.placeholder = 'Digite a duração manualmente (ex: 10:30)';
                    }
                    
                    mostrarAlerta('🎥 Dados do vídeo carregados com sucesso!', 'success');
                    
                } else {
                    throw new Error(result.error || 'Vídeo não encontrado ou privado');
                }
                
            } catch (error) {
                console.error('⚠️ Erro ao buscar dados do YouTube:', error);
                
                // Resetar campos em caso de erro
                if (tituloInput) {
                    tituloInput.value = '';
                    tituloInput.placeholder = 'Digite o título da aula manualmente';
                }
                if (duracaoInput) {
                    duracaoInput.value = '';
                    duracaoInput.placeholder = 'Digite a duração manualmente (ex: 10:30)';
                }
                
                mostrarAlerta('⚠️ Não foi possível carregar dados automaticamente. Preencha manualmente.', 'error');
                
            } finally {
                // Reabilitar campos
                if (tituloInput) tituloInput.disabled = false;
                if (duracaoInput) duracaoInput.disabled = false;
            }
        }

        // Função para extrair ID do vídeo
        function extrairVideoId(url) {
            const patterns = [
                /(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/|youtube\.com\/v\/)([^&\n?#]+)/,
                /youtube\.com\/watch\?.*v=([^&\n?#]+)/,
                /youtu\.be\/([^&\n?#]+)/,
                /youtube\.com\/embed\/([^&\n?#]+)/,
                /youtube\.com\/v\/([^&\n?#]+)/,
                /youtube\.com\/shorts\/([^&\n?#]+)/
            ];
            
            for (let pattern of patterns) {
                const match = url.match(pattern);
                if (match && match[1]) {
                    const videoId = match[1].split('&')[0].split('?')[0];
                    
                    if (/^[a-zA-Z0-9_-]{11}$/.test(videoId)) {
                        return videoId;
                    }
                }
            }
            
            return null;
        }

        // FUNÇÕES DE IA GEMINI

        // Função principal para gerar conteúdo com IA Gemini
        async function gerarConteudoIA() {
            const titulo = document.getElementById('tituloVideo')?.value.trim();
            const descricao = document.getElementById('descricaoVideo')?.value.trim();
            
            if (!titulo) {
                mostrarAlerta('❌ Digite o título da aula antes de gerar conteúdo com IA', 'error');
                return;
            }
            
            const btnGerar = document.getElementById('btnGerarIA');
            const statusIA = document.getElementById('statusIA');
            const originalBtn = btnGerar.innerHTML;
            
            try {
                // Mostrar loading
                btnGerar.disabled = true;
                btnGerar.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Gerando com Gemini...';
                statusIA.style.display = 'block';
                statusIA.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 🤖 Gemini AI processando seu conteúdo...';
                
                console.log('🤖 Gerando conteúdo com Gemini AI para:', titulo);
                
                const response = await fetch('../api/gerar_conteudo_ia.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        tipo: 'completo',
                        titulo: titulo,
                        descricao: descricao
                    })
                });
                
                if (!response.ok) {
                    const errorText = await response.text();
                    throw new Error(`Erro HTTP ${response.status}: ${errorText}`);
                }
                
                const result = await response.json();
                
                if (result.success) {
                    // Preencher resumo
                    const resumoField = document.getElementById('resumo_video');
                    if (resumoField && result.data.resumo) {
                        resumoField.value = result.data.resumo;
                        resumoField.style.background = 'linear-gradient(135deg, #fef7ff 0%, #fae8ff 100%)';
                        resumoField.style.border = '2px solid #a855f7';
                        resumoField.readOnly = false;
                    }
                    
                    // Preencher pontos principais
                    const pontosField = document.getElementById('pontos_principais');
                    if (pontosField && result.data.pontos && result.data.pontos.length > 0) {
                        pontosField.value = result.data.pontos.join('\n');
                        pontosField.style.background = 'linear-gradient(135deg, #fef7ff 0%, #fae8ff 100%)';
                        pontosField.style.border = '2px solid #a855f7';
                        pontosField.readOnly = false;
                    }
                    
                    // Gerar exercícios
                    if (result.data.exercicios && result.data.exercicios.length > 0) {
                        preencherExerciciosGemini(result.data.exercicios);
                    }
                    
                    mostrarAlerta('🎉 Conteúdo gerado com sucesso pelo Gemini AI!', 'success');
                    
                    // Permitir edição dos campos
                    if (resumoField) resumoField.placeholder = 'Resumo gerado pelo Gemini - você pode editar';
                    if (pontosField) pontosField.placeholder = 'Pontos gerados pelo Gemini - você pode editar';
                    
                } else {
                    throw new Error(result.error || 'Erro desconhecido no Gemini AI');
                }
                
            } catch (error) {
                console.error('❌ Erro na geração com Gemini:', error);
                mostrarAlerta('❌ Erro ao gerar conteúdo: ' + error.message, 'error');
                
                // Resetar campos em caso de erro
                const resumoField = document.getElementById('resumo_video');
                const pontosField = document.getElementById('pontos_principais');
                
                if (resumoField) {
                    resumoField.placeholder = 'Erro na geração automática - digite manualmente';
                    resumoField.readOnly = false;
                }
                if (pontosField) {
                    pontosField.placeholder = 'Erro na geração automática - digite manualmente';
                    pontosField.readOnly = false;
                }
                
            } finally {
                btnGerar.disabled = false;
                btnGerar.innerHTML = originalBtn;
                statusIA.style.display = 'none';
            }
        }

        // Função para preencher exercícios gerados pelo Gemini
        function preencherExerciciosGemini(exercicios) {
            const container = document.getElementById('exercicios-container');
            container.innerHTML = '';
            contadorExercicios = 0;
            
            exercicios.forEach((exercicio, index) => {
                adicionarExercicioGemini(exercicio, index + 1);
            });
            
            atualizarContadorExercicios();
            
            // Efeito visual de sucesso
            container.style.background = 'linear-gradient(135deg, #faf5ff 0%, #f3e8ff 100%)';
            container.style.border = '2px solid #a855f7';
            
            // Scroll suave até os exercícios
            setTimeout(() => {
                container.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 300);
        }

        // Função para adicionar exercício gerado pelo Gemini
        function adicionarExercicioGemini(dadosExercicio, numero) {
            contadorExercicios++;
            const container = document.getElementById('exercicios-container');
            
            const exercicioHTML = `
                <div class="exercicio-form" id="exercicio-${contadorExercicios}" 
                     style="background: linear-gradient(135deg, #fef7ff 0%, #fae8ff 100%); border: 2px solid #a855f7; margin-bottom: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h5 style="color: #7c3aed; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-brain" style="color: #a855f7;"></i>
                            Exercício ${numero} 
                            <span style="background: linear-gradient(135deg, #a855f7, #7c3aed); color: white; padding: 0.3rem 0.6rem; border-radius: 12px; font-size: 0.7rem; font-weight: bold;">
                                🤖 GEMINI
                            </span>
                        </h5>
                        <button type="button" onclick="removerExercicio(${contadorExercicios})" class="btn-danger" style="padding: 0.25rem 0.5rem;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    
                    <div class="form-group">
                        <label style="color: #7c3aed; font-weight: 600;">📝 Questão *</label>
                        <textarea name="exercicios[${contadorExercicios}][questao]" class="form-control" rows="2" required
                                  style="background: #fefbff; border: 1px solid #d8b4fe;">${dadosExercicio.questao || ''}</textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label style="color: #7c3aed; font-weight: 600;">🅰️ Opção A *</label>
                            <input type="text" name="exercicios[${contadorExercicios}][opcao_a]" class="form-control" required
                                   style="background: #fefbff; border: 1px solid #d8b4fe;" value="${dadosExercicio.opcao_a || ''}">
                        </div>
                        <div class="form-group">
                            <label style="color: #7c3aed; font-weight: 600;">🅱️ Opção B *</label>
                            <input type="text" name="exercicios[${contadorExercicios}][opcao_b]" class="form-control" required
                                   style="background: #fefbff; border: 1px solid #d8b4fe;" value="${dadosExercicio.opcao_b || ''}">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label style="color: #7c3aed; font-weight: 600;">🅲 Opção C *</label>
                            <input type="text" name="exercicios[${contadorExercicios}][opcao_c]" class="form-control" required
                                   style="background: #fefbff; border: 1px solid #d8b4fe;" value="${dadosExercicio.opcao_c || ''}">
                        </div>
                        <div class="form-group">
                            <label style="color: #7c3aed; font-weight: 600;">🅳 Opção D *</label>
                            <input type="text" name="exercicios[${contadorExercicios}][opcao_d]" class="form-control" required
                                   style="background: #fefbff; border: 1px solid #d8b4fe;" value="${dadosExercicio.opcao_d || ''}">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label style="color: #7c3aed; font-weight: 600;">🅴 Opção E</label>
                            <input type="text" name="exercicios[${contadorExercicios}][opcao_e]" class="form-control"
                                   style="background: #fefbff; border: 1px solid #d8b4fe;" value="${dadosExercicio.opcao_e || ''}">
                        </div>
                        <div class="form-group">
                            <label style="color: #7c3aed; font-weight: 600;">
                                ✅ Resposta Correta * 
                                <span style="background: #22c55e; color: white; padding: 0.2rem 0.4rem; border-radius: 6px; font-size: 0.7rem;">
                                    ${dadosExercicio.resposta_correta?.toUpperCase() || '?'}
                                </span>
                            </label>
                            <select name="exercicios[${contadorExercicios}][resposta_correta]" class="form-control" required 
                                    style="background: #fefbff; border: 2px solid #22c55e;">
                                <option value="">Selecione</option>
                                <option value="a" ${dadosExercicio.resposta_correta === 'a' ? 'selected' : ''}>A</option>
                                <option value="b" ${dadosExercicio.resposta_correta === 'b' ? 'selected' : ''}>B</option>
                                <option value="c" ${dadosExercicio.resposta_correta === 'c' ? 'selected' : ''}>C</option>
                                <option value="d" ${dadosExercicio.resposta_correta === 'd' ? 'selected' : ''}>D</option>
                                <option value="e" ${dadosExercicio.resposta_correta === 'e' ? 'selected' : ''}>E</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label style="color: #7c3aed; font-weight: 600;">💡 Explicação Inteligente</label>
                        <textarea name="exercicios[${contadorExercicios}][explicacao]" class="form-control" rows="3"
                                  style="background: #fefbff; border: 1px solid #d8b4fe;">${dadosExercicio.explicacao || ''}</textarea>
                    </div>
                </div>
            `;
            
            container.insertAdjacentHTML('beforeend', exercicioHTML);
        }

        // Função para adicionar exercício manual
        function adicionarExercicioManual() {
            contadorExercicios++;
            const container = document.getElementById('exercicios-container');
            
            const exercicioHTML = `
                <div class="exercicio-form" id="exercicio-${contadorExercicios}">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h5 style="color: #374151; margin: 0;">Exercício ${contadorExercicios}</h5>
                        <button type="button" onclick="removerExercicio(${contadorExercicios})" class="btn-danger" style="padding: 0.25rem 0.5rem;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    
                    <div class="form-group">
                        <label>Questão *</label>
                        <textarea name="exercicios[${contadorExercicios}][questao]" class="form-control" rows="2" required
                                  placeholder="Digite a pergunta do exercício..."></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Opção A *</label>
                            <input type="text" name="exercicios[${contadorExercicios}][opcao_a]" class="form-control" required
                                   placeholder="Primeira alternativa">
                        </div>
                        <div class="form-group">
                            <label>Opção B *</label>
                            <input type="text" name="exercicios[${contadorExercicios}][opcao_b]" class="form-control" required
                                   placeholder="Segunda alternativa">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Opção C *</label>
                            <input type="text" name="exercicios[${contadorExercicios}][opcao_c]" class="form-control" required
                                   placeholder="Terceira alternativa">
                        </div>
                        <div class="form-group">
                            <label>Opção D *</label>
                            <input type="text" name="exercicios[${contadorExercicios}][opcao_d]" class="form-control" required
                                   placeholder="Quarta alternativa">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Opção E</label>
                            <input type="text" name="exercicios[${contadorExercicios}][opcao_e]" class="form-control"
                                   placeholder="Quinta alternativa (opcional)">
                        </div>
                        <div class="form-group">
                            <label>Resposta Correta *</label>
                            <select name="exercicios[${contadorExercicios}][resposta_correta]" class="form-control" required>
                                <option value="">Selecione</option>
                                <option value="a">A</option>
                                <option value="b">B</option>
                                <option value="c">C</option>
                                <option value="d">D</option>
                                <option value="e">E</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Explicação</label>
                        <textarea name="exercicios[${contadorExercicios}][explicacao]" class="form-control" rows="2"
                                  placeholder="Explique por que esta é a resposta correta..."></textarea>
                    </div>
                </div>
            `;
            
            container.insertAdjacentHTML('beforeend', exercicioHTML);
            atualizarContadorExercicios();
        }

        // Função para remover exercício
        function removerExercicio(id) {
            const exercicio = document.getElementById(`exercicio-${id}`);
            if (exercicio && confirm('Tem certeza que deseja remover este exercício?')) {
                exercicio.remove();
                atualizarContadorExercicios();
            }
        }

        // Função para atualizar contador de exercícios
        function atualizarContadorExercicios() {
            const total = document.querySelectorAll('.exercicio-form').length;
            const counter = document.getElementById('exerciciosCount');
            if (counter) {
                counter.textContent = `${total} exercício${total !== 1 ? 's' : ''}`;
            }
        }

        // Função para confirmar vídeo - ATUALIZADA
        function confirmarVideo() {
            const urlYoutube = document.getElementById('urlYoutube')?.value || '';
            const tituloVideo = document.getElementById('tituloVideo')?.value || '';
            const ordemVideo = document.getElementById('ordemVideo')?.value || '';
            const duracaoVideo = document.getElementById('duracaoVideo')?.value || '';
            const descricaoVideo = document.getElementById('descricaoVideo')?.value || '';
            const resumoVideo = document.getElementById('resumo_video')?.value || '';
            const pontosVideo = document.getElementById('pontos_principais')?.value || '';
            
            if (!urlYoutube || !tituloVideo) {
                mostrarAlerta('❌ URL e título são obrigatórios', 'error');
                return;
            }
            
            const videoId = extrairVideoId(urlYoutube);
            if (!videoId) {
                mostrarAlerta('❌ URL do YouTube inválida', 'error');
                return;
            }

            // Coletar exercícios (incluindo os gerados por IA)
            const exercicios = [];
            document.querySelectorAll('.exercicio-form').forEach((exercicioDiv, index) => {
                const questaoElement = exercicioDiv.querySelector('[name*="[questao]"]');
                const opcaoAElement = exercicioDiv.querySelector('[name*="[opcao_a]"]');
                const opcaoBElement = exercicioDiv.querySelector('[name*="[opcao_b]"]');
                const opcaoCElement = exercicioDiv.querySelector('[name*="[opcao_c]"]');
                const opcaoDElement = exercicioDiv.querySelector('[name*="[opcao_d]"]');
                const opcaoEElement = exercicioDiv.querySelector('[name*="[opcao_e]"]');
                const respostaElement = exercicioDiv.querySelector('[name*="[resposta_correta]"]');
                const explicacaoElement = exercicioDiv.querySelector('[name*="[explicacao]"]');

                if (questaoElement && opcaoAElement && opcaoBElement && opcaoCElement && opcaoDElement && respostaElement) {
                    const questao = questaoElement.value.trim();
                    const opcaoA = opcaoAElement.value.trim();
                    const opcaoB = opcaoBElement.value.trim();
                    const opcaoC = opcaoCElement.value.trim();
                    const opcaoD = opcaoDElement.value.trim();
                    const opcaoE = opcaoEElement ? opcaoEElement.value.trim() : '';
                    const respostaCorreta = respostaElement.value;
                    const explicacao = explicacaoElement ? explicacaoElement.value.trim() : '';

                    if (questao && respostaCorreta) {
                        exercicios.push({
                            questao,
                            opcao_a: opcaoA,
                            opcao_b: opcaoB,
                            opcao_c: opcaoC,
                            opcao_d: opcaoD,
                            opcao_e: opcaoE,
                            resposta_correta: respostaCorreta,
                            explicacao,
                            ordem: index + 1,
                            gerado_ia: exercicioDiv.querySelector('.fa-brain') ? true : false
                        });
                    }
                }
            });
            
            const video = {
                id: videoIndex++,
                url_youtube: urlYoutube,
                titulo: tituloVideo,
                ordem: ordemVideo || 1,
                duracao: duracaoVideo,
                descricao: descricaoVideo,
                video_id: videoId,
                thumbnail: `https://img.youtube.com/vi/${videoId}/maxresdefault.jpg`,
                resumo: resumoVideo,
                pontos_principais: pontosVideo,
                exercicios: exercicios,
                conteudo_ia: resumoVideo || pontosVideo || exercicios.length > 0
            };

            if (cursoEdicaoId) {
                videosEdicao.push(video);
                atualizarListaVideosEdicao();
            } else {
                videosAdicionados.push(video);
                atualizarListaVideos();
            }
            
            fecharModalVideo();
            
            const mensagem = video.conteudo_ia ? 
                '🎉 Vídeo com conteúdo IA adicionado com sucesso!' : 
                '✅ Vídeo adicionado com sucesso!';
            
            mostrarAlerta(mensagem, 'success');
        }

        function atualizarListaVideos() {
            const container = document.getElementById('videosContainer');
            if (!container) return;
            
            if (videosAdicionados.length === 0) {
                container.innerHTML = `
                    <div style="text-align: center; color: #6b7280;">
                        <i class="fas fa-video" style="font-size: 2rem; color: #7c3aed; margin-bottom: 1rem;"></i>
                        <p>Clique em "Adicionar Vídeo" para incluir aulas do YouTube</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = videosAdicionados.map(video => `
                <div class="video-item">
                    <div class="video-thumbnail" style="background-image: url('${video.thumbnail}');">
                        <i class="fas fa-play"></i>
                    </div>
                    <div class="video-info">
                        <h4>${video.titulo} ${video.conteudo_ia ? '<span style="background: #a855f7; color: white; padding: 0.2rem 0.4rem; border-radius: 6px; font-size: 0.6rem;">🤖 IA</span>' : ''}</h4>
                        <span>Aula ${video.ordem} • ${video.duracao || 'N/A'}</span>
                    </div>
                    <button class="btn-delete" onclick="removerVideo(${video.id})" title="Remover vídeo">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `).join('');
        }

        function removerVideo(videoId) {
            if (confirm('🗑️ Tem certeza que deseja remover este vídeo?')) {
                videosAdicionados = videosAdicionados.filter(v => v.id !== videoId);
                atualizarListaVideos();
                mostrarAlerta('🗑️ Vídeo removido', 'success');
            }
        }

        // Submeter formulários
        document.getElementById('formNovoCurso').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            try {
                const formData = new FormData(this);
                const cursoData = {
                    titulo: formData.get('titulo').trim(),
                    categoria: formData.get('categoria'),
                    nivel: formData.get('nivel'),
                    professor_id: formData.get('professor_id') || '',
                    descricao: formData.get('descricao').trim(),
                    thumbnail: formData.get('thumbnail') || '',
                    tags: formData.get('tags') || '',
                    videos: videosAdicionados
                };

                const submitBtn = document.getElementById('btnSalvar');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Salvando...';
                submitBtn.disabled = true;

                const response = await fetch('../api/salvar_curso_gratuito.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(cursoData)
                });

                const result = await response.json();
                
                if (result.success) {
                    mostrarAlerta('🎉 Curso cadastrado com sucesso!', 'success');
                    fecharModal();
                    carregarCursos();
                } else {
                    throw new Error(result.error || 'Erro desconhecido');
                }
            } catch (error) {
                console.error('❌ Erro:', error);
                mostrarAlerta('❌ Erro ao salvar curso: ' + error.message, 'error');
            } finally {
                const submitBtn = document.getElementById('btnSalvar');
                submitBtn.innerHTML = '<i class="fas fa-save"></i> Salvar Curso';
                submitBtn.disabled = false;
            }
        });

        document.getElementById('formEditarCurso').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            try {
                const formData = new FormData(this);
                const cursoData = {
                    curso_id: formData.get('curso_id'),
                    titulo: formData.get('titulo'),
                    categoria: formData.get('categoria'),
                    nivel: formData.get('nivel'),
                    professor_id: formData.get('professor_id') || null,
                    descricao: formData.get('descricao'),
                    thumbnail: formData.get('thumbnail') || null,
                    tags: formData.get('tags') || '',
                    videos: videosEdicao
                };

                const response = await fetch('../api/atualizar_curso.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(cursoData)
                });

                const result = await response.json();
                
                if (result.success) {
                    mostrarAlerta('🎉 Curso atualizado com sucesso!', 'success');
                    fecharModalEdicao();
                    carregarCursos();
                } else {
                    mostrarAlerta('❌ Erro ao atualizar curso: ' + result.error, 'error');
                }
            } catch (error) {
                console.error('❌ Erro:', error);
                mostrarAlerta('❌ Erro de conexão', 'error');
            }
        });

        // Fechar modais com ESC e clique fora
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal')) {
                e.target.style.display = 'none';
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal').forEach(modal => {
                    modal.style.display = 'none';
                });
            }
        });

        console.log('✅ Sistema de administração com IA Gemini carregado!');
    </script>
</body>
</html>
