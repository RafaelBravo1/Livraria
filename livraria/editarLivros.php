<<?php
    include("conecta.php");
    $sql_livros = "SELECT * FROM `livros` WHERE `id_livro`=" . $_GET['id'];
    $query = $conexao->query($sql_livros) or die($conexao->error);
    $dados = $query->fetch_assoc();
    $sql_editoras = "SELECT * FROM `editoras`";
    $dadose = mysqli_query($conexao, $sql_editoras) or die($conexao->error);

$categoriaselecionada = $dados['categoria'];
/*    while ($contagem = mysqli_fetch_array($dadose)) {
    if ($categoriaselecionada == $contagem['id_editora']) {
        $selecionado = $contagem['nome'];
     }
    } */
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
            <label for="text">Título</label>
            <input type="text" name="titulo" value="<?= $dados['titulo']; ?>">
            <label for="text">Autor</label>
            <input type="text" name="autor" value="<?= $dados['autor']; ?>">
            <label for="text">Categoria</label>
            <select name="categoria" required>
                <option selected value="<?= $dados['categoria']; ?>"><?= ucfirst(mb_strtolower ($dados['categoria'], 'UTF-8')); ?> (Selecionada)</option>
                <option value="ação">Ação</option>
                <option value="aventura">Aventura</option>
                <option value="fantasia">Fantasia</option>
                <option value="contos e crônicas">Contos e crônicas</option>
                <option value="suspense">Suspense</option>
                <option value="terror">Terror</option>
                <option value="psicologia">Psicologia</option>
                <option value="infantil">Infantil</option>
            </select>
            <label for="text">Editora</label>
            <select name="editora" required>
                
                <?php while ($item = mysqli_fetch_array($dadose)) {
if ($dados['editora'] == $item['id_editora']) {
    echo "<option selected value=". $item['id_editora'].">". $item['nome'] ." (Selecionada) </option>";
}else{
                echo "<option value=".$item['id_editora'].">".$item['nome'] ."</option>";}
                 } ;?>
            </select>
            <label for="text">Número de páginas</label>
            <input type="number" name="n_pag" value="<?= $dados['num_de_pag']; ?>">
            <input type="submit" value="Gravar">
        </form>
    </body>
    <?php
    if ($_POST) {
        if (empty($_POST['titulo']) || empty($_POST['autor']) || empty($_POST['categoria']) || empty($_POST['editora']) || empty($_POST['n_pag'])) {
            echo "<h2 style='color:red;'>Por favor, preencha todos os campos</h2>";
            die("<p style='color:red;'>erro, não foi possível editar o livro</p>");
            exit;
        }
        $id = $_GET['id'];
        $titulo = $_POST['titulo'];
        $autor = $_POST['autor'];
        $categoria = $_POST['categoria'];
        $editora = $_POST['editora'];
        $n_pag = $_POST['n_pag'];

        mysqli_query($conexao, "UPDATE `livros` SET `titulo`='$titulo',`autor`='$autor',`categoria`='$categoria',`editora`='$editora',`num_de_pag`='$n_pag' WHERE `id_livro`=$id");
        header("Location: listaLivro.php");
    }
    ?>

    </html>