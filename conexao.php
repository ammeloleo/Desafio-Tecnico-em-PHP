<?php

// arquivo responsável pela conexão com o banco de dados
// estou usando mysqli pois foi o que vimos em aula

$host = "localhost";
$user = "root";
$pass = "";
$banco = "biblioteca";

// criando a conexão
$conn = new mysqli($host, $user, $pass, $banco);

// verificação básica de erro de conexão
if ($conn->connect_error) {
    die("Erro na conexão com o banco de dados");
}

?>