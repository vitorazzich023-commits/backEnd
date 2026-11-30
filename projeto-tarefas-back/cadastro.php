
<?php

// =====================================================
// 1. CARREGAR FUNÇÕES GERAIS
// =====================================================

// Inclui o arquivo que contém as funções utilizadas pelo sistema.
// require_once evita carregar o mesmo arquivo mais de uma vez.

require_once 'funcoes.php';


// =====================================================
// 2. VARIÁVEIS INICIAIS
// =====================================================

// Array que vai armazenar os erros encontrados na validação.

$erros = [];


// Variáveis que guardam os valores digitados pelo usuário.
// Começam vazias porque ainda não recebemos os dados do formulário.

$nome = '';

$email = '';

$senha = '';


// =====================================================
// 3. VERIFICAR SE O FORMULÁRIO FOI ENVIADO
// =====================================================

// Verifica se o usuário enviou o formulário utilizando POST.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    // =================================================
    // 4. RECEBER OS DADOS DO FORMULÁRIO
    // =================================================

    // Verifica se o campo nome foi enviado.
    if (isset($_POST['nome'])) {

        // trim remove espaços desnecessários do início e do final.
        $nome = trim($_POST['nome']);

    } else {

        // Se não foi enviado, deixa vazio.
        $nome = '';

    }


    // Verifica se o campo email foi enviado.
    if (isset($_POST['email'])) {

        $email = trim($_POST['email']);

    } else {

        $email = '';

    }


    // Verifica se o campo senha foi enviado.
    if (isset($_POST['senha'])) {

        // Não usamos trim na senha, pois espaços podem fazer parte dela.
        $senha = $_POST['senha'];

    } else {

        $senha = '';

    }



    // =================================================
    // 5. VALIDAR NOME
    // =================================================

    // Verifica se o nome está vazio.
    if ($nome === '') {

        // Adiciona uma mensagem ao array de erros.
        $erros[] = 'Informe seu nome.';

    }



    // =================================================
    // 6. VALIDAR E-MAIL
    // =================================================

    // Verifica se o e-mail possui um formato válido.
    // filter_var retorna o e-mail se for válido.
    // Se for inválido, retorna false.

    $email_valido = filter_var($email, FILTER_VALIDATE_EMAIL);


    // Verifica se o e-mail está vazio.
    if ($email === '') {

        $erros[] = 'Informe seu e-mail.';

    }

    // Se não estiver vazio, verifica se o formato é válido.
    elseif ($email_valido === false) {

        $erros[] = 'O e-mail informado não é válido.';

    }



    // =================================================
    // 7. VALIDAR SENHA
    // =================================================

    // Verifica se a senha possui pelo menos 6 caracteres.
    if (mb_strlen($senha) < 6) {

        $erros[] = 'A senha precisa ter no mínimo 6 caracteres.';

    }



    // =================================================
    // 8. VERIFICAR SE O E-MAIL JÁ ESTÁ CADASTRADO
    // =================================================

    // Lê todos os usuários que estão salvos no arquivo JSON.

    $usuarios = ler_json(ARQUIVO_USUARIOS);


    // Só verifica duplicidade se o e-mail tiver formato válido.
    if ($email_valido !== false) {


        // Percorre todos os usuários cadastrados.
        // Em cada repetição, $usuario representa um usuário.

        foreach ($usuarios as $usuario) {


            // Compara o e-mail digitado com o e-mail já cadastrado.
            // strtolower transforma os dois em letras minúsculas.
            // Assim, João@email.com e joão@email.com são tratados
            // como o mesmo endereço nesta comparação.

            if (strtolower($usuario['email']) === strtolower($email)) {

                // Se encontrar um e-mail igual, adiciona um erro.
                $erros[] = 'Este e-mail já está cadastrado.';

                // Interrompe o foreach porque já encontrou o e-mail.
                break;

            }

        }

    }



    // =================================================
    // 9. CADASTRAR USUÁRIO
    // =================================================

    // Verifica se o array de erros está vazio.
    // Se estiver vazio, significa que passou pelas validações.

    if (empty($erros)) {


        // Adiciona um novo usuário ao array de usuários.

        $usuarios[] = [

            // Cria um identificador único para o usuário.
            'id' => uniqid(),

            // Guarda o nome informado.
            'nome' => $nome,

            // Guarda o e-mail em letras minúsculas.
            'email' => strtolower($email),

            // Cria um hash da senha antes de armazená-la.
            // A senha original não é salva no arquivo JSON.
            'senha' => password_hash($senha, PASSWORD_DEFAULT),

        ];


        // Salva a lista atualizada de usuários no arquivo JSON.

        salvar_json(ARQUIVO_USUARIOS, $usuarios);


        // Cria uma mensagem temporária de sucesso.

        definir_flash('sucesso', 'Cadastro realizado! Faça login.');


        // Redireciona o usuário para a página de login.

        redirecionar('login.php');

    }

}


// =====================================================
// 10. CARREGAR O HTML
// =====================================================

// Inclui o arquivo responsável pela parte visual do cadastro.
// Se houver erros, eles poderão ser exibidos no HTML.

require 'html/cadastro-html.php';

