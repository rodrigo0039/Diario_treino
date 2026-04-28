<?php

namespace App\Controller;

use App\Model\Usuario;
use App\DAO\UsuarioDAO;

class LoginController {
    
    public function index(): void {
        if (isset($_SESSION['usuario_id'])) {
            header('Location: ' . BASE_URL . '/treinos/listar');
            exit;
        }
        require_once BASE_DIR . '/View/login/index.php';
    }

    /**
     * Autenticação com Validação
     */
    public function autenticar(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $senha = $_POST['senha'] ?? '';

            // VALIDAÇÃO: Impede campos vazios
            if (empty(trim($email)) || empty(trim($senha))) {
                header('Location: ' . BASE_URL . '/login?erro=campos_vazios');
                exit;
            }

            $dao = new UsuarioDAO();
            $usuario = $dao->buscarPorEmail($email);

            if ($usuario && $senha === $usuario['senha']) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome']; 
                $_SESSION['usuario_perfil'] = $usuario['perfil']; 
                
                header('Location: ' . BASE_URL . '/treinos/listar');
                exit;
            } else {
                header('Location: ' . BASE_URL . '/login?erro=1');
                exit;
            }
        }
    }

    public function logout(): void {
        session_destroy();
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    public function registrar(): void {
        require_once BASE_DIR . '/View/login/registrar.php';
    }

    /**
     * Cadastro de Usuário com Validação Rigorosa
     */
    public function salvarUsuario(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $senha = $_POST['senha'] ?? '';
            $perfilSolicitado = $_POST['perfil'] ?? 'comum';

            // --- CAMADA DE VALIDAÇÃO ---
            $erros = [];

            // 1. Verifica campos vazios
            if (empty(trim($nome)) || empty(trim($email)) || empty(trim($senha))) {
                $erros[] = "todos_os_campos_sao_obrigatorios";
            }

            // 2. Valida formato de e-mail real (além da sanitização)
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erros[] = "email_invalido";
            }

            // 3. Valida tamanho da senha (ex: mínimo 4 caracteres para o FitTrack)
            if (strlen($senha) < 4) {
                $erros[] = "senha_muito_curta";
            }

            // Se houver qualquer erro, volta para o registro
            if (!empty($erros)) {
                header('Location: ' . BASE_URL . '/registrar?erro=' . $erros[0]);
                exit;
            }

            // --- CAMADA DE SEGURANÇA (RBAC) ---
            if ($perfilSolicitado === 'admin') {
                $souAdmin = isset($_SESSION['usuario_perfil']) && $_SESSION['usuario_perfil'] === 'admin';
                if (!$souAdmin) {
                    $perfilSolicitado = 'comum';
                }
            }

            $usuario = new Usuario();
            $usuario->setNome(trim($nome));
            $usuario->setEmail($email);
            $usuario->setSenha($senha);
            $usuario->setPerfil($perfilSolicitado);

            $dao = new UsuarioDAO();
            
            if ($dao->salvar($usuario)) {
                header('Location: ' . BASE_URL . '/login?sucesso=1');
                exit;
            } else {
                header('Location: ' . BASE_URL . '/registrar?erro=banco');
                exit;
            }
        }
    }
}