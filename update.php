<?php
include 'db.php';

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $genero = $_POST['genero'];
    $ano = $_POST['ano_publicacao'];
    $autor = $_POST['id_autor'];

    $sql = "UPDATE livros 
            SET titulo='$titulo', genero='$genero', ano_publicacao='$ano', id_autor='$autor' 
            WHERE id_livro=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Livro atualizado com sucesso. 
              <a href='read_livros.php'>Ver livros</a>";
    } else {
        echo "Erro: " . $conn->error;
    }
    $conn->close();
    exit();
}

$sql = "SELECT * FROM livros WHERE id_livro=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<html>
<head>
    <title>Atualizar Livro</title>
</head>
<body>
    <form method="POST" action="update_livros.php?id=<?php echo $row['id_livro']; ?>">
        <input type="text" name="titulo" value="<?php echo $row['titulo']; ?>" required>
        <input type="text" name="genero" value="<?php echo $row['genero']; ?>" required>
        <input type="number" name="ano_publicacao" value="<?php echo $row['ano_publicacao']; ?>" required>
        <input type="number" name="id_autor" value="<?php echo $row['id_autor']; ?>" required>
        <input type="submit" value="Atualizar">
    </form>
    <a href="read_livros.php">Ver livros</a>
</body>
</html>