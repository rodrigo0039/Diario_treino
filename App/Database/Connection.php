<?php

namespace App\Database;

use PDO;
use PDOException;

class Connection {
    // A variável estática que vai guardar a instância única da conexão
    private static ?PDO $instance = null;

    // Construtor privado: impede que alguém faça um "new Connection()" fora daqui
    private function __construct() {}

    // O método público que entrega a conexão pronta
    public static function getInstance(): PDO {
        // Se a conexão ainda não existir, nós a criamos
        if (self::$instance === null) {
            try {
                // Monta a string DSN usando as constantes que criamos no config.php
                $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
                
                // Instancia o PDO
                self::$instance = new PDO($dsn, DB_USER, DB_PASS);
                
                // Configura para lançar exceções e retornar arrays associativos
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            } catch (PDOException $e) {
                // Interrompe o script se houver erro (banco fora do ar, senha errada)
                die("Erro de conexão com o banco de dados: " . $e->getMessage());
            }
        }

        // Se já existir (ou acabou de ser criada), apenas devolve a mesma instância
        return self::$instance;
    }
}