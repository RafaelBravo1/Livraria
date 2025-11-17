<?php 
include_once("conecta.php");
$recid=intval($_GET['id']);
mysqli_query($conexao, "DELETE FROM usuarios WHERE id_usuario=$recid");
header('location:listaFuncionario.php');

?>