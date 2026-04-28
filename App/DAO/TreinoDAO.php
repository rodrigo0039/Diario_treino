<?php

namespace App\DAO;

use App\Model\Treino;
use App\Database\Connection;
use PDO;
use PDOException;

class TreinoDAO {
    private PDO $conexao;

    public function __construct() {
        $this->conexao = Connection::getInstance();
    }

    public function salvar(Treino $treino): void {
        try {
            $sql = "INSERT INTO treinos (id_usuario, exercicio, cargas) VALUES (?, ?, ?)";
            $stmt = $this->conexao->prepare($sql);

            $stmt->execute([
                $treino->getIdUsuario(),
                $treino->getExercicio(),
                $treino->getCargas()
            ]);

        } catch (PDOException $e) {
            die("Erro ao salvar o treino no banco: " . $e->getMessage());
        }
    }

    /**
     * Lista apenas os treinos de um usuário específico
     */
    public function listarPorUsuario(int $id_usuario): array {
        try {
            // Adicionamos o filtro WHERE para separar as "gavetas" de cada usuário
            $sql = "SELECT * FROM treinos WHERE id_usuario = ? ORDER BY data_registro DESC";
            $stmt = $this->conexao->prepare($sql);
            $stmt->execute([$id_usuario]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            die("Erro ao listar os treinos: " . $e->getMessage());
        }
    }

    /**
     * Visão do Administrador: continua vendo tudo, mas agora com o nome do dono do treino
     */
    public function listarTodosComUsuarios(): array {
        try {
            $sql = "SELECT t.*, u.nome as nome_usuario 
                    FROM treinos t 
                    INNER JOIN usuarios u ON t.id_usuario = u.id 
                    ORDER BY t.data_registro DESC";
            
            $stmt = $this->conexao->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Erro ao listar treinos administrativos: " . $e->getMessage());
        }
    }
}