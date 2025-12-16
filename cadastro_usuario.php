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
        <label for="">nome_completo</label>
        <input type="text" name="nome">

        <label for="">cpf</label>
        <input type="text" name="cpf">

        <label for="">telefone</label>
        <input type="text" name="telefone">

        <label for="">endereco</label>
        <input type="text" name="endereco">



        <button type="submit">enviar</button>
    </form>
    </main>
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

    $titulo = $_POST["nome"];
    $publicacao = $_POST["cpf"];
    $local = $_POST["telefone"];
    $endereco = $_POST["endereco"];
    


    $sql = "INSERT INTO usuario(
      nome_completo, 
      cpf,
      telefone,
      endereco
        ) VALUES (
          '$titulo',
          '$publicacao',
          '$local',
          '$endereco'
        );";

  

    if (mysqli_query($conn, $sql)) {
        echo "<br>Comando executado com sucesso";
    } else {
        echo "erro: " . "<br>" . mysqli_error($conn);
    }
    mysqli_close($conn);
}
?>