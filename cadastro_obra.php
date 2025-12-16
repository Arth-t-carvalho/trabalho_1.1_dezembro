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
    $titulo = $_POST["titulo"];
    $publicacao = $_POST["publicacao"];
    $local = $_POST["local"];
    $pagina = $_POST["pagina"];
    $classificacao = $_POST["classificacao"];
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
        '$classificacao',
        '$idioma',
        '$autor_id',
        '$editora_id'
    )";

    mysqli_query($conn, $sql);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro de Obra</title>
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

<h2>Cadastro de Obra</h2>

<label>Título e subtítulo</label>
<input type="text" name="titulo" required>

<label>Ano publicação</label>
<input type="date" name="publicacao" required>

<label>Local publicação</label>
<input type="text" name="local">

<label>Número de páginas</label>
<input type="number" name="pagina">

<label>Classificação indicativa</label>
<select name="classificacao" required>
    <option value="">Selecione</option>
    <option value="Livre">Livre</option>
    <option value="10">Não recomendado para menores de 10 anos</option>
    <option value="12">Não recomendado para menores de 12 anos</option>
    <option value="14">Não recomendado para menores de 14 anos</option>
    <option value="16">Não recomendado para menores de 16 anos</option>
    <option value="18">Não recomendado para menores de 18 anos</option>
</select>

<label>Idioma</label>
<input type="text" name="idioma">

<label>Autor</label>
<div class="linha-dupla">
    <input type="text" name="autor_id" id="autor_id" placeholder="ID" readonly required>
    <input type="text" id="autor_nome_visual" placeholder="Nome do autor" readonly>
</div>
<button type="button" id="btnMostrarOcultar">Selecionar autor</button>

<label>Editora</label>
<div class="linha-dupla">
    <input type="text" name="editora_id" id="editora_id" placeholder="ID" readonly required>
    <input type="text" id="editora_nome_visual" placeholder="Nome da editora" readonly>
</div>
<button type="button" id="mostrarEditora">Selecionar editora</button>

<button type="submit">Enviar Obra</button>

</form>
</main>

<div id="meuContainer" class="container-tabela">
<h3>Autores</h3>
<table>
<thead>
<tr>
<th>ID</th>
<th>Nome</th>
<th>Nascimento</th>
<th>Gênero</th>
<th>Ação</th>
</tr>
</thead>
<tbody>
<?php
$sql_autor = "SELECT id_autor, nome_completo, data_nascimento, genero_livro FROM autor";
$r = mysqli_query($conn, $sql_autor);
while ($a = mysqli_fetch_assoc($r)) {
    echo "<tr>
    <td>{$a['id_autor']}</td>
    <td>{$a['nome_completo']}</td>
    <td>{$a['data_nascimento']}</td>
    <td>{$a['genero_livro']}</td>
    <td>
    <button type='button' onclick=\"selecionarAutor('{$a['id_autor']}', '{$a['nome_completo']}')\">Selecionar</button>
    </td>
    </tr>";
}
?>
</tbody>
</table>
</div>

<div id="meuContainer2" class="container-tabela">
<h3>Editoras</h3>
<table>
<thead>
<tr>
<th>ID</th>
<th>Nome</th>
<th>CNPJ</th>
<th>CNAE</th>
<th>Ação</th>
</tr>
</thead>
<tbody>
<?php
$sql_editora = "SELECT id_editora, nome_emppresa, cnpj, cnae FROM editora";
$r2 = mysqli_query($conn, $sql_editora);
while ($e = mysqli_fetch_assoc($r2)) {
    echo "<tr>
    <td>{$e['id_editora']}</td>
    <td>{$e['nome_emppresa']}</td>
    <td>{$e['cnpj']}</td>
    <td>{$e['cnae']}</td>
    <td>
    <button type='button' onclick=\"selecionarEditora('{$e['id_editora']}', '{$e['nome_emppresa']}')\">Selecionar</button>
    </td>
    </tr>";
}
?>
</tbody>
</table>
</div>

<script>
document.getElementById('btnMostrarOcultar').onclick = () => {
    document.getElementById('meuContainer').style.display = 'block';
};

document.getElementById('mostrarEditora').onclick = () => {
    document.getElementById('meuContainer2').style.display = 'block';
};

function selecionarAutor(id, nome) {
    document.getElementById('autor_id').value = id;
    document.getElementById('autor_nome_visual').value = nome;
    document.getElementById('meuContainer').style.display = 'none';
}

function selecionarEditora(id, nome) {
    document.getElementById('editora_id').value = id;
    document.getElementById('editora_nome_visual').value = nome;
    document.getElementById('meuContainer2').style.display = 'none';
}
</script>

</body>
</html>

<?php mysqli_close($conn); ?>
