<?php
$servername = "localhost";
$database = "biblioteca";
$username = "root";
$password = "";

$conn = mysqli_connect($servername, $username, $password, $database);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Empréstimos</title>
    <link rel="stylesheet" href="style.css">
  

</head>
<body>

<nav class="navbar">
    <div class="logo">Biblioteca</div>
    <ul class="nav-links">
        <li><a href="./cadastro_obra.php">cadastro livro</a></li>
        <li><a href="./cadastro_autor.php">cadastro autor</a></li>
        <li><a href="./cadastro_editora.php">cadastro editora</a></li>
        <li><a href="./cadastro_emprestimo.php">cadastro emprestimo</a></li>
        <li><a href="./cadastro_usuario.php">cadastro usuario</a></li>
        <li><a href="./livros_emprestados.php">livros emprestados</a></li>
        <li><a href="./devolucao.php">devolução de livros</a></li>
    </ul>
</nav>

<h3 style="text-align:center;">Lista de Empréstimos</h3>

<table>
    <thead>
        <tr>
            <th>nome_completo</th>
            <th>cpf</th>
            <th>data emprestimo</th>
            <th>data devolucao</th>
            <th>status</th>
            <th>livro</th>
        </tr>
    </thead>
    <tbody>

    <?php
    $sql = "SELECT id_emprestimo, nome_completo, endereco, cpf, data_emprestimo, 
            data_devolucao, usuario_id_usuario, status, obra_id_obra 
            FROM emprestimo";

    $resultado = mysqli_query($conn, $sql);

    if ($resultado) {
        while ($linha = mysqli_fetch_array($resultado)) {
            echo "<tr>";
            echo "<td>{$linha['nome_completo']}</td>";
            echo "<td>{$linha['cpf']}</td>";
            echo "<td>{$linha['data_emprestimo']}</td>";
            echo "<td>{$linha['data_devolucao']}</td>";
            echo "<td>{$linha['status']}</td>";
            echo "<td>{$linha['obra_id_obra']}</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='10'>Erro ao buscar dados: " . mysqli_error($conn) . "</td></tr>";
    }
    ?>
