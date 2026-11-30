<?php
$classe_prioridade = ['Baixa' => 'prioridade-baixa', 'Média' => 'prioridade-media', 'Alta' => 'prioridade-alta'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel | Tarefas de Estudo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="tema-<?= tema_atual() ?>">
<?php require 'html/topo-html.php'; ?>

<main class="conteudo">
    <h1>Minhas tarefas</h1>

    <?php if (!empty($flash)): ?>
        <div class="alerta alerta-<?= $flash['tipo'] ?>"><?= $flash['mensagem'] ?></div>
    <?php endif; ?>

    <div class="barra-acoes">
        <div class="filtro">
            <label for="filtro-status">Status</label>
            <select id="filtro-status">
                <option value="">Todos</option>
                <?php foreach (STATUS as $s): ?>
                    <option value="<?= $s ?>"><?= $s ?></option>
                <?php endforeach; ?>
            </select>

            <label for="filtro-prioridade">Prioridade</label>
            <select id="filtro-prioridade">
                <option value="">Todas</option>
                <?php foreach (PRIORIDADES as $p): ?>
                    <option value="<?= $p ?>"><?= $p ?></option>
                <?php endforeach; ?>
            </select>

            <label for="filtro-disciplina">Disciplina</label>
            <input type="text" id="filtro-disciplina" placeholder="Buscar...">
        </div>

        <a href="nova_tarefa.php" class="btn">Nova tarefa</a>
    </div>

    <?php if (empty($tarefas)): ?>
        <p class="vazio">Você ainda não tem tarefas. Crie a primeira!</p>
    <?php else: ?>
        <div class="lista-tarefas">
            <?php foreach ($tarefas as $t): ?>
                <article class="tarefa <?= $classe_prioridade[$t['prioridade']] ?? '' ?> <?= $t['status'] === 'Concluída' ? 'concluida' : '' ?>"
                         data-status="<?= $t['status'] ?>"
                         data-prioridade="<?= $t['prioridade'] ?>"
                         data-disciplina="<?= mb_strtolower($t['disciplina']) ?>">
                    <div>
                        <h2><?= $t['titulo'] ?></h2>
                        <p><?= $t['disciplina'] ?> · entrega em <?= date('d/m/Y', strtotime($t['data_entrega'])) ?></p>
                        <p>Prioridade: <?= $t['prioridade'] ?> · <?= $t['status'] ?></p>
                    </div>
                    <!-- Botão para editar a tarefa -->
                    <a href="editar_tarefa.php?id=<?php echo $t['id']; ?>" class="btn btn-secundario">
                        Editar tarefa
                    </a>


                    <form action="excluir_tarefa.php" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta tarefa?');">

                        <!-- Envia o ID da tarefa que será excluída -->
                        <input type="hidden" name="id" value="<?php echo $t['id']; ?>">

                        <!-- Botão que envia o formulário -->
                        <button type="submit" class="btn btn-excluir">
                            Excluir tarefa
                        </button>

                    </form>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="vazio oculto" id="sem-resultado">Nenhuma tarefa com esses filtros.</p>
    <?php endif; ?>
</main>

<script src="js/app.js"></script>
</body>
</html>
