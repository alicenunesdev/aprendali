<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Responder Questões</title>
  <link rel="stylesheet" href="assets/style.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"/>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #ffffff;
    color: #2c3e50;
    line-height: 1.6;
    margin: 0;
    padding-top: 0px;
    min-height: 100vh;
  }

  .main-container {
    display: flex;
    justify-content: center;
    padding: 15px;
  }

  .popup {
    background: #ffffff;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    max-width: 700px;
    width: 100%;
    animation: slideIn 0.5s ease-out;
    border: 1px solid #e3f2fd;
  }

  @keyframes slideIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
  }

  h3 {
    text-align: center;
    margin-bottom: 20px;
    color: #1976d2;
    font-size: clamp(1.25rem, 4vw, 1.75rem);
  }

  .filtros-container {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
    flex-wrap: wrap;
    align-items: end;
  }

  .filtro-grupo {
    display: flex;
    flex-direction: column;
    gap: 5px;
    flex: 1;
    min-width: 140px;
  }

  .filtro-grupo label {
    font-weight: 500;
    color: #495057;
    font-size: 0.9rem;
  }

  .filtro-grupo select {
    padding: 8px 12px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    background: white;
    font-size: 0.9rem;
    transition: border-color 0.3s;
    width: 100%;
  }

  .filtro-grupo select:focus {
    outline: none;
    border-color: #1976d2;
  }

  .filtros-botoes {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
  }

  .btn-filtrar, .btn-limpar {
    padding: 8px 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.3s;
    font-size: 0.9rem;
    white-space: nowrap;
  }

  .btn-filtrar {
    background: #1976d2;
    color: white;
  }

  .btn-filtrar:hover {
    background: #1565c0;
    transform: translateY(-1px);
  }

  .btn-limpar {
    background: #6c757d;
    color: white;
  }

  .btn-limpar:hover {
    background: #5a6268;
    transform: translateY(-1px);
  }

  #lista-questoes {
    max-height: 60vh;
    overflow-y: auto;
    padding-right: 5px;
  }

  #lista-questoes::-webkit-scrollbar {
    width: 6px;
  }

  #lista-questoes::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
  }

  #lista-questoes::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
  }

  #lista-questoes::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
  }

  #lista-questoes button {
    width: 100%;
    margin: 5px 0;
    padding: 15px;
    border: none;
    border-radius: 10px;
    background: #1e40af;
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
    text-align: left;
    position: relative;
    font-size: clamp(0.9rem, 2.5vw, 1rem);
  }

  #lista-questoes button:hover {
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(30, 64, 175, 0.3);
  }

  .questao-info {
    font-size: clamp(0.75rem, 2vw, 0.8rem);
    opacity: 0.9;
    margin-top: 8px;
    line-height: 1.4;
  }

  .questao-texto {
    margin: 20px 0;
    font-size: clamp(1rem, 3vw, 1.1rem);
    font-weight: 500;
    line-height: 1.5;
    word-wrap: break-word;
  }

  .resposta-btn {
    display: block;
    width: 100%;
    margin: 8px 0;
    padding: 15px;
    border-radius: 10px;
    border: none;
    background: rgba(37, 99, 235, 0.6);
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
    text-align: left;
    font-size: clamp(0.9rem, 2.5vw, 1rem);
    line-height: 1.4;
    position: relative;
    word-wrap: break-word;
  }

  .resposta-btn:hover {
    background: rgba(37, 99, 235, 0.8);
    transform: translateY(-1px);
  }

  .resposta-btn:active {
    transform: translateY(0);
  }

  .resposta-correta {
    background: #d4edda !important;
    border: 2px solid #28a745 !important;
    color: #155724 !important;
  }

  .resposta-errada {
    background: #f8d7da !important;
    border: 2px solid #dc3545 !important;
    color: #721c24 !important;
  }

  .descricao {
    margin-top: 15px;
    padding: 15px;
    background: #f8f9fa;
    border-left: 4px solid #007bff;
    border-radius: 8px;
    font-size: clamp(0.9rem, 2.5vw, 0.95rem);
    line-height: 1.6;
    word-wrap: break-word;
  }

  .loading {
    text-align: center;
    color: #007bff;
    font-weight: 500;
    margin-top: 20px;
    font-size: clamp(0.9rem, 2.5vw, 1rem);
  }

  .no-questions {
    text-align: center;
    color: #6c757d;
    font-style: italic;
    margin: 20px 0;
    padding: 30px 20px;
    background: #f8f9fa;
    border-radius: 10px;
    border: 1px dashed #dee2e6;
    font-size: clamp(0.9rem, 2.5vw, 1rem);
  }

  .error-message {
    text-align: center;
    color: #dc3545;
    font-weight: 500;
    margin: 20px 0;
    padding: 20px;
    background: #f8d7da;
    border-radius: 10px;
    border: 1px solid #f5c6cb;
    font-size: clamp(0.9rem, 2.5vw, 1rem);
  }

  .questao-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 20px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
    border: 1px solid #e9ecef;
    flex-wrap: wrap;
    gap: 15px;
  }

  .questao-header h4 {
    margin: 0;
    color: #1976d2;
    font-size: clamp(1.1rem, 3vw, 1.25rem);
  }

  .questao-meta {
    display: flex;
    gap: 15px;
    font-size: clamp(0.8rem, 2vw, 0.9rem);
    color: #6c757d;
    flex-wrap: wrap;
  }

  .meta-item {
    display: flex;
    align-items: center;
    gap: 5px;
    white-space: nowrap;
  }

  #btn-voltar {
    margin-top: 20px;
    padding: 12px 20px;
    font-size: clamp(0.9rem, 2.5vw, 1rem);
    border-radius: 8px;
    transition: all 0.3s;
  }

  #btn-voltar:hover {
    transform: translateY(-1px);
  }

  /* Responsividade para tablets */
  @media (max-width: 992px) {
    .popup {
      padding: 25px;
      margin: 10px;
    }

    .filtros-container {
      gap: 10px;
    }

    .questao-header {
      flex-direction: column;
      align-items: stretch;
      gap: 10px;
    }

    .questao-meta {
      justify-content: flex-start;
      gap: 12px;
    }
  }

  /* Responsividade para smartphones */
  @media (max-width: 768px) {
    body {
      padding-top: 10px;
    }

    .main-container {
      padding: 10px;
    }

    .popup {
      padding: 20px;
      border-radius: 15px;
      margin: 5px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .filtros-container {
      flex-direction: column;
      align-items: stretch;
      gap: 15px;
    }

    .filtro-grupo {
      min-width: auto;
    }

    .filtros-botoes {
      justify-content: center;
      margin-top: 10px;
    }

    .btn-filtrar, .btn-limpar {
      flex: 1;
      min-width: 100px;
    }

    #lista-questoes {
      max-height: 50vh;
    }

    #lista-questoes button {
      padding: 12px;
      margin: 8px 0;
    }

    .questao-info {
      margin-top: 6px;
    }

    .questao-header {
      padding: 15px;
      flex-direction: column;
      text-align: center;
    }

    .questao-meta {
      justify-content: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .meta-item {
      font-size: 0.8rem;
    }

    .resposta-btn {
      padding: 12px;
      margin: 6px 0;
    }

    .descricao {
      padding: 12px;
      margin-top: 12px;
    }
  }

  /* Responsividade para telas muito pequenas */
  @media (max-width: 480px) {
    .popup {
      padding: 15px;
      margin: 5px;
    }

    h3 {
      margin-bottom: 15px;
    }

    .filtros-botoes {
      flex-direction: column;
    }

    .btn-filtrar, .btn-limpar {
      width: 100%;
    }

    #lista-questoes button {
      padding: 10px;
    }

    .questao-header {
      padding: 12px;
    }

    .questao-meta {
      gap: 8px;
    }

    .meta-item {
      font-size: 0.75rem;
    }

    .resposta-btn {
      padding: 10px;
    }

    .descricao {
      padding: 10px;
    }

    #btn-voltar {
      padding: 10px 15px;
    }
  }

  /* Melhorias para acessibilidade */
  @media (prefers-reduced-motion: reduce) {
    * {
      animation-duration: 0.01ms !important;
      animation-iteration-count: 1 !important;
      transition-duration: 0.01ms !important;
    }
  }

  /* Modo escuro (se suportado pelo sistema) */
  @media (prefers-color-scheme: dark) {
    body {
      background: #ffffff;
      color: #2c3e50;
    }

    .popup {
      background: #ffffff;
      border: 1px solid #e3f2fd;
      color: #2c3e50;
    }

    .questao-header {
      background: #f8f9fa;
      border: 1px solid #e9ecef;
    }

    .filtro-grupo select {
      background: white;
      color: #2c3e50;
      border: 2px solid #e9ecef;
    }

    .descricao {
      background: #f8f9fa;
      color: #2c3e50;
    }

    .no-questions {
      background: #f8f9fa;
      border: 1px dashed #dee2e6;
      color: #6c757d;
    }
  }

  /* Otimizações para toque */
  @media (hover: none) and (pointer: coarse) {
    .resposta-btn, #lista-questoes button, .btn-filtrar, .btn-limpar {
      min-height: 48px;
    }

    .resposta-btn:hover, #lista-questoes button:hover {
      transform: none;
    }
  }
</style>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    let questoes = [];
    let indice = 0;
    let filtros = {};

    function carregarFiltros() {
      fetch('carregar_filtros.php')
        .then(res => res.json())
        .then(data => {
          if (data.error) {
            console.error('Erro ao carregar filtros:', data.error);
            return;
          }
          
          filtros = data;
          montarFiltros();
        })
        .catch(error => {
          console.error('Erro ao carregar filtros:', error);
        });
    }

    function montarFiltros() {
      const selectMateria = document.getElementById('filtro-materia');
      const selectCurso = document.getElementById('filtro-curso');
      
      // Limpar options existentes
      selectMateria.innerHTML = '<option value="">Todas as matérias</option>';
      selectCurso.innerHTML = '<option value="">Todos os cursos</option>';
      
      // Adicionar matérias
      filtros.materias.forEach(materia => {
        const option = document.createElement('option');
        option.value = materia;
        option.textContent = materia;
        selectMateria.appendChild(option);
      });
      
      // Adicionar cursos
      filtros.cursos.forEach(curso => {
        const option = document.createElement('option');
        option.value = curso.id;
        option.textContent = curso.nome;
        selectCurso.appendChild(option);
      });
    }

    function carregarQuestoes() {
      document.querySelector('.loading').style.display = 'block';
      
      const materiaFiltro = document.getElementById('filtro-materia').value;
      const cursoFiltro = document.getElementById('filtro-curso').value;
      
      let url = 'carregar_questoes.php?';
      const params = new URLSearchParams();
      
      if (materiaFiltro) params.append('materia', materiaFiltro);
      if (cursoFiltro) params.append('curso_id', cursoFiltro);
      
      fetch(url + params.toString())
        .then(res => res.json())
        .then(data => {
          document.querySelector('.loading').style.display = 'none';
          
          // Verificar se há erro na resposta
          if (data.error) {
            mostrarErro(data.error);
            return;
          }
          
          questoes = data;
          
          if (questoes.length === 0) {
            mostrarSemQuestoes();
          } else {
            montarListaQuestoes();
          }
        })
        .catch(error => {
          console.error('Erro ao carregar questões:', error);
          document.querySelector('.loading').style.display = 'none';
          mostrarErro('Erro ao carregar questões. Tente novamente.');
        });
    }

    function limparFiltros() {
      document.getElementById('filtro-materia').value = '';
      document.getElementById('filtro-curso').value = '';
      carregarQuestoes();
    }

    function mostrarErro(mensagem) {
      const lista = document.getElementById('lista-questoes');
      lista.innerHTML = `<div class="error-message"><i class="fas fa-exclamation-triangle"></i> ${mensagem}</div>`;
    }

    function mostrarSemQuestoes() {
      const lista = document.getElementById('lista-questoes');
      lista.innerHTML = `
        <div class="no-questions">
          <i class="fas fa-info-circle"></i><br>
          Nenhuma questão encontrada com os filtros aplicados.<br>
          <small>Tente alterar os filtros ou entre em contato com seu professor.</small>
        </div>
      `;
    }

    function montarListaQuestoes() {
      const lista = document.getElementById('lista-questoes');
      lista.innerHTML = '';
      questoes.forEach((q, i) => {
        const botao = document.createElement('button');
        botao.innerHTML = `
          <div>Questão ${i + 1}: ${q.pergunta.slice(0, 60)}...</div>
          <div class="questao-info">
            <i class="fas fa-book"></i> ${q.curso_nome || 'Curso'} 
            ${q.materia ? `| <i class="fas fa-tag"></i> ${q.materia}` : ''} 
            | <i class="fas fa-signal"></i> ${q.dificuldade || 'N/A'}
          </div>
        `;
        botao.onclick = () => {
          indice = i;
          mostrarQuestao();
        };
        lista.appendChild(botao);
      });
    }

    function mostrarQuestao() {
      const q = questoes[indice];
      
      // Mostrar header da questão
      const header = document.getElementById('questao-header');
      header.innerHTML = `
        <div>
          <h4 style="margin: 0; color: #1976d2;">Questão ${indice + 1} de ${questoes.length}</h4>
        </div>
        <div class="questao-meta">
          <div class="meta-item">
            <i class="fas fa-book"></i>
            <span>${q.curso_nome || 'Curso'}</span>
          </div>
          ${q.materia ? `
            <div class="meta-item">
              <i class="fas fa-tag"></i>
              <span>${q.materia}</span>
            </div>
          ` : ''}
          <div class="meta-item">
            <i class="fas fa-signal"></i>
            <span>${q.dificuldade || 'N/A'}</span>
          </div>
        </div>
      `;
      
      document.getElementById("pergunta").textContent = q.pergunta;
      document.getElementById("descricao").textContent = "";

      ['A', 'B', 'C', 'D'].forEach(letra => {
        const btn = document.getElementById(`resposta_${letra}`);
        btn.textContent = `${letra}) ${q[`resposta_${letra}`]}`;
        btn.className = 'resposta-btn';
        btn.onclick = () => verificarResposta(letra, q.resposta_correta, q.descricao);
      });
      
      // Esconder lista de questões e mostrar questão
      document.getElementById('lista-questoes').style.display = 'none';
      document.getElementById('area-questao').style.display = 'block';
      document.getElementById('btn-voltar').style.display = 'inline-block';
    }

    function voltarLista() {
      document.getElementById('lista-questoes').style.display = 'block';
      document.getElementById('area-questao').style.display = 'none';
      document.getElementById('btn-voltar').style.display = 'none';
    }

    function verificarResposta(selecionada, correta, descricao) {
      ['A', 'B', 'C', 'D'].forEach(letra => {
        const btn = document.getElementById(`resposta_${letra}`);
        if (letra === correta.toUpperCase()) {
          btn.classList.add('resposta-correta');
        } else if (letra === selecionada) {
          btn.classList.add('resposta-errada');
        }
        btn.onclick = null;
      });
      document.getElementById("descricao").textContent = descricao;
    }

    document.addEventListener("DOMContentLoaded", () => {
      carregarFiltros();
      carregarQuestoes();
    });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
  <?php include 'menu.php'; ?>
  <div class="container py-4">
  <div class="popup mx-auto">
    <h3>Questões do Curso</h3>

    <!-- Filtros -->
    <div class="filtros-container">
      <div class="filtro-grupo">
        <label for="filtro-materia">Matéria:</label>
        <select id="filtro-materia" class="form-select">
          <option value="">Todas as matérias</option>
        </select>
      </div>

      <div class="filtro-grupo">
        <label for="filtro-curso">Curso:</label>
        <select id="filtro-curso" class="form-select">
          <option value="">Todos os cursos</option>
        </select>
      </div>

      <div class="filtros-botoes">
        <button class="btn-filtrar" onclick="carregarQuestoes()">
          <i class="fas fa-filter"></i> Filtrar
        </button>
        <button class="btn-limpar" onclick="limparFiltros()">
          <i class="fas fa-times"></i> Limpar
        </button>
      </div>
    </div>

    <!-- Lista de questões -->
    <div id="lista-questoes"></div>

    <!-- Área da questão individual -->
    <div id="area-questao" style="display: none;">
      <div id="questao-header" class="questao-header"></div>

      <div id="pergunta" class="questao-texto">Selecione uma questão acima.</div>

      <button id="resposta_A" class="resposta-btn">A</button>
      <button id="resposta_B" class="resposta-btn">B</button>
      <button id="resposta_C" class="resposta-btn">C</button>
      <button id="resposta_D" class="resposta-btn">D</button>

      <div class="descricao" id="descricao"></div>
    </div>

    <button id="btn-voltar" class="btn btn-outline-primary mt-3" onclick="voltarLista()" style="display: none;">
      <i class="fas fa-arrow-left"></i> Voltar à lista
    </button>

    <div class="loading text-center text-primary fw-bold mt-4" style="display:none;">
      <i class="fas fa-spinner fa-spin"></i> Carregando questões...
    </div>
  </div>
</div>
  </div>
</body>
</html>