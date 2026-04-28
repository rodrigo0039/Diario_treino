<?php

namespace App\Controller;

use App\Model\Treino;
use App\DAO\TreinoDAO;

class TreinoController {

    /**
     * Exibe o formulário para registrar um novo treino
     */
    public function cadastrar(): void {
        require_once BASE_DIR . '/View/treinos/cadastrar.php';
    }

    /**
     * Processa o salvamento do treino com validação rigorosa
     */
    public function salvar(): void {
        $id_usuario = $_SESSION['usuario_id'] ?? null;

        if ($id_usuario === null) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 1. Sanitização (Limpeza de XSS)
            $exercicio = filter_input(INPUT_POST, 'exercicio', FILTER_SANITIZE_SPECIAL_CHARS);
            $cargas = filter_input(INPUT_POST, 'cargas', FILTER_SANITIZE_SPECIAL_CHARS);

            // 2. VALIDAÇÃO NO SERVIDOR (A trava real)
            // trim() remove espaços vazios acidentais
            $exercicioLimpo = trim($exercicio);
            $cargasLimpas = trim($cargas);

            // Regra: Nome do exercício não pode ser vazio e deve ter pelo menos 3 caracteres
            if (empty($exercicioLimpo) || strlen($exercicioLimpo) < 3) {
                header('Location: ' . BASE_URL . '/treinos/cadastrar?erro=validacao');
                exit;
            }

            // Regra: Limite de caracteres para não quebrar o layout/banco
            if (strlen($exercicioLimpo) > 50 || strlen($cargasLimpas) > 20) {
                header('Location: ' . BASE_URL . '/treinos/cadastrar?erro=tamanho');
                exit;
            }

            // 3. Persistência
            $treino = new Treino();
            $treino->setIdUsuario($id_usuario);
            $treino->setExercicio($exercicioLimpo);
            $treino->setCargas($cargasLimpas);

            $dao = new TreinoDAO();
            $dao->salvar($treino);

            header('Location: ' . BASE_URL . '/treinos/listar');
            exit; 
        }
    }

    /**
     * Lista APENAS os treinos do usuário logado
     */
    public function listar(): void {
        $id_logado = $_SESSION['usuario_id'] ?? null;

        if (!$id_logado) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $dao = new TreinoDAO();
        $treinos = $dao->listarPorUsuario($id_logado);
        
        require_once BASE_DIR . '/View/treinos/listar.php';
    }

    /**
     * Visão Administrativa (RBAC)
     */
    public function admin(): void {
        // Bloqueio de segurança: só entra quem tem o selo 'admin' na sessão
        if (($_SESSION['usuario_perfil'] ?? '') !== 'admin') {
            header('Location: ' . BASE_URL . '/treinos/listar');
            exit;
        }

        $dao = new TreinoDAO();
        $treinos = $dao->listarTodosComUsuarios();
        
        require_once BASE_DIR . '/View/treinos/admin.php';
    }
}