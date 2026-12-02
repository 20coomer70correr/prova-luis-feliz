<?php require "proteger.php"; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Dia</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>


<header>
    <div class="header-info">
        <h1>Meu Dia</h1>
        <p>Organize suas tarefas e sua rotina.</p>
    </div>

    <div class="header-acoes">
        <button class="botao-tema" onclick="trocarTema()">
            🌙 / ☀️ Trocar tema
        </button>

        <a href="perfil.php">Meu perfil</a>
    </div>
</header>

<main>

    <section class="estatisticas">
        <div class="card">
            <h3>Total</h3>
            <p id="total">0</p>
        </div>
        <div class="card">
            <h3>Pendentes</h3>
            <p id="pendentes">0</p>
        </div>
        <div class="card">
            <h3>Concluídas</h3>
            <p id="concluidas">0</p>
        </div>
    </section>

    <section class="formulario">
        <h2>Adicionar tarefa</h2>

        <form id="formTarefa">
            <input type="text" id="titulo" placeholder="Nome da tarefa" required>
            <textarea id="descricao" placeholder="Descrição"></textarea>

            <select id="prioridade">
                <option value="Baixa">Baixa</option>
                <option value="Media" selected>Média</option>
                <option value="Alta">Alta</option>
            </select>

            <input type="date" id="data_prazo">
            <button type="submit">Adicionar</button>
        </form>
    </section>

    <section class="tarefas">
        <h2>Minhas tarefas</h2>
        <div id="listaTarefas">Carregando...</div>
    </section>

    <section class="feriados">
        <h2>Sugestão de atividade</h2>
        <div id="listaFeriados">Clique para receber uma ideia!</div>

        <button onclick="carregarFeriados()">Sugerir atividade</button>
        <button onclick="adicionarSugestao()">Adicionar às tarefas</button>
    </section>

</main>

<script src="temas.js"></script>
<script src="script.js"></script>

</body>
</html>
