<?php

namespace App\DAO;

use App\Database\Connection;
use App\Model\Usuario;
use PDO;
use PDOException;

class UsuarioDAO {
    private PDO $conexao;

    public function __construct() {
        $this->conexao = Connection::getInstance();
    }

    /**
     * Insere um novo usuário no banco de dados
     */
    public function salvar(Usuario $usuario): bool {
        try {
            $sql = "INSERT INTO usuarios (nome, email, senha, perfil) VALUES (?, ?, ?, ?)";
            
            $stmt = $this->conexao->prepare($sql);
            
            return $stmt->execute([
                $usuario->getNome(),
                $usuario->getEmail(),
                $usuario->getSenha(),
                $usuario->getPerfil()
            ]);

        } catch (PDOException $e) {
            die("Erro ao salvar usuário no banco: " . $e->getMessage());
        }
    }

    /**
     * Busca um usuário pelo e-mail para fins de autenticação
     */
    public function buscarPorEmail(string $email): ?array {
        try {
            $sql = "SELECT * FROM usuarios WHERE email = ?";
            $stmt = $this->conexao->prepare($sql);
            $stmt->execute([$email]);
            
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            return $usuario ?: null;

        } catch (PDOException $e) {
            die("Erro ao buscar usuário: " . $e->getMessage());
        }
    }
}