<<?php 
include("conecta.php");
$sql_livros="SELECT * FROM `clientes` WHERE `id_cliente`=".$_GET['id'];
$query=$conexao->query($sql_livros) or die($conexao->error);
$dados=$query->fetch_assoc();

?>>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <link rel="stylesheet" href="estilo.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de livros</title>
</head>

<body>
    <h1>Editar livro</h1>
    <form action="" method="POST">
         <form action="cliente.php" method="POST">
        <label for="text">Nome</label>
        <input type="text" id="nome" name="nome" required value="<?=$dados['nome'];?>">
        <label for="text">Endereço</label>
        <input type="text" id="endereco" name="endereco" value="<?=$dados['endereco'];?>">
        <label for="text">CPF</label>
        <input type="text" id="cpf" name="cpf" value="<?=$dados['cpf'];?>">
        <label for="text">Telefone</label>
        <input type="text" id="tel" name="tel" value="<?=$dados['tel'];?>">
        <label for="text">E-mail</label>
        <input type="email" name="email" id="email" value="<?=$dados['email'];?>">
        <input type="submit" value="Gravar">
    </form>
</body>
<?php
if ($_POST){
    if (empty($_POST['nome']) || empty($_POST['endereco']) || empty($_POST['cpf']) || empty($_POST['tel']) || empty($_POST['email'])){
        echo "<h2 style='color:red;'>Por favor, preencha todos os campos</h2>";
        die("<p style='color:red;'>erro, não foi possível editar o livro</p>");
        exit;
    }
$id=$_GET['id'];
$nome=$_POST['nome'];
$endereco=$_POST['endereco'];
$cpf=$_POST['cpf'];
$tel=$_POST['tel'];
$email=$_POST['email'];

mysqli_query($conexao,"UPDATE `clientes` SET `nome`='$nome',`endereco`='$endereco',`cpf`='$cpf',`tel`='$tel',`email`='$email' WHERE `id_cliente` = $id");
header("Location: listaCliente.php");

}
?>
</html>