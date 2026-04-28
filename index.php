<?php

// 1. Inicializa a sessão para o sistema inteiro
session_start();

// 2. Carrega as configurações globais e o Autoload de classes
require_once 'config.php';
require_once 'autoload.php';

// 3. Delega o controle de navegação para o arquivo de rotas
require_once 'routes.php';