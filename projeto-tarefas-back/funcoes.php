
<?php

// =====================================================
// 1. INICIAR SESSÃO
// =====================================================

// Permite armazenar informações do usuário durante a navegação.
// Exemplo: ID do usuário logado e mensagens temporárias.

session_start();


// =====================================================
// 2. CONSTANTES
// =====================================================

// Caminho dos arquivos JSON.
// __DIR__ representa a pasta onde este arquivo está localizado.

const ARQUIVO_USUARIOS = __DIR__ . '/dados/usuarios.json';

const ARQUIVO_TAREFAS = __DIR__ . '/dados/tarefas.json';


// Lista de prioridades permitidas.
const PRIORIDADES = ['Baixa', 'Média', 'Alta'];

// Lista de status permitidos.
const STATUS = ['Pendente', 'Concluída'];


// =====================================================
// 3. FUNÇÃO: LER JSON
// =====================================================

// Recebe o caminho de um arquivo JSON.
// Lê seu conteúdo e transforma em um ARRAY PHP.

function ler_json(string $arquivo): array
{

    // Verifica se o arquivo existe.
    if (!file_exists($arquivo)) {

        // Se não existir, retorna um array vazio.
        return [];

    }


    // Lê o conteúdo do arquivo.
    $texto = file_get_contents($arquivo);


    // Transforma o texto JSON em um array PHP.
    $dados = json_decode($texto, true);


    // Verifica se o resultado é um array.
    if (!is_array($dados)) {

        // Se não for, retorna um array vazio.
        return [];

    }


    // Retorna os dados encontrados.
    return $dados;

}



// =====================================================
// 4. FUNÇÃO: SALVAR JSON
// =====================================================

// Recebe um caminho de arquivo e um array.
// Transforma o array em JSON e salva no arquivo.

function salvar_json(string $arquivo, array $dados): void
{

    // Transforma o array PHP em texto JSON.
    // JSON_PRETTY_PRINT organiza o arquivo.
    // JSON_UNESCAPED_UNICODE mantém os acentos.

    $texto = json_encode(
        $dados,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );


    // Salva o conteúdo dentro do arquivo JSON.
    file_put_contents($arquivo, $texto, LOCK_EX);

}



// =====================================================
// 5. FUNÇÃO: REDIRECIONAR
// =====================================================

// Recebe uma URL e envia o usuário para outra página.

function redirecionar(string $url): void
{

    // Envia o comando de redirecionamento ao navegador.
    header('Location: ' . $url);

    // Interrompe a execução do PHP.
    exit;

}



// =====================================================
// 6. FUNÇÃO: DEFINIR MENSAGEM FLASH
// =====================================================

// Recebe o tipo e o texto de uma mensagem.
// Guarda essas informações na sessão.

function definir_flash(string $tipo, string $mensagem): void
{

    // Cria um array com o tipo e a mensagem.
    $_SESSION['flash'] = [
        'tipo' => $tipo,
        'mensagem' => $mensagem
    ];

}



// =====================================================
// 7. FUNÇÃO: PEGAR MENSAGEM FLASH
// =====================================================

// Recupera uma mensagem armazenada na sessão.
// Depois de recuperar, apaga a mensagem.

function pegar_flash(): ?array
{

    // Verifica se existe uma mensagem na sessão.
    if (isset($_SESSION['flash'])) {

        // Se existir, copia a mensagem.
        $flash = $_SESSION['flash'];

    } else {

        // Se não existir, define como null.
        $flash = null;

    }


    // Apaga a mensagem da sessão.
    unset($_SESSION['flash']);


    // Retorna a mensagem encontrada.
    return $flash;

}



// =====================================================
// 8. FUNÇÃO: TEMA ATUAL
// =====================================================

// Verifica qual tema o usuário escolheu.
// Pode retornar claro ou escuro.

function tema_atual(): string
{

    // Verifica se existe um cookie chamado tema.
    if (isset($_COOKIE['tema'])) {

        // Se existir, pega o valor do cookie.
        $tema = $_COOKIE['tema'];

    } else {

        // Se não existir, utiliza o tema claro.
        $tema = 'claro';

    }


    // Verifica se o tema escolhido é escuro.
    if ($tema === 'escuro') {

        return 'escuro';

    } else {

        return 'claro';

    }

}



// =====================================================
// 9. FUNÇÃO: EXIGIR LOGIN
// =====================================================

// Verifica se existe um usuário conectado.
// Se não existir, redireciona para a página de login.

function exigir_login(): void
{

    // Verifica se existe o ID do usuário na sessão.
    if (!isset($_SESSION['usuario_id'])) {

        // Se não existir, manda o usuário para o login.
        redirecionar('login.php');

    }

}

