<?php

// 1. Traz a conexão pronta do arquivo conexao.php
require "conexao.php";

// 2. Pega os valores enviados pelo formulário
// O texto entre colchetes é o "name" do input
// no HTML
$nome = $_POST["nome"];
$email = $_POST["email"];

// 3. Salva no banco
//    Os ? são preenchidos, na ordem, pelos valores da lista
$conexao->execute_query(
    "INSERT INTO desenhos (nome, email) VALUES (?, ?)",
    [$nome, $email]);

// 4. Se chegou até aqui, deu certo
echo "<h2>Aluno cadastrado com sucesso!</h2>";