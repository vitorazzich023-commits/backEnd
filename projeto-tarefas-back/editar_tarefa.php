
<?php

// =====================================================
// 1. INICIAR O ARQUIVO
// =====================================================

// Inclui as funções gerais do sistema.
require_once 'funcoes.php';

// Verifica se o usuário está logado.
exigir_login();


// =====================================================
// 2. RECEBER O ID DA TAREFA
// =====================================================

// Primeiro verifica se existe um ID na URL (GET).

if (isset($_GET['id'])) {

    // Se existir, pega o ID da URL.
    $id = $_GET['id'];

} 
// Se não existir na URL, verifica se veio pelo formulário (POST).
elseif (isset($_POST['id'])) {

    $id = $_POST['id'];

} 
else {

    // Se não encontrar ID em nenhum dos lugares, deixa vazio.
    $id = '';

}


// =====================================================
// 3. CARREGAR AS TAREFAS
// =====================================================

// Lê todas as tarefas que estão salvas no arquivo JSON.
$tarefas = ler_json(ARQUIVO_TAREFAS);


// =====================================================
// 4. PROCURAR A TAREFA QUE SERÁ EDITADA
// =====================================================

// Começa sem nenhuma posição definida.
$posicao = null;


// FOREACH percorre todas as tarefas.
//
// $i representa a posição da tarefa no array.
// $t representa os dados da tarefa atual.

foreach ($tarefas as $i => $t) {

    // Verifica duas coisas:
    //
    // 1. Se o ID da tarefa é igual ao ID recebido.
    // 2. Se a tarefa pertence ao usuário que está logado.

    if (
        isset($t['id']) &&
        isset($t['usuario_id']) &&
        $t['id'] === $id &&
        $t['usuario_id'] === $_SESSION['usuario_id']
    ) {

        // Guarda a posição da tarefa dentro do array.
        $posicao = $i;

        // BREAK interrompe o FOREACH.
        // Não precisamos continuar procurando.
        break;

    }

}


// =====================================================
// 5. VERIFICAR SE A TAREFA FOI ENCONTRADA
// =====================================================

// Se $posicao continuar sendo null,
// significa que não encontramos a tarefa.

if ($posicao === null) {

    // Cria uma mensagem de erro.
    definir_flash('erro', 'Tarefa não encontrada.');

    // Volta para o painel.
    redirecionar('painel.php');

}


// =====================================================
// 6. CARREGAR AS OPÇÕES DOS CAMPOS
// =====================================================

// Pega as prioridades permitidas.
$prioridades = PRIORIDADES;

// Pega os status permitidos.
$status_lista = STATUS;


// =====================================================
// 7. PREENCHER AS VARIÁVEIS COM OS DADOS ANTIGOS
// =====================================================

// Cria um array vazio para guardar possíveis erros.
$erros = [];

// Preenche os campos com as informações
// que já estavam cadastradas naquela tarefa.

$titulo = $tarefas[$posicao]['titulo'];

$disciplina = $tarefas[$posicao]['disciplina'];

$data_entrega = $tarefas[$posicao]['data_entrega'];

$prioridade = $tarefas[$posicao]['prioridade'];

$status = $tarefas[$posicao]['status'];


// =====================================================
// 8. VERIFICAR SE O FORMULÁRIO FOI ENVIADO
// =====================================================

// Verifica se o formulário foi enviado pelo método POST.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    // =================================================
    // 9. RECEBER OS NOVOS DADOS DO FORMULÁRIO
    // =================================================

    // Recebe o título.
    if (isset($_POST['titulo'])) {

        $titulo = trim($_POST['titulo']);

    } else {

        $titulo = '';

    }


    // Recebe a disciplina.
    if (isset($_POST['disciplina'])) {

        $disciplina = trim($_POST['disciplina']);

    } else {

        $disciplina = '';

    }


    // Recebe a data de entrega.
    if (isset($_POST['data_entrega'])) {

        $data_entrega = trim($_POST['data_entrega']);

    } else {

        $data_entrega = '';

    }


    // Recebe a prioridade.
    if (isset($_POST['prioridade'])) {

        $prioridade = $_POST['prioridade'];

    } else {

        $prioridade = '';

    }


    // Recebe o status.
    if (isset($_POST['status'])) {

        $status = $_POST['status'];

    } else {

        $status = '';

    }


    // =================================================
    // 10. VALIDAR O TÍTULO
    // =================================================

    // Verifica se o título está vazio.
    if ($titulo === '') {

        $erros[] = 'O título é obrigatório.';

    }

    // Se não estiver vazio, verifica o tamanho.
    elseif (mb_strlen($titulo) > 100) {

        $erros[] = 'O título pode ter no máximo 100 caracteres.';

    }


    // =================================================
    // 11. VALIDAR A DISCIPLINA
    // =================================================

    if ($disciplina === '') {

        $erros[] = 'Informe a disciplina.';

    }


    // =================================================
    // 12. VALIDAR A DATA DE ENTREGA
    // =================================================

    // Começa considerando a data inválida.
    $data_ok = false;

    // Verifica se a data está no formato ANO-MÊS-DIA.
    // Exemplo: 2026-11-30.

    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $data_entrega) === 1) {

        // Separa a data em três partes.
        $partes = explode('-', $data_entrega);

        // Verifica se o dia, mês e ano formam
        // uma data existente no calendário.

        $data_ok = checkdate(
            (int) $partes[1],
            (int) $partes[2],
            (int) $partes[0]
        );

    }

    // Se a data não for válida, adiciona um erro.
    if (!$data_ok) {

        $erros[] = 'A data de entrega é inválida.';

    }


    // =================================================
    // 13. VALIDAR A PRIORIDADE
    // =================================================

    // Verifica se a prioridade escolhida existe
    // dentro da lista de prioridades permitidas.

    if (!in_array($prioridade, PRIORIDADES, true)) {

        $erros[] = 'Escolha uma prioridade válida (Baixa, Média ou Alta).';

    }


    // =================================================
    // 14. VALIDAR O STATUS
    // =================================================

    // Verifica se o status escolhido está na lista permitida.

    if (!in_array($status, $status_lista, true)) {

        $erros[] = 'Escolha um status válido.';

    }


    // =================================================
    // 15. VERIFICAR SE EXISTEM ERROS
    // =================================================

    // Se o array de erros estiver vazio,
    // significa que todos os campos passaram pela validação.

    if (empty($erros)) {


        // =============================================
        // 16. ATUALIZAR OS DADOS DA TAREFA
        // =============================================

        // Acessa a tarefa encontrada anteriormente
        // usando a posição guardada em $posicao.

        // Substitui os dados antigos pelos novos.

        $tarefas[$posicao]['titulo'] = $titulo;

        $tarefas[$posicao]['disciplina'] = $disciplina;

        $tarefas[$posicao]['data_entrega'] = $data_entrega;

        $tarefas[$posicao]['prioridade'] = $prioridade;

        $tarefas[$posicao]['status'] = $status;


        // =============================================
        // 17. SALVAR AS ALTERAÇÕES
        // =============================================

        // Salva novamente todas as tarefas no arquivo JSON.
        salvar_json(ARQUIVO_TAREFAS, $tarefas);


        // =============================================
        // 18. MOSTRAR MENSAGEM E REDIRECIONAR
        // =============================================

        // Cria uma mensagem de sucesso.
        definir_flash('sucesso', 'Tarefa atualizada!');

        // Volta para o painel.
        redirecionar('painel.php');

    }

}


// =====================================================
// 19. RECUPERAR MENSAGEM FLASH
// =====================================================

// Recupera uma possível mensagem temporária da sessão.
$flash = pegar_flash();


// =====================================================
// 20. CARREGAR O HTML
// =====================================================

// Abre a parte visual da página de edição.
// As variáveis criadas neste arquivo estarão disponíveis
// dentro do arquivo HTML incluído.

require 'html/editar_tarefa-html.php';

