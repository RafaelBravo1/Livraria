<?php
include("conecta.php");
$nome=$_POST['nome'];
$endereco=$_POST['endereco'];
$cpf=$_POST['cpf'];
$tel=$_POST['tel'];
$email=$_POST['email'];
mysqli_query($conexao," INSERT INTO `clientes`(`id_cliente`, `nome`, `endereco`, `cpf`, `tel`, `email`) VALUES (default,'$nome','$endereco','$cpf','$tel','$email')");
if($_POST){
    header("location:cad_cliente.php");
}
?>