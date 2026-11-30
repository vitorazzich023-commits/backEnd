
<!DOCTYPE html>

<!-- Informa que estamos utilizando HTML5 -->
<html lang="pt-BR">

<head>

    <!-- Permite utilizar acentos e caracteres especiais -->
    <meta charset="UTF-8">

    <!-- Adapta a página para celulares e diferentes tamanhos de tela -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Título que aparece na aba do navegador -->
    <title>Editar tarefa | Tarefas de Estudo</title>

    <!-- Conecta o arquivo CSS -->
    <link rel="stylesheet" href="css/style.css">

</head>


<?php

    // PEGA O TEMA ATUAL DO SITE.
    // A função retorna "claro" ou "escuro".
    $tema = tema_atual();

?>


<!--
    Adiciona a classe do tema ao body.

    Se $tema for "claro", teremos:
    class="tema-claro"

    Se $tema for "escuro", teremos:
    class="tema-escuro"
-->
<body class="tema-<?php echo $tema; ?>">


    <!--
        INCLUI O CABEÇALHO DO SITE.

        O arquivo topo-html.php contém elementos
        que aparecem no topo das páginas.
    -->
    <?php

        require 'html/topo-html.php';

    ?>


    <!-- CONTEÚDO PRINCIPAL DA PÁGINA -->
    <main class="conteudo">


        <!-- CARTÃO QUE CONTÉM O FORMULÁRIO -->
        <section class="cartao cartao-estreito">


            <!-- TÍTULO DA PÁGINA -->
            <h1>Editar tarefa</h1>


            <!--
                MENSAGEM DE AVISO OU SUCESSO.

                A variável $flash vem do arquivo editar_tarefa.php.

                Se ela não estiver vazia, mostramos uma mensagem.
            -->

            <?php

                if (!empty($flash)) {

            ?>

                    <!--
                        A classe da mensagem depende do tipo.

                        Por exemplo:
                        alerta-sucesso
                        alerta-erro
                    -->
                    <div class="alerta alerta-<?php echo htmlspecialchars($flash['tipo'], ENT_QUOTES, 'UTF-8'); ?>">

                        <!-- Mostra o texto da mensagem -->
                        <?php

                            echo htmlspecialchars($flash['mensagem'], ENT_QUOTES, 'UTF-8');

                        ?>

                    </div>

            <?php

                }

            ?>


            <!--
                VERIFICA SE EXISTEM ERROS.

                Se $erros tiver algum conteúdo,
                mostra uma lista com todos os erros.
            -->

            <?php

                if (!empty($erros)) {

            ?>

                    <!-- Caixa visual para destacar os erros -->
                    <div class="alerta alerta-erro">

                        <ul>

                            <?php

                                // Percorre a lista de erros.
                                foreach ($erros as $erro) {

                            ?>

                                    <!-- Mostra um erro por linha -->
                                    <li>

                                        <?php

                                            // Exibe o texto do erro com proteção.
                                            echo htmlspecialchars($erro, ENT_QUOTES, 'UTF-8');

                                        ?>

                                    </li>

                            <?php

                                }

                            ?>

                        </ul>

                    </div>

            <?php

                }

            ?>


            <!--
                FORMULÁRIO DE EDIÇÃO.

                method="POST":
                Envia os dados para o PHP utilizando POST.

                action:
                Define o arquivo que receberá os dados.

                O ID aparece na URL para identificar
                qual tarefa está sendo editada.

                novalidate:
                Desativa a validação automática do navegador.
            -->

            <form
                method="POST"
                action="editar_tarefa.php?id=<?php echo urlencode($id); ?>"
                class="formulario"
                novalidate
            >


                <!--
                    CAMPO OCULTO.

                    Não aparece visualmente para o usuário.

                    Serve para enviar o ID da tarefa junto
                    com os outros dados do formulário.
                -->

                <input
                    type="hidden"
                    name="id"
                    value="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>"
                >


                <!-- CAMPO TÍTULO -->

                <label for="titulo">Título</label>

                <!--
                    type="text":
                    Permite escrever um texto.

                    id="titulo":
                    Identifica o campo no HTML.

                    name="titulo":
                    Permite que o PHP receba o conteúdo
                    através de $_POST['titulo'].

                    value:
                    Preenche o campo com o título que já estava salvo.
                -->
                <input
                    type="text"
                    id="titulo"
                    name="titulo"
                    value="<?php echo htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8'); ?>"
                >


                <!--
                    Este elemento será utilizado pelo JavaScript
                    para mostrar a quantidade de caracteres do título.

                    O JavaScript encontra esse elemento pelo ID
                    contador-titulo.
                -->
                <small class="contador" id="contador-titulo"></small>


                <!-- CAMPO DISCIPLINA -->

                <label for="disciplina">Disciplina</label>

                <input
                    type="text"
                    id="disciplina"
                    name="disciplina"
                    value="<?php echo htmlspecialchars($disciplina, ENT_QUOTES, 'UTF-8'); ?>"
                >


                <!-- CAMPO DATA DE ENTREGA -->

                <label for="data_entrega">Data de entrega</label>

                <!--
                    type="date":
                    Mostra um campo próprio para escolher uma data.

                    O valor precisa estar no formato:
                    ANO-MÊS-DIA

                    Exemplo: 2026-11-30
                -->
                <input
                    type="date"
                    id="data_entrega"
                    name="data_entrega"
                    value="<?php echo htmlspecialchars($data_entrega, ENT_QUOTES, 'UTF-8'); ?>"
                >


                <!-- CAMPO PRIORIDADE -->

                <label for="prioridade">Prioridade</label>

                <!--
                    SELECT cria uma lista de opções.

                    A pessoa poderá escolher:
                    Baixa, Média ou Alta.
                -->
                <select id="prioridade" name="prioridade">


                    <?php

                        // Percorre todas as prioridades disponíveis.
                        foreach ($prioridades as $p) {

                            // Verifica se a prioridade atual
                            // é igual à prioridade salva na tarefa.

                            if ($p === $prioridade) {

                                // Se forem iguais, seleciona a opção.
                                $selecionado = "selected";

                            } else {

                                // Se forem diferentes, não seleciona.
                                $selecionado = "";

                            }

                    ?>

                            <!--
                                Cada repetição cria uma opção da lista.

                                value:
                                É o valor que será enviado ao PHP.

                                $selecionado:
                                Informa ao navegador se esta opção
                                deve começar selecionada.
                            -->
                            <option
                                value="<?php echo htmlspecialchars($p, ENT_QUOTES, 'UTF-8'); ?>"
                                <?php echo $selecionado; ?>
                            >

                                <!-- Texto que aparece para o usuário -->
                                <?php

                                    echo htmlspecialchars($p, ENT_QUOTES, 'UTF-8');

                                ?>

                            </option>

                    <?php

                        }

                    ?>

                </select>


                <!-- CAMPO STATUS -->

                <label for="status">Status</label>

                <select id="status" name="status">


                    <?php

                        // Percorre todos os status disponíveis.
                        foreach ($status_lista as $s) {

                            // Verifica se o status atual
                            // é igual ao status salvo na tarefa.

                            if ($s === $status) {

                                // Se forem iguais, seleciona a opção.
                                $selecionado = "selected";

                            } else {

                                // Caso contrário, deixa sem seleção.
                                $selecionado = "";

                            }

                    ?>

                            <!-- Cria uma opção para cada status -->
                            <option
                                value="<?php echo htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); ?>"
                                <?php echo $selecionado; ?>
                            >

                                <!-- Mostra o texto do status -->
                                <?php

                                    echo htmlspecialchars($s, ENT_QUOTES, 'UTF-8');

                                ?>

                            </option>

                    <?php

                        }

                    ?>

                </select>


                <!--
                    BOTÃO DE ENVIO.

                    Ao clicar, o formulário envia os dados
                    para editar_tarefa.php.
                -->
                <button type="submit" class="btn">
                    Salvar alterações
                </button>


                <!--
                    LINK PARA CANCELAR.

                    Ao clicar, volta para o painel sem enviar
                    as alterações do formulário.
                -->
                <a href="painel.php" class="btn btn-secundario">
                    Cancelar
                </a>


            </form>

        </section>

    </main>


    <!-- Conecta o JavaScript à página -->
    <script src="js/app.js"></script>


</body>
</html>
