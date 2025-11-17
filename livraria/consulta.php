<?php
include("conecta.php");
$resultado=mysqli_query($conexao,"SELECT * FROM `livros` WHERE 1");
while ($livro = mysqli_fetch_assoc($resultado)) {
    echo "ID: " . $livro['id_livro'] . "<br>";
    echo "Título: " . $livro['titulo'] . "<br>";
    echo "Autor: " . $livro['autor'] . "<br>";
    echo "Categoria: " . $livro['categoria']."<br>";
    echo "Editora: " . $livro['editora']."<br>";
    echo "<hr>";
}

?>