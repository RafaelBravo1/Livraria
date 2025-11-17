<?php 
include_once("conecta.php");
$recid=intval($_GET['id']);
mysqli_query($conexao, "DELETE FROM `clientes` WHERE id_cliente=$recid");
header('location:listaCliente.php');

?>