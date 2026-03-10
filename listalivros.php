<?php

// lista dos livros cadastrados

include("conexao.php");

// fazendo join para trazer o nome da categoria
$sql = "SELECT livro.titulo,
livro.autor,
livro.ano_publicacao,
categoria.nome

FROM livro

JOIN categoria
ON livro.categoria = categoria.codigo";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
    <html>
<head>
    <title>Lista de Livros</title>
                                            <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
<h2 class="mb-4">Livros cadastrados</h2>

<table class="table table-striped table-bordered">

<thead class="table-dark">

    <tr>
        <th>Título</th>
        <th>Autor</th>
        <th>Ano</th>
        <th>Categoria</th>
    </tr>

</thead>

<tbody>

<?php
    // loop para mostrar os dados na tabela
    while($row = $result->fetch_assoc()){

?>

    <tr>
        <td><?php echo $row['titulo']; ?></td>
        <td><?php echo $row['autor']; ?></td>
        <td><?php echo $row['ano_publicacao']; ?></td>
        <td><?php echo $row['nome']; ?></td>
    </tr>

<?php
}
?>

</tbody>

</table>
    <a href="index.php" class="btn btn-primary">

Cadastrar novo livro

</a>

    </div>

</body>
</html>