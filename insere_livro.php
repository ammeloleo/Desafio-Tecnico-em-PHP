<?php

// arquivo responsável para receber os dados do formulário preechido 
// e inserir no banco de dados

include("conexao.php");

// recebendo dados enviados via POST
$titulo = $_POST['titulo'];
$autor = $_POST['autor'];
$ano = $_POST['ano'];
$categoria = $_POST['categoria'];
  

$sql = "INSERT INTO livro (titulo, autor, ano_publicacao, categoria)
VALUES ('$titulo','$autor','$ano','$categoria')";

if($conn->query($sql)){
    echo "Livro cadastrado com sucesso!";
}else{
    echo "Erro ao cadastrar livro";
}

?>

<br><br>

<a href="index.php">Voltar</a>