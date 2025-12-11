<?php
$servername = "localhost";
$database = "biblioteca";
$username = "root";
$password = "";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Falha na conexão: " . mysqli_connect_error());
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST["titulo"];
    $publicacao = $_POST["publicacao"];
    $local = $_POST["local"];
    $pagina = $_POST["pagina"];
    $clasificacao = $_POST["classificacao"];
    $idioma = $_POST["idioma"];
    $autor_id = $_POST["autor_id"];
    $editora_id = $_POST["editora_id"];

    $sql = "INSERT INTO obra (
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
                '$autor_id',
                '$editora_id'
            );";

}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

            <label>Título e subtítulo da obra</label>
            <input type="text" name="titulo" required>

            <label>Ano publicação</label>
            <input type="date" name="publicacao" required>

            <label>Local publicação</label>
            <input type="text" name="local">

            <label>Número de páginas</label>
            <input type="number" name="pagina">

            <label>Classificação</label>
            <input type="text" name="classificacao">

            <label>Idioma</label>
            <input type="text" name="idioma">
            
            <label>ID do Autor (Obrigatório)</label>
            <input type="text" name="autor_id" required>

            <label>ID da Editora (Obrigatório)</label>
            <input type="text" name="editora_id" required>
            <br><br>

            <button type="button" id="btnMostrarOcultar">ver autores</button>
            <br><br>

            <button type="button" id="mostrarEditora">Ver Editoras Cadastradas</button>
            <br><br>

            <button type="submit">Enviar Obra</button>
        </form>
    </main>
<!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- primra tabela dos AUTORES  -->
    <div id="meuContainer" class="container-tabela">
        <h3>lidas dos autores</h3>
        <table>
            <thead>
                <tr>
                    <th>ID Autor</th>
                    <th>Nome Autor</th>
                    <th>Data Nascimento</th>
                    <th>Gênero Livro</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql_autor = "SELECT id_autor, nome_completo, data_nascimento, genero_livro FROM autor";
                $resultado_autor = mysqli_query($conn, $sql_autor);

                if ($resultado_autor) {
                    while ($linha_autor = mysqli_fetch_array($resultado_autor)) {
                        echo "<tr>";
                        echo "<td>" . $linha_autor['id_autor'] . "</td>";
                        echo "<td>" . $linha_autor['nome_completo'] . "</td>";
                        echo "<td>" . $linha_autor['data_nascimento'] . "</td>";
                        echo "<td>" . $linha_autor['genero_livro'] . "</td>";
                        echo "<td><button type='button' data-autor-id='" . $linha_autor['id_autor'] . "'>Selecionar</button></td>";

                        echo "</tr>";
                    }
                } else {
                     echo "<tr><td colspan='4'>Erro ao buscar autores: " . mysqli_error($conn) . "</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
<!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- SEGUNDA TABELA DAS EDTORA  -->
    <div id="meuContainer2" class="container-tabela">
        <h3>Lista de editoras</h3>
        <table>
            <thead>
                <tr>
                    <th>nome editora</th>
                    <th>cnpj</th>
                    <th>cnae</th>
                    <th>selecione as editoras</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql_editora = "SELECT nome_emppresa, cnpj, cnae FROM editora";
                $resultado_editora = mysqli_query($conn, $sql_editora);

                if ($resultado_editora) {
                    while ($linha_edi = mysqli_fetch_array($resultado_editora)) {
                        echo "<tr>";
                        echo "<td>" . $linha_edi['nome_emppresa'] . "</td>";
                        echo "<td>" . $linha_edi['cnpj'] . "</td>";
                        echo "<td>" . $linha_edi['cnae'] . "</td>";
                        echo "<td><button type='button'>Selecionar</button></td>";
                        echo "</tr>";
                    }
                }       
                ?>
            </tbody>
        </table>
    </div>
<!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

    <div id="meuContainer2" class="container-tabela">
        <h3>Lista de Editoras (Para referência de ID)</h3>
        <table>
            <thead>
                <tr>
                    <th>ID Editora</th>
                    <th>Nome da Editora</th>
                    <th>ID Antigo?</th> <th>Cidade</th> </tr>
            </thead>
            <tbody>
                <tr><td>1</td><td>Editora A</td><td>456</td><td>São Paulo</td></tr>
                <tr><td>2</td><td>Editora B</td><td>789</td><td>Rio de Janeiro</td></tr>
                <tr><td>3</td><td>Editora C</td><td>101</td><td>Belo Horizonte</td></tr>
            </tbody>
        </table>
        
        </div>

    <script>
        // Lógica para mostrar/ocultar Autores
        document.getElementById('btnMostrarOcultar').addEventListener('click', function (e) {
            const container = document.getElementById('meuContainer');
            if (container.style.display === "none" || container.style.display === "") {
                container.style.display = "block";
            } else {
                container.style.display = "none";
            }
        });

        document.getElementById("mostrarEditora").addEventListener('click', function (e){
            const editora = document.getElementById('meuContainer2');
            if(editora.style.display === "none" || editora.style.display === ""){
                editora.style.display = "block";
            }else{
                editora.style.display = "none"
            }
        });
    </script>

</body>

</html>
<?php 
mysqli_close($conn); 
?>