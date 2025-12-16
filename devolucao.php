<?php
$conn = mysqli_connect("localhost", "root", "", "biblioteca");
if (!$conn) die("Erro na conexão");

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
    e.id_emprestimo,
    e.nome_completo,
    e.cpf,
    e.data_devolucao,
    o.titulo_subtitulo
FROM emprestimo e
JOIN obra o ON o.id_obra = e.obra_id_obra
WHERE e.status != 'DEVOLVIDO'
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
        <li><a href="livros_emprestados.php">Empréstimos</a></li>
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
    <th>Obra</th>
    <th>Prev. Devolução</th>
    <th>Ação</th>
</tr>
</thead>
<tbody>

<?php
while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>
        <td>{$row['id_emprestimo']}</td>
        <td>{$row['nome_completo']}</td>
        <td>{$row['cpf']}</td>
        <td>{$row['titulo_subtitulo']}</td>
        <td>{$row['data_devolucao']}</td>
        <td>
            <form method='post'>
                <input type='hidden' name='id_emprestimo' value='{$row['id_emprestimo']}'>
                <button>Devolver</button>
            </form>
        </td>
    </tr>";
}
?>

</tbody>
</table>

</div>
</main>

</body>
</html>

<?php mysqli_close($conn); ?>
