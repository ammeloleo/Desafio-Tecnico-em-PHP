<!--Desafio pratico em php -->

<?php

// incluindo conexão com o banco de dados PhpmyAdmin
include("conexao.php");

// comando sql para pegar as categorias e exibilas no combo box do formulário
$sql = "SELECT * FROM categoria";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Cadastro de Livros</title>
                            <!-- utilizando o Bootstrap para interface -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    
    <div class="container mt-5">
        <h2 class="mb-4">Cadastro de Livros</h2>

        <!-- formulário para cadastrar livro -->
    <form action="insere_livro.php" method="POST">

    <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text" name="titulo" class="form-control">
    </div>


    <div class="mb-3">
        <label class="form-label">Autor</label>
        <input type="text" name="autor" class="form-control">
    </div>


    <div class="mb-3">
        <label class="form-label">Ano de publicação</label>
        <input type="number" name="ano" class="form-control">
    </div>


    <div class="mb-3">
        <label class="form-label">Categoria</label>
        <select name="categoria" class="form-select">

<?php

    // loop para preencher o select com as categorias do banco
            while($row = $result->fetch_assoc()){

?>

    <option value="<?php echo $row['codigo']; ?>">
        <?php echo $row['nome']; ?>
    </option>

<?php
}
?>

        </select>

    </div>

    <button type="submit" class="btn btn-primary">
        Cadastrar Livro
    </button>

    </form>

<br>

<!-- link para acessar a lista de livros -->
<a href="listalivros.php" class="btn btn-secondary">

Ver livros cadastrados

</a>

    </div>

</body>
</html>
