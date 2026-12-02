
const API = "tarefas.php";
let sugestao = "";

async function carregarTarefas() {
    const lista = document.getElementById("listaTarefas");

    try {
        const resposta = await fetch(API);
        const tarefas = await resposta.json();

        if (!resposta.ok) {
            throw new Error(tarefas.erro || "Erro ao carregar tarefas");
        }

        lista.innerHTML = "";

        if (tarefas.length === 0) {
            lista.innerHTML = "Nenhuma tarefa cadastrada.";
        }

        tarefas.forEach(tarefa => {
            lista.innerHTML += `
                <div class="tarefa ${Number(tarefa.concluida) ? "concluida" : ""}">
                    <h3>${tarefa.titulo}</h3>
                    <p>${tarefa.descricao || ""}</p>
                    <p>Prioridade: ${tarefa.prioridade}</p>
                    <p>Prazo: ${tarefa.data_prazo || "Não definido"}</p>

                    <div class="acoes">
                        <button onclick="concluirTarefa(${tarefa.id}, ${Number(tarefa.concluida) ? 0 : 1})">
                            ${Number(tarefa.concluida) ? "Reabrir" : "Concluir"}
                        </button>

                        <button class="excluir" onclick="excluirTarefa(${tarefa.id})">
                            Excluir
                        </button>
                    </div>
                </div>
            `;
        });

        atualizarEstatisticas(tarefas);

    } catch (erro) {
        lista.innerHTML = "Erro ao carregar tarefas: " + erro.message;
        console.error(erro);
    }
}

function atualizarEstatisticas(tarefas) {
    document.getElementById("total").textContent = tarefas.length;

    document.getElementById("concluidas").textContent =
        tarefas.filter(t => Number(t.concluida) === 1).length;

    document.getElementById("pendentes").textContent =
        tarefas.filter(t => Number(t.concluida) === 0).length;
}
document.getElementById("formTarefa").addEventListener("submit", async function(e) {
    e.preventDefault();

    const resposta = await fetch(API, {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({
            titulo: document.getElementById("titulo").value,
            descricao: document.getElementById("descricao").value,
            prioridade: document.getElementById("prioridade").value,
            data_prazo: document.getElementById("data_prazo").value
        })
    });

    const dados = await resposta.json();

    if (!resposta.ok) {
        alert(dados.erro || "Erro ao salvar tarefa");
        return;
    }

    this.reset();
    carregarTarefas();
});

async function concluirTarefa(id, concluida) {
    await fetch(API, {
        method: "PUT",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({id, concluida})
    });

    carregarTarefas();
}

async function excluirTarefa(id) {
    if (!confirm("Deseja excluir esta tarefa?")) return;

    await fetch(API, {
        method: "DELETE",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({id})
    });

    carregarTarefas();
}
async function carregarFeriados() {
    try {
        const resposta = await fetch("feriados.php");
        const dados = await resposta.json();

        sugestao = dados.activity;
        document.getElementById("listaFeriados").textContent =
            sugestao || "Não foi possível buscar uma sugestão.";

    } catch (erro) {
        document.getElementById("listaFeriados").textContent =
            "Erro ao buscar sugestão.";
    }
}
async function adicionarSugestao() {
    if (!sugestao) return;

    const resposta = await fetch(API, {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({
            titulo: sugestao,
            prioridade: "Media"
        })
    });

    if (resposta.ok) {
        carregarTarefas();
        alert("Atividade adicionada!");
    }
}

carregarTarefas();


