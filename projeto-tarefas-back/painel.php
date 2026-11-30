
<?php

// =====================================================
// 1. CARREGAR FUNÇÕES GERAIS
// =====================================================

// Inclui o arquivo com as funções do sistema.
// Também inicia a sessão.
require_once 'funcoes.php';


// =====================================================
// 2. EXIGIR LOGIN
// =====================================================

// Verifica se existe um usuário conectado.

// Se não estiver logado, será redirecionado para login.php.

exigir_login();


// =====================================================
// 3. BUSCAR AS TAREFAS DO USUÁRIO
// =====================================================

// Cria um array vazio.
// Aqui vamos guardar somente as tarefas do usuário conectado.

$tarefas = [];


// Lê todas as tarefas que estão salvas no arquivo JSON.
// Depois percorre uma por uma.

foreach (ler_json(ARQUIVO_TAREFAS) as $tarefa) {


    // Verifica se a tarefa pertence ao usuário que está logado.
    //
    // $tarefa['usuario_id'] = ID do dono da tarefa.
    //
    // $_SESSION['usuario_id'] = ID do usuário conectado.

    if ($tarefa['usuario_id'] === $_SESSION['usuario_id']) {


        // Se os IDs forem iguais, significa que a tarefa
        // pertence ao usuário conectado.
        //
        // Então adicionamos essa tarefa ao array $tarefas.

        $tarefas[] = $tarefa;

    }

}



// =====================================================
// 4. ORDENAR AS TAREFAS PELA DATA DE ENTREGA
// =====================================================

// usort() organiza um array de acordo com uma comparação.
//
// Neste caso, vamos comparar a data de entrega de duas tarefas.
//
// A tarefa com a data mais próxima ficará primeiro.

usort($tarefas, function ($a, $b) {


    // Compara a data de entrega da tarefa A
    // com a data de entrega da tarefa B.
    //
    // strcmp() compara dois textos.
    //
    // Como as datas estão no formato ANO-MÊS-DIA,
    // a comparação em texto também funciona para ordená-las.

    return strcmp($a['data_entrega'], $b['data_entrega']);

});



// =====================================================
// 5. RECUPERAR MENSAGEM FLASH
// =====================================================

// Recupera uma mensagem temporária da sessão.
//
// Exemplo: "Tarefa criada!" ou "Tarefa atualizada!"

$flash = pegar_flash();



// =====================================================
// 6. CARREGAR O HTML
// =====================================================

// Inclui o arquivo responsável pela parte visual do painel.
//
// O HTML poderá utilizar a variável $tarefas
// para mostrar as tarefas do usuário.

require 'html/painel-html.php';

