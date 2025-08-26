<?php
include 'db.php';

$sql = "SELECT * FROM livros";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1'>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Gênero</th>
                <th>Ano</th>
                <th>ID Autor</th>
                <th>Ações</th>
            </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id_livro']}</td>
                <td>{$row['titulo']}</td>
                <td>{$row['genero']}</td>
                <td>{$row['ano_publicacao']}</td>
                <td>{$row['id_autor']}</td>
                <td>
                    <a href='update_livros.php?id={$row['id_livro']}'>Editar</a> |
                    <a href='delete_livros.php?id={$row['id_livro']}'>Excluir</a>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Nenhum livro encontrado.";
}

$conn->close();

echo "<a href='create_livros.php'>Adicionar novo Livro</a>";
?>