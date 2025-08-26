<?php
include 'db.php';

$id = $_GET['id'];

$sql = "DELETE FROM livros WHERE id_livro=$id";

if ($conn->query($sql) === TRUE) {
    echo "Livro excluído com sucesso.
          <a href='read_livros.php'>Ver livros</a>";
} else {
    echo "Erro: " . $conn->error;
}

$conn->close();
exit();
?>