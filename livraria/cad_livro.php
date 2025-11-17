<!DOCTYPE html>
<html lang="pt-br">

<head>
    <link rel="stylesheet" href="estilo.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de livros</title>
</head>

<body>
    <h1>Cadastro de livros</h1>
    <form action="livro.php" method="POST" enctype="multipart/form-data">
        <label for="text">Título</label>
        <input type="text" name="titulo" placeholder="Nome do livro">
        <label for="text">Autor</label>
        <input type="text" name="autor" placeholder="Autor">
        <label for="text">Categoria</label>
        <select name="categoria" required>
            <option disabled selected>Escolha uma Categoria</option>
            <option value="ação">Ação</option>
            <option value="aventura">aventura</option>
            <option value="fantasia">fantasia</option>
            <option value="contos e crônicas">Contos e crônicas</option>
            <option value="suspense">suspense</option>
            <option value="terror">terror</option>
            <option value="psicologia">psicologia</option>
            <option value="infantil">infantil</option>
        </select>
        <label for="text">Editora</label>
        <input type="text" name="editora" placeholder="Editora">
        <label for="text">Número de páginas</label>
        <input type="number" name="n_pag" placeholder="N° de páginas">
        <label for="">Selecione a imagem</label>
        <input type="file" name="arquivo">        


        <input type="submit" value="cadastrar">
        <input type="button" value="Voltar" onclick="voltar()">
    </form>
</body>
<script>
        function voltar() {
        window.location="menuLivros.php";
    }
    </script>
</html>