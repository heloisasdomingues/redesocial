<?php
// Dados de acesso ao MySQL
$servidor = "mysql";  // onde o banco está
$usuario  = "root";       // usuário padrão
$senha    = "root";           // senha do banco
$banco    = "perfil";     // nome do banco

// Abre a conexão
$conexao = new mysqli($servidor, $usuario, $senha, $banco);

// Se der erro, para tudo e mostra a mensagem
if ($conexao->connect_error) {
    die("Erro na conexão: " . $conexao->connect_error);
}

// Garante que acentos (ç, ã, é) sejam salvos corretamente
$conexao->set_charset("utf8mb4");