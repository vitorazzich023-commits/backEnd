
<!DOCTYPE html>

<!-- Informa ao navegador que estamos utilizando HTML5 -->
<html lang="pt-BR">

<head>

    <!-- Permite utilizar acentos e caracteres especiais -->
    <meta charset="UTF-8">

    <!-- Adapta a página para celulares e diferentes tamanhos de tela -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Título que aparece na aba do navegador -->
    <title>Login | Tarefas de Estudo</title>

    <!-- Conecta o arquivo CSS, responsável pela aparência da página -->
    <link rel="stylesheet" href="css/style.css">

</head>


<!--
    Define o tema visual da página.

    tema_atual() é uma função PHP que retorna:
    "claro" ou "escuro".

    Assim, a classe será tema-claro ou tema-escuro.
-->
<body class="tema-<?php echo tema_atual(); ?>">


    <!--
        INCLUI O CABEÇALHO.

        O require carrega o conteúdo do arquivo topo-html.php
        nesta página.
    -->
    <?php

        require 'html/topo-html.php';

    ?>


    <!-- CONTEÚDO PRINCIPAL DA PÁGINA -->
    <main class="conteudo">


        <!-- CARTÃO QUE CONTÉM O FORMULÁRIO DE LOGIN -->
        <section class="cartao cartao-estreito">


            <!-- Título principal -->
            <h1>Entrar</h1>


            <!--
                MENSAGEM FLASH.

                A variável $flash pode conter uma mensagem
                de sucesso ou erro.

                Primeiro verificamos se ela não está vazia.
            -->

            <?php

                if (!empty($flash)) {

            ?>

                    <!--
                        A classe da mensagem depende do tipo recebido.

                        Exemplo:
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
                MENSAGENS DE ERRO DO LOGIN.

                Se o PHP encontrar algum problema,
                a variável $erros terá uma ou mais mensagens.

                Este trecho verifica se existem erros.
            -->

            <?php

                if (!empty($erros)) {

            ?>

                    <!-- Caixa que destaca os erros -->
                    <div class="alerta alerta-erro">

                        <ul>

                            <?php

                                // Percorre a lista de erros.
                                foreach ($erros as $erro) {

                            ?>

                                    <!-- Mostra um erro por linha -->
                                    <li>

                                        <?php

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
                FORMULÁRIO DE LOGIN.

                method="POST":
                Envia os dados através do método POST.

                action="login.php":
                Informa que os dados serão enviados para login.php.

                novalidate:
                Desativa a validação automática do navegador.
                O PHP será responsável por validar os dados.
            -->
            <form
                method="POST"
                action="login.php"
                class="formulario"
                novalidate
            >


                <!-- CAMPO DE E-MAIL -->

                <label for="email">E-mail</label>

                <!--
                    type="email":
                    Campo destinado ao preenchimento de e-mail.

                    id="email":
                    Identifica o campo no HTML.

                    name="email":
                    Permite que o PHP receba o conteúdo
                    através de $_POST['email'].

                    value:
                    Mantém o e-mail digitado anteriormente,
                    caso o login não seja realizado.
                -->
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                >


                <!-- CAMPO DE SENHA -->

                <label for="senha">Senha</label>

                <!--
                    type="password":
                    Esconde os caracteres digitados.

                    name="senha":
                    Permite que o PHP receba o conteúdo
                    através de $_POST['senha'].

                    Não colocamos value na senha por segurança.
                -->
                <input
                    type="password"
                    id="senha"
                    name="senha"
                >


                <!--
                    BOTÃO DE ENVIO.

                    type="submit":
                    Envia os dados do formulário para login.php.
                -->
                <button type="submit" class="btn">
                    Entrar
                </button>


            </form>


            <!--
                LINK PARA A TELA DE CADASTRO.

                Se a pessoa ainda não possui uma conta,
                pode clicar em Cadastre-se.
            -->
            <p>
                Não tem conta?
                <a href="cadastro.php">Cadastre-se</a>
            </p>


        </section>

    </main>


    <!-- Conecta o arquivo JavaScript à página -->
    <script src="js/app.js"></script>


</body>
</html>
