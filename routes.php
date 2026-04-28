<?php

use App\Controller\TreinoController;
use App\Controller\LoginController;

$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$rota = str_replace('/diario_treino', '', $url);

// 1. ATUALIZAÇÃO: Adicionamos as rotas de registro como públicas
$rotasPublicas = [
    '', 
    '/', 
    '/login', 
    '/login/autenticar', 
    '/registrar', 
    '/usuarios/salvar'
];

// Proteção de Rotas (Middleware Básico)
if (!in_array($rota, $rotasPublicas) && !isset($_SESSION['usuario_id'])) {
    header('Location: ' . BASE_URL . '/login');
    exit;
}

// Instância dos Controllers
$treinoController = new TreinoController();
$loginController = new LoginController();

// Mapeamento de rotas
switch ($rota) {
    case '':
    case '/':
    case '/login':
        $loginController->index();
        break;

    case '/login/autenticar':
        $loginController->autenticar();
        break;

    case '/logout':
        $loginController->logout();
        break;

    case '/registrar':
        $loginController->registrar();
        break;

    case '/usuarios/salvar':
        $loginController->salvarUsuario();
        break;

    case '/treinos/listar':
        $treinoController->listar();
        break;

    case '/treinos/cadastrar':
        $treinoController->cadastrar();
        break;

    case '/treinos/salvar':
        $treinoController->salvar();
        break;
    
    case '/admin/treinos':
        // 2. ATUALIZAÇÃO: Trava de segurança para impedir usuários 'comum'
        if (($_SESSION['usuario_perfil'] ?? '') !== 'admin') {
            header('Location: ' . BASE_URL . '/treinos/listar');
            exit;
        }
        $treinoController->admin();
        break;

    default:
        http_response_code(404);
        echo "<h1>Erro 404 - Página não encontrada.</h1>";
        break;
}