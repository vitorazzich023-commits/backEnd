
<?php

// =====================================================
// 1. INICIAR O ARQUIVO
// =====================================================

// Inclui o arquivo que contém as funções gerais do sistema.
require_once 'funcoes.php';

// Verifica se o usuário está logado.
// Se não estiver, será enviado para login.php.
exigir_login();


// =====================================================
// 2. VARIÁVEIS INICIAIS
// =====================================================

// Pega a lista de prioridades permitidas.
$prioridades = PRIORIDADES;

// Cria um array vazio para guardar possíveis erros.
$erros = [];

// Define os valores iniciais dos campos.
$titulo = '';
$disciplina = '';
$data_entrega = '';
$prioridade = 'Média';


// =====================================================
// 3. VERIFICAR SE O FORMULÁRIO FOI ENVIADO
// =====================================================

// Verifica se o formulário foi enviado pelo método POST.
// POST é utilizado para enviar informações de formulários.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    // =================================================
    // 4. RECEBER OS DADOS DO FORMULÁRIO
    // =================================================

    // Verifica se o campo título foi enviado.
    if (isset($_POST['titulo'])) {

        // trim() remove espaços desnecessários do início e do fim.
        $titulo = trim($_POST['titulo']);

    } else {

        // Se não foi enviado, deixa vazio.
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


    // =================================================
    // 5. VALIDAR O TÍTULO
    // =================================================

    // Verifica se o título está vazio.
    if ($titulo === '') {

        $erros[] = 'O título é obrigatório.';

    }

    // Se não estiver vazio, verifica se tem mais de 100 caracteres.
    elseif (mb_strlen($titulo) > 100) {

        $erros[] = 'O título pode ter no máximo 100 caracteres.';

    }


    // =================================================
    // 6. VALIDAR A DISCIPLINA
    // =================================================

    // Verifica se a disciplina está vazia.
    if ($disciplina === '') {

        $erros[] = 'Informe a disciplina.';

    }


    // =================================================
    // 7. VALIDAR A DATA DE ENTREGA
    // =================================================

    // Começa considerando que a data é inválida.
    $data_ok = false;

    // Verifica se a data está no formato ANO-MÊS-DIA.
    // Exemplo: 2026-11-30.

    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $data_entrega) === 1) {

        // Separa a data em três partes.
        // Exemplo: 2026-11-30.

        $partes = explode('-', $data_entrega);

        // $partes[0] = ano
        // $partes[1] = mês
        // $partes[2] = dia

        // Verifica se o dia, mês e ano formam uma data existente.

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
    // 8. VALIDAR A PRIORIDADE
    // =================================================

    // Verifica se a prioridade escolhida existe
    // dentro da lista de prioridades permitidas.

    if (!in_array($prioridade, PRIORIDADES, true)) {

        $erros[] = 'Escolha uma prioridade válida (Baixa, Média ou Alta).';

    }


    // =================================================
    // 9. VERIFICAR SE EXISTEM ERROS
    // =================================================

    // Se o array de erros estiver vazio,
    // significa que todos os campos passaram pela validação.

    if (empty($erros)) {


        // =============================================
        // 10. SALVAR A NOVA TAREFA
        // =============================================

        // Lê as tarefas que já estão salvas no arquivo JSON.
        $tarefas = ler_json(ARQUIVO_TAREFAS);


        // Adiciona uma nova tarefa ao final do array.
        $tarefas[] = [

            // Cria um identificador único para a tarefa.
            'id' => uniqid(),

            // Guarda o ID do usuário que está criando a tarefa.
            'usuario_id' => $_SESSION['usuario_id'],

            // Guarda as informações recebidas do formulário.
            'titulo' => $titulo,
            'disciplina' => $disciplina,
            'data_entrega' => $data_entrega,
            'prioridade' => $prioridade,

            // Toda tarefa nova começa como pendente.
            'status' => 'Pendente'

        ];


        // Salva todas as tarefas novamente no arquivo JSON.
        salvar_json(ARQUIVO_TAREFAS, $tarefas);


        // =============================================
        // 11. MOSTRAR MENSAGEM E REDIRECIONAR
        // =============================================

        // Cria uma mensagem de sucesso na sessão.
        definir_flash('sucesso', 'Tarefa criada!');

        // Envia o usuário de volta para o painel.
        redirecionar('painel.php');

    }

}


// =====================================================
// 12. RECUPERAR MENSAGEM FLASH
// =====================================================

// Pega uma possível mensagem que foi guardada na sessão.
// Neste caso, normalmente não haverá mensagem ao abrir
// a página de cadastro.

$flash = pegar_flash();


// =====================================================
// 13. CARREGAR O HTML
// =====================================================

// Inclui o arquivo responsável pela parte visual da página.
// As variáveis $titulo, $erros, $prioridade etc.
// poderão ser utilizadas dentro desse arquivo.

require 'html/nova_tarefa-html.php';

