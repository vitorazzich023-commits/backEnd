<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova tarefa | Tarefas de Estudo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="tema-<?= e(tema_atual()) ?>">
<?php require 'html/topo-html.php'; ?>

<main class="conteudo">
    <section class="cartao cartao-estreito">
        <h1>Nova tarefa</h1>

        <?php if (!empty($flash)): ?>
            <div class="alerta alerta-<?= e($flash['tipo']) ?>"><?= e($flash['mensagem']) ?></div>
        <?php endif; ?>

        <?php if (!empty($erros)): ?>
            <div class="alerta alerta-erro">
                <ul>
                    <?php foreach ($erros as $erro): ?>
                        <li><?= e($erro) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="nova_tarefa.php" class="formulario" novalidate>
            <label for="titulo">Título</label>
            <input type="text" id="titulo" name="titulo" value="<?= e($titulo) ?>">
            <small class="contador" id="contador-titulo"></small>

            <label for="disciplina">Disciplina</label>
            <input type="text" id="disciplina" name="disciplina" value="<?= e($disciplina) ?>">

            <label for="data_entrega">Data de entrega</label>
            <input type="date" id="data_entrega" name="data_entrega" value="<?= e($data_entrega) ?>">

            <label for="prioridade">Prioridade</label>
            <select id="prioridade" name="prioridade">
                <?php foreach ($prioridades as $p): ?>
                    <option value="<?= e($p) ?>" <?= $p === $prioridade ? 'selected' : '' ?>><?= e($p) ?></option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn">Salvar tarefa</button>
            <a href="painel.php" class="btn btn-secundario">Cancelar</a>
        </form>
    </section>
</main>

<script src="js/app.js"></script>
</body>
</html>
