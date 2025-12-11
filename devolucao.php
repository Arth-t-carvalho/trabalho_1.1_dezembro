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
            <th>id_emprestimo</th>
            <th>nome_completo</th>
            <th>endereco</th>
            <th>cpf</th>
            <th>data_emprestimo</th>
            <th>data_devolucao</th>
            <th>usuario_id_usuario</th>
            <th>status</th>
            <th>obra_id_obra</th>
            <th>Ação</th>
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
            echo "<td>{$linha['id_emprestimo']}</td>";
            echo "<td>{$linha['nome_completo']}</td>";
            echo "<td>{$linha['endereco']}</td>";
            echo "<td>{$linha['cpf']}</td>";
            echo "<td>{$linha['data_emprestimo']}</td>";
            echo "<td>{$linha['data_devolucao']}</td>";
            echo "<td>{$linha['usuario_id_usuario']}</td>";
            echo "<td>{$linha['status']}</td>";
            echo "<td>{$linha['obra_id_obra']}</td>";
            echo "<td><button onclick=\"abrirModal('{$linha['id_emprestimo']}')\">Selecionar</button></td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='10'>Erro ao buscar dados: " . mysqli_error($conn) . "</td></tr>";
    }
    ?>

    </tbody>
</table>

<div class="modal-bg" id="modal-bg">
    <div class="modal">
    <label for="">digite a data que vc esta devolvendo esse livro</label>
    <input type="date" name="data">

    <label for="">selecione o livro que vc deseja pegar</label>
    <select>
<option value="">1</option>
<option value="">1</option>
<option value="">1</option>

    </select>



        <p id="info"></p>
        <button class="close-btn" onclick="fecharModal()">Fechar</button>
    </div>
</div>

<script>
function abrirModal(id) {
    document.getElementById("info").innerHTML = "Você selecionou o empréstimo ID: <b>" + id + "</b>";
    document.getElementById("modal-bg").style.display = "flex";
}

function fecharModal() {
    document.getElementById("modal-bg").style.display = "none";
}
</script>

</body>
</html>
