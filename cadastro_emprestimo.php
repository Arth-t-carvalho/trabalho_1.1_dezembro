<?php
$conn = mysqli_connect("localhost", "root", "", "biblioteca");
if (!$conn) {
    die("Erro na conexão");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario_id = $_POST["usuario_id"];
    $obra_id = $_POST["obra_id"];
    $data_emprestimo = $_POST["data_emprestimo"];
    $data_devolucao = $_POST["data_devolucao"];

    $sql = "INSERT INTO emprestimo (
        usuario_id_usuario,
        obra_id_obra,
        data_emprestimo,
        data_devolucao
    ) VALUES (
        '$usuario_id',
        '$obra_id',
        '$data_emprestimo',
        '$data_devolucao'
    )";

    mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro de Empréstimo</title>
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
        <li><a href="livros_emprestados.php">Visualizar emprestimo</a></li>
        <li><a href="devolucao.php">devolucao de emprestimo</a></li>
    </ul>
</nav>

<main class="container2">
<form method="post" class="formulario">

    <h2>Cadastro de Empréstimo</h2>

    <label>Usuário</label>
    <input type="hidden" name="usuario_id" id="usuario_id" required>
    <input type="text" id="usuario_nome" readonly>
    <button type="button" onclick="abrirUsuarios()">Selecionar usuário</button>

    <label>Obra</label>
    <input type="hidden" name="obra_id" id="obra_id" required>
    <input type="text" id="obra_titulo" readonly>
    <button type="button" onclick="abrirObras()">Selecionar obra</button>

    <label>Data do empréstimo</label>
    <input type="date" name="data_emprestimo" required>

    <label>Data da devolução</label>
    <input type="date" name="data_devolucao" required>

    <button type="submit">Registrar empréstimo</button>

</form>
</main>

<div id="modalUsuarios" class="container-tabela">
<h3>Usuários cadastrados</h3>
<table>
<thead>
<tr>
<th>ID</th>
<th>Nome</th>
<th>CPF</th>
<th>Ação</th>
</tr>
</thead>
<tbody>
<?php
$res = mysqli_query($conn, "SELECT id_usuario, nome_completo, cpf FROM usuario");
while ($u = mysqli_fetch_assoc($res)) {
    echo "
    <tr>
        <td>{$u['id_usuario']}</td>
        <td>{$u['nome_completo']}</td>
        <td>{$u['cpf']}</td>
        <td>
            <button type='button' onclick=\"selecionarUsuario('{$u['id_usuario']}', '{$u['nome_completo']}')\">
                Selecionar
            </button>
        </td>
    </tr>";
}
?>
</tbody>
</table>
</div>

<div id="modalObras" class="container-tabela">
<h3>Obras cadastradas</h3>
<table>
<thead>
<tr>
<th>ID</th>
<th>Título</th>
<th>Ano</th>
<th>Ação</th>
</tr>
</thead>
<tbody>
<?php
$res = mysqli_query($conn, "SELECT id_obra, titulo_subtitulo, ano_publicacao FROM obra");
while ($o = mysqli_fetch_assoc($res)) {
    echo "
    <tr>
        <td>{$o['id_obra']}</td>
        <td>{$o['titulo_subtitulo']}</td>
        <td>{$o['ano_publicacao']}</td>
        <td>
            <button type='button' onclick=\"selecionarObra('{$o['id_obra']}', '{$o['titulo_subtitulo']}')\">
                Selecionar
            </button>
        </td>
    </tr>";
}
?>
</tbody>
</table>
</div>

<script>
function abrirUsuarios() {
    document.getElementById("modalUsuarios").style.display = "flex";
}

function abrirObras() {
    document.getElementById("modalObras").style.display = "flex";
}

function selecionarUsuario(id, nome) {
    document.getElementById("usuario_id").value = id;
    document.getElementById("usuario_nome").value = nome;
    document.getElementById("modalUsuarios").style.display = "none";
}

function selecionarObra(id, titulo) {
    document.getElementById("obra_id").value = id;
    document.getElementById("obra_titulo").value = titulo;
    document.getElementById("modalObras").style.display = "none";
}
</script>


</body>
</html>

<?php mysqli_close($conn); ?>
