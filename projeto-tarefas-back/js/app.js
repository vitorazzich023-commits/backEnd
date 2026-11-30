document.addEventListener('DOMContentLoaded', function () {
    contadorTitulo();
    esconderAlertas();
    filtrarTarefas();
});

function contadorTitulo() {
    var campo = document.getElementById('titulo');
    var contador = document.getElementById('contador-titulo');

    if (!campo || !contador) {
        return;
    }

    function atualizar() {
        var total = campo.value.length;
        contador.textContent = total + '/100';
        contador.classList.toggle('contador-excedido', total > 100);
    }

    atualizar();
    campo.addEventListener('input', atualizar);
}

function esconderAlertas() {
    var alertas = document.querySelectorAll('.alerta-sucesso');

    alertas.forEach(function (alerta) {
        setTimeout(function () {
            alerta.classList.add('oculto');
        }, 4000);
    });
}

function filtrarTarefas() {
    var selStatus = document.getElementById('filtro-status');
    var selPrioridade = document.getElementById('filtro-prioridade');
    var busca = document.getElementById('filtro-disciplina');

    if (!selStatus || !selPrioridade || !busca) {
        return;
    }

    var tarefas = document.querySelectorAll('.tarefa');
    var aviso = document.getElementById('sem-resultado');

    function aplicar() {
        var status = selStatus.value;
        var prioridade = selPrioridade.value;
        var texto = busca.value.trim().toLowerCase();
        var visiveis = 0;

        tarefas.forEach(function (tarefa) {
            var ok = (status === '' || tarefa.dataset.status === status)
                  && (prioridade === '' || tarefa.dataset.prioridade === prioridade)
                  && tarefa.dataset.disciplina.indexOf(texto) !== -1;

            tarefa.style.display = ok ? '' : 'none';
            if (ok) {
                visiveis++;
            }
        });

        if (aviso) {
            aviso.classList.toggle('oculto', visiveis > 0);
        }
    }

    selStatus.addEventListener('change', aplicar);
    selPrioridade.addEventListener('change', aplicar);
    busca.addEventListener('input', aplicar);
}
