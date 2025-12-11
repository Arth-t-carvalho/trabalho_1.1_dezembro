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
        </ul>
    </nav>

    <main class="container2">
        <form method="post" class="formulario">

            <label>Nome completo</label>
            <input type="text" name="nome">

            <label>data de nascimento</label>
            <input type="date" name="nascimento">



            <label for="">diga seu genero principal</label>
            <select id="opcaoSelect" name="genero_livro" onclick="gerenciarExibicaoInput()">
                <option value="" disabled selected>-- Selecione um gênero --</option>
                <option value="classicos">Clássicos da Literatura</option>
                <option value="conto-cronica">Contos e Crônicas</option>
                <option value="drama-teatro">Drama e Teatro</option>
                <option value="distopia">Distopia</option>
                <option value="fantasia">Fantasia</option>
                <option value="ficcao-cientifica">Ficção Científica</option>
                <option value="grafic-novels-mangas">Graphic Novels e Mangás</option>
                <option value="humor">Humor</option>
                <option value="infantil">Infantil</option>
                <option value="misterio">Mistério</option>
                <option value="romance">Romance</option>
                <option value="terror">Terror e Horror</option>
                <option value="outro">Outro</option>
            </select>

            <div id="divInputExtra">
                <label>Especifique o outro:</label>
                <input type="text" id="inputExtra" name="genero_livro" placeholder="Digite aqui...">
            </div>
            <button type="submit">Enviar</button>
        </form>
    </main>

    <script>
        function gerenciarExibicaoInput() {
            var select = document.getElementById("opcaoSelect").value;
            var divExtra = document.getElementById("divInputExtra");

            if (select === "outro") {
                divExtra.style.display = "block";
            } else {
                divExtra.style.display = "none";
            }
        }
    </script>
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
    $nascimento = $_POST["nascimento"];
    $genero_livro = $_POST["genero_livro"];



    $sql = "INSERT INTO autor(
        nome_completo,
        data_nascimento,
        genero_livro
        ) VALUES (
          '$nome',
          '$nascimento',
          '$genero_livro'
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