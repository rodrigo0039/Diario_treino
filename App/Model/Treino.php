<?php

namespace App\Model;

class Treino {
    // 1. Propriedades Privadas (Encapsulamento)
    private ?int $id = null;
    private int $id_usuario;
    private string $exercicio;
    private string $cargas;
    private ?string $data_registro = null;

    // 2. Getters e Setters

    // ID
    public function getId(): ?int {
        return $this->id;
    }

    public function setId(?int $id): void {
        $this->id = $id;
    }

    // ID do Usuario (Chave Estrangeira)
    public function getIdUsuario(): int {
        return $this->id_usuario;
    }

    public function setIdUsuario(int $id_usuario): void {
        $this->id_usuario = $id_usuario;
    }

    // Exercicio
    public function getExercicio(): string {
        return $this->exercicio;
    }

    public function setExercicio(string $exercicio): void {
        $this->exercicio = $exercicio;
    }

    // Cargas
    public function getCargas(): string {
        return $this->cargas;
    }

    public function setCargas(string $cargas): void {
        $this->cargas = $cargas;
    }

    // Data de Registro
    public function getDataRegistro(): ?string {
        return $this->data_registro;
    }

    public function setDataRegistro(?string $data_registro): void {
        $this->data_registro = $data_registro;
    }
}