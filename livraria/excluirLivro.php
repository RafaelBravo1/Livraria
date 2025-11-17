<?php 
include_once("conecta.php");
$recid=intval($_GET['id']);
mysqli_query($conexao, "DELETE FROM livros WHERE id_livro=$recid");
header('location:listaLivro.php');

?>