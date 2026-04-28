<?php

spl_autoload_register(function ($classe) {
    // O prefixo base do nosso projeto (O Namespace raiz)
    $prefixo = 'App\\';
    
    // O diretório base onde as classes do prefixo App estão (a pasta /app)
    $diretorio_base = __DIR__ . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR;

    // Verifica se a classe chamada usa o nosso prefixo 'App\'
    // Se não usar, passa para o próximo autoload (útil se usarmos bibliotecas de terceiros depois)
    if (strncmp($prefixo, $classe, strlen($prefixo)) !== 0) {
        return;
    }

    // Pega o resto do nome da classe (ex: Controller\TreinoController)
    $classe_relativa = substr($classe, strlen($prefixo));

    // Troca as barras invertidas do namespace por barras normais de diretório do sistema operacional
    // Transforma: Controller\TreinoController -> Controller/TreinoController.php
    $arquivo = $diretorio_base . str_replace('\\', DIRECTORY_SEPARATOR, $classe_relativa) . '.php';

    // Se o arquivo existir na pasta, faz o require para carrega-lo na memória
    if (file_exists($arquivo)) {
        require $arquivo;
    }
});