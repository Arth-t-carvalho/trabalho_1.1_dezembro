<?php
$servername = "localhost";
$database = "biblioteca";
$username = "root";
$password = "";

$conn = mysqli_connect($servername, $username, $password, $database);
if (!$conn) {
    die("Falha na conexão");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id_emprestimo"];

    mysqli_query($conn, "
        UPDATE emprestimo
        SET status = 'DEVOLVIDO'
        WHERE id_emprestimo = '$id'
    ");
}

$res = mysqli_query($conn, "
SELECT
    id_emprestimo,
    nome_completo,
    cpf,
    data_devolucao,
    obra_id_obra,
    status
FROM emprestimo
WHERE status != 'DEVOLVIDO'
");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Devolução</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
       <nav class="navbar">
        <div class="logo">Biblioteca</div>
        <ul class="nav-links">
            <li><a href="./cadastro_obra.php">cadastro livro</a></li>
            <li><a href="./cadastro_autor.php">cadastro autor</a></li>
            <li><a href="./cadastro_editora.php">cadastro editora</a></li>
            <li><a href="./cadastro_usuario.php">cadastro usuario</a></li>
            <li><a href="./cadastro_emprestimo.php">cadastro emprestimo</a></li>
            <li><a href="devolucao.php">Devolução</a></li>
        </ul>
    </nav>


    <main class="container2">
        <div class="formulario">

            <h2>Devolução de Livros</h2>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>ID da Obra</th>
                        <th>Data Devolução</th>
                        <th>Status</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "
    <tr>
        <td>{$row['id_emprestimo']}</td>
        <td>{$row['nome_completo']}</td>
        <td>{$row['cpf']}</td>
        <td>{$row['obra_id_obra']}</td>
        <td>{$row['data_devolucao']}</td>
        <td>{$row['status']}</td>
        <td>
            <form method='post'>
                <input type='hidden' name='id_emprestimo' value='{$row['id_emprestimo']}'>
                <button type='submit'>Devolver</button>
            </form>
        </td>
    </tr>
    ";
                    }
                    ?>

                </tbody>
            </table>

        </div>
    </main>

</body>

</html>

<?php mysqli_close($conn); ?>