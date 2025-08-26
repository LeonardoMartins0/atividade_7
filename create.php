<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $genero = $_POST['genero'];
    $ano = $_POST['ano_publicacao'];
    $autor = $_POST['id_autor'];

    $sql = "INSERT INTO livros (titulo, genero, ano_publicacao, id_autor)
            VALUES ('$titulo', '$genero', '$ano', '$autor')";

    if ($conn->query($sql) === TRUE) {
        echo "Livro adicionado com sucesso!";
    } else {
        echo "Erro: " . $conn->error;
    }
    $conn->close();
}
?>

<html>
<head><title>Adicionar Livro</title></head>
<body>
    <form method="POST" action="create_livros.php">
        <input type="text" name="titulo" placeholder="Título" required>
        <input type="text" name="genero" placeholder="Gênero" required>
        <input type="number" name="ano_publicacao" placeholder="Ano" required>
        <input type="number" name="id_autor" placeholder="ID Autor" required>
        <input type="submit" value="Adicionar">
    </form>
    <a href="read_livros.php">Ver livros</a>
</body>
</html>