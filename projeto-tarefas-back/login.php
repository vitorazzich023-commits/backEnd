
<?php

// =====================================================
// 1. CARREGAR FUNÇÕES GERAIS
// =====================================================

// Inclui as funções e inicia a sessão.
require_once 'funcoes.php';


// =====================================================
// 2. VERIFICAR SE O USUÁRIO JÁ ESTÁ LOGADO
// =====================================================

// Verifica se existe um ID de usuário na sessão.
if (isset($_SESSION['usuario_id'])) {

    // Se já estiver logado, não precisa acessar o login novamente.
    // Redireciona diretamente para o painel.
    redirecionar('painel.php');

}


// =====================================================
// 3. VARIÁVEIS INICIAIS
// =====================================================

// Array que vai guardar possíveis mensagens de erro.
$erros = [];


// Guarda o e-mail digitado.
// Começa vazio.
$email = '';


// Guarda a senha digitada.
// Começa vazia.
$senha = '';



// =====================================================
// 4. VERIFICAR SE O FORMULÁRIO FOI ENVIADO
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    // =================================================
    // 5. RECEBER OS DADOS DO FORMULÁRIO
    // =================================================

    // Verifica se o campo e-mail foi enviado.
    if (isset($_POST['email'])) {

        // Pega o e-mail e remove espaços do início e do final.
        $email = trim($_POST['email']);

    } else {

        // Se não foi enviado, deixa vazio.
        $email = '';

    }


    // Verifica se o campo senha foi enviado.
    if (isset($_POST['senha'])) {

        // Pega a senha exatamente como foi digitada.
        // Não usamos trim porque espaços podem fazer parte da senha.
        $senha = $_POST['senha'];

    } else {

        // Se não foi enviada, deixa vazia.
        $senha = '';

    }



    // =================================================
    // 6. PROCURAR O USUÁRIO PELO E-MAIL
    // =================================================

    // Começa considerando que nenhum usuário foi encontrado.
    $encontrado = null;


    // Lê os usuários salvos no JSON e percorre cada um.
    foreach (ler_json(ARQUIVO_USUARIOS) as $usuario) {


        // Compara o e-mail digitado com o e-mail cadastrado.
        // strtolower transforma os dois em letras minúsculas.
        // Isso evita diferenças entre letras maiúsculas e minúsculas.

        if (strtolower($usuario['email']) === strtolower($email)) {

            // Se encontrar um e-mail igual, guarda os dados do usuário.
            $encontrado = $usuario;

            // Interrompe o foreach porque já encontrou o usuário.
            break;

        }

    }



    // =================================================
    // 7. CONFERIR A SENHA
    // =================================================

    // Primeiro verifica se encontrou algum usuário.
    //
    // Depois verifica se a senha digitada corresponde
    // ao hash de senha que está salvo no JSON.

    if ($encontrado !== null && password_verify($senha, $encontrado['senha'])) {


        // =================================================
        // 8. CRIAR A SESSÃO DE LOGIN
        // =================================================

        // Gera um novo identificador para a sessão.
        // Isso aumenta a segurança após o login.
        session_regenerate_id(true);


        // Guarda o ID do usuário na sessão.
        $_SESSION['usuario_id'] = $encontrado['id'];


        // Guarda o nome do usuário na sessão.
        $_SESSION['usuario_nome'] = $encontrado['nome'];


        // Se chegou até aqui, o login deu certo.
        // Redireciona para o painel.
        redirecionar('painel.php');

    }



    // =================================================
    // 9. INFORMAR QUE O LOGIN ESTÁ INCORRETO
    // =================================================

    // Se não encontrou o usuário ou a senha não corresponde,
    // adiciona uma mensagem de erro.

    $erros[] = 'E-mail ou senha incorretos.';

}



// =====================================================
// 10. RECUPERAR MENSAGEM FLASH
// =====================================================

// Recupera uma mensagem temporária da sessão.
// Por exemplo, a mensagem de cadastro realizado com sucesso.

$flash = pegar_flash();



// =====================================================
// 11. CARREGAR O HTML
// =====================================================

// Inclui a parte visual da página de login.

require 'html/login-html.php';

