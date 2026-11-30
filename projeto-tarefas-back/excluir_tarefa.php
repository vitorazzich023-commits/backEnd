
<?php

// =====================================================
// 1. CARREGAR FUNÇÕES GERAIS
// =====================================================

// Inclui as funções do sistema e inicia a sessão.
require_once 'funcoes.php';


// =====================================================
// 2. EXIGIR LOGIN
// =====================================================

// Verifica se existe um usuário conectado.
// Se não existir, redireciona para o login.

exigir_login();


// =====================================================
// 3. VERIFICAR SE O FORMULÁRIO FOI ENVIADO
// =====================================================

// A exclusão só pode acontecer quando recebermos
// os dados através do método POST.

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    // Se alguém tentar acessar este arquivo diretamente,
    // volta para o painel sem excluir nada.

    redirecionar('painel.php');

}


// =====================================================
// 4. RECEBER O ID DA TAREFA
// =====================================================

// Verifica se o formulário enviou o campo chamado id.

if (isset($_POST['id'])) {

    // Guarda o ID recebido.
    $id = $_POST['id'];

} else {

    // Se não recebeu o ID, deixa vazio.
    $id = '';

}


// Verifica se o ID está vazio.

if ($id === '') {

    // Se estiver vazio, mostra uma mensagem de erro.
    definir_flash('erro', 'Não foi possível identificar a tarefa.');

    // Volta para o painel.
    redirecionar('painel.php');

}



// =====================================================
// 5. LER AS TAREFAS DO ARQUIVO JSON
// =====================================================

// Lê todas as tarefas que estão salvas no JSON.

$tarefas = ler_json(ARQUIVO_TAREFAS);


// =====================================================
// 6. PROCURAR A TAREFA
// =====================================================

// Começa considerando que ainda não encontramos a tarefa.

$posicao = null;


// Percorre todas as tarefas existentes.
// $i representa a posição da tarefa no array.
// $tarefa representa os dados da tarefa atual.

foreach ($tarefas as $i => $tarefa) {


    // Verifica se os dados necessários existem.
    if (
        isset($tarefa['id']) &&
        isset($tarefa['usuario_id'])
    ) {


        // Verifica duas coisas:
        //
        // 1. Se o ID da tarefa é igual ao ID recebido.
        //
        // 2. Se a tarefa pertence ao usuário conectado.

        if (
            $tarefa['id'] === $id &&
            $tarefa['usuario_id'] === $_SESSION['usuario_id']
        ) {

            // Guarda a posição da tarefa no array.
            $posicao = $i;

            // Interrompe o foreach porque encontrou a tarefa.
            break;

        }

    }

}



// =====================================================
// 7. VERIFICAR SE A TAREFA FOI ENCONTRADA
// =====================================================

// Se $posicao continuar null, significa que não encontramos
// uma tarefa com esse ID pertencente ao usuário conectado.

if ($posicao === null) {

    definir_flash('erro', 'Tarefa não encontrada.');

    redirecionar('painel.php');

}



// =====================================================
// 8. EXCLUIR A TAREFA
// =====================================================

// unset() remove um elemento de um array.
//
// Aqui removemos a tarefa que está na posição encontrada.

unset($tarefas[$posicao]);


// Depois de remover um elemento, o array pode ficar
// com posições desorganizadas.
//
// array_values() reorganiza os índices começando do zero.

$tarefas = array_values($tarefas);



// =====================================================
// 9. SALVAR O JSON ATUALIZADO
// =====================================================

// Salva novamente o array de tarefas no arquivo JSON.
// Como a tarefa foi removida, ela não estará mais no arquivo.

salvar_json(ARQUIVO_TAREFAS, $tarefas);



// =====================================================
// 10. INFORMAR QUE A EXCLUSÃO DEU CERTO
// =====================================================

// Cria uma mensagem temporária de sucesso.

definir_flash('sucesso', 'Tarefa excluída com sucesso.');


// Volta para o painel.

redirecionar('painel.php');

