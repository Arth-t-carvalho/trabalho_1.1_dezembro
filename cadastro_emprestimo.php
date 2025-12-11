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
            <li><a href="./cadastro_emprestimo.php">cadastro emprestimo</a></li>
            <li><a href="./cadastro_usuario.php">cadastro usuario</a></li>
            <li><a href="./livros_emprestados.php">livros emprestados</a></li>
            <li><a href="./devolucao.php">devolução de livros</a></li>

        </ul>
    </nav>
    <form method="post" class="formulario">
        <label for="">nome_completo</label>
        <input type="text" name="titulo">

        <label for="">endereco</label>
        <input type="text" name="publicacao">

        <label for="">cpf</label>
        <input type="text" name="local">

        <label for="">data emprestimo</label>
        <input type="date" name="pagina">

        <label for="">data devolucao</label>
        <input type="date" name="classificacao" id="">

        <button>usuario</button>
        <br><br>
     

        <button>adicionar livro</button>
                <br><br>

        <button type="submit">enviar</button>
    </form>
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

    $titulo = $_POST["titulo"];
    $publicacao = $_POST["publicacao"];
    $local = $_POST["local"];
    $pagina = $_POST["pagina"];
    $clasificacao = $_POST["classificacao"];
    $idioma = $_POST["idioma"];
    $autor = $_POST["autor"];
    $editora = $_POST["editora"];


    $sql = "INSERT INTO obra(
         Título_subtítulo,
         Ano_publicacao,
         local_publicacao, 
         numero_pagina, 
         classificacao,
         Idioma, 
         autor_id_autor,
         editora_id_editora
        ) VALUES (
           '$titulo',
           '$publicacao',
           '$local',
           '$pagina',
           '$clasificacao',
           '$idioma',
           '$autor',
           '$editora'
        );";

    $sql_autor = "SELECT id_autor FROM autor where id_autor  = '$autor'";
    $result_tipo = mysqli_query($conn, $sql_autor);

    if (mysqli_num_rows($result_tipo) > 0) {
        $row_tipo = mysqli_fetch_assoc($result_tipo);
        $tab_id = $row_tipo['id_autor'];
    } else {
        $sql_insert_tipo = "INSERT INTO autor (id_autor) VALUES ('$autor')";
        mysqli_query($conn, $sql_insert_tipo);
        $tab_id = mysqli_insert_id($conn);
    }
    // //////////////////////////////////////////////////////////////////////////////////////////////////
    $sql_editora = "SELECT id_editora FROM editora where id_editora  = '$editora'";
    $resultado = mysqli_query($conn, $sql_editora);

    if (mysqli_num_rows($resultado) > 0) {
        $tipo = mysqli_fetch_assoc($resultado);
        $tab_editora = $tipo['id_editora'];
    } else {
        $sql_insert_tipo = "INSERT INTO editora (id_editora) VALUES ('$editora')";
        mysqli_query($conn, $sql_insert_tipo);
        $tab_editora = mysqli_insert_id($conn);
    }






    if (mysqli_query($conn, $sql)) {
        echo "<br>Comando executado com sucesso";
    } else {
        echo "erro: " . "<br>" . mysqli_error($conn);
    }
    mysqli_close($conn);
}
?>







