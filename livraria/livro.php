<?php
include("conecta.php");

$titulo = $_POST['titulo'];
$autor = $_POST['autor'];
$categoria = $_POST['categoria'];
$editora = $_POST['editora'];
$n_pag = $_POST['n_pag'];
if (isset($_FILES['arquivo'])) {
    $arquivo = $_FILES['arquivo'];
    if ($arquivo['error'])
    die("falha ao enviar arquivo");

    if ($arquivo['size']>2097152)
    die("aquivo muito grande, tamanho maximo: 2MB");

    $pasta = "arquivos/";
    $nomedoArquivo=$arquivo['name'];
    $novoNomedoArquivo=uniqid();
    $extensao=strtolower(pathinfo($nomedoArquivo,PATHINFO_EXTENSION));

    if($extensao != "jpg" && $extensao !="png")
    die("Tipo de arquivo não aceito");

    $path=$pasta.$novoNomedoArquivo.".".$extensao;
    
    $deu_certo=move_uploaded_file($arquivo['tmp_name'],$path);
    if($deu_certo){
mysqli_query($conexao, " INSERT INTO `livros`(`id_livro`, `titulo`, `autor`, `categoria`, `editora`, `num_de_pag`,`imagens`) VALUES (default,'$titulo','$autor','$categoria','$editora','$n_pag','$path')");

    }else{
       echo "falha ao gravar";
    }
}


if ($_POST) {
    header("location:cad_livro.php");
}
