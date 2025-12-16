<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
        </ul>
    </nav>

    <main class="container2">
        <form method="post" class="formulario">

            <label>Nome empresa</label>
            <input type="text" name="nome">

            <label>cnpj</label>
            <input type="text" name="cnpj">

            <label>cnae</label>
            <input type="text" name="cnae">


            <button type="submit">Enviar</button>
        </form>
    </main>


</body>

</html>

</body>

</html>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servername = "localhost";
    $database = "biblioteca";
    $username = "root";
    $password = "";

    $conn = mysqli_connect($servername, $username, $password, $database);

    if (!$conn) {
        die("falha na conexão: " . mysqli_connect_error());
    }
    echo "conectado com sucesso";

    $nome = $_POST["nome"];
    $cnpj = $_POST["cnpj"];
    $cnae = $_POST["cnae"];



    $sql = "INSERT INTO editora(
        nome_emppresa,
        cnpj,
        cnae
        ) VALUES (
         '$nome',
         '$cnpj',
         '$cnae'
        );";

    // $sql_autor = "SELECT id_autor FROM autor where id_autor  = '$autor'";
    // $result_tipo = mysqli_query($conn, $sql_autor);

    // if (mysqli_num_rows($result_tipo) > 0) {
    //     $row_tipo = mysqli_fetch_assoc($result_tipo);
    //     $tab_id = $row_tipo['id_autor'];
    // } else {
    //     $sql_insert_tipo = "INSERT INTO autor (id_autor) VALUES ('$autor')";
    //     mysqli_query($conn, $sql_insert_tipo);
    //     $tab_id = mysqli_insert_id($conn);
    // }
    // // //////////////////////////////////////////////////////////////////////////////////////////////////
    // $sql_editora = "SELECT id_editora FROM editora where id_editora  = '$editora'";
    // $resultado = mysqli_query($conn, $sql_editora);

    // if (mysqli_num_rows($resultado) > 0) {
    //     $tipo = mysqli_fetch_assoc($resultado);
    //     $tab_editora = $tipo['id_editora'];
    // } else {
    //     $sql_insert_tipo = "INSERT INTO editora (id_editora) VALUES ('$editora')";
    //     mysqli_query($conn, $sql_insert_tipo);
    //     $tab_editora = mysqli_insert_id($conn);
    // }






    if (mysqli_query($conn, $sql)) {
        echo "<br>Comando executado com sucesso";
    } else {
        echo "erro: " . "<br>" . mysqli_error($conn);
    }
    mysqli_close($conn);
}
?>