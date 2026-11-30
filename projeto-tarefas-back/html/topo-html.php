<?php $logado = isset($_SESSION['usuario_id']); ?>
<header class="topo">
    <a class="logo" href="<?= $logado ? 'painel.php' : 'login.php' ?>">Tarefas de Estudo</a>

    <nav class="menu">
        <?php if ($logado): ?>
            <span class="saudacao">Olá, <?= e($_SESSION['usuario_nome']) ?></span>
        <?php endif; ?>

        <a class="btn-tema" href="tema.php">
            <?= tema_atual() === 'escuro' ? 'Tema claro' : 'Tema escuro' ?>
        </a>

        <?php if ($logado): ?>
            <a class="btn-tema" href="logout.php">Sair</a>
        <?php endif; ?>
    </nav>
</header>
