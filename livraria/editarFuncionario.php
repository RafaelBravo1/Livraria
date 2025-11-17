<<?php
    include("conecta.php");
    $sql_livros = "SELECT * FROM `usuarios` WHERE `id_usuario`=" . $_GET['id'];
    $query = $conexao->query($sql_livros) or die($conexao->error);
    $dados = $query->fetch_assoc();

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
        <h1>Editar Funcionário</h1>
        <form action="" method="POST">
            <label for="text">nome</label>
            <input type="text" name="nome" value="<?= $dados['nome']; ?>">
            <label for="text">cpf</label>
            <input type="text" name="cpf" value="<?= $dados['cpf']; ?>">
            <label for="text">Categoria</label>
            <select name="status" required>
                <option selected value="<?= $dados['status']; ?>">Categoria atual: <?= $dados['status']; ?></option>
                <option value="diretor">Diretor</option>
                <option value="Gerente">Gerente</option>
                <option value="supervisor">Supervisor</option>
                <option value="funcionario">Funcionário</option>
                <option value="estagiario">Estagiário</option>
            </select>
            <label for="text">email</label>
            <input type="email" name="email" value="<?= $dados['email']; ?>">
            <label for="text">login</label>
            <input type="text" name="login" value="<?= $dados['login']; ?>">
            <label for="text">Senha</label>
            <input type="text" name="senha" value="" placeholder="Senha não alterada" disabled>
            <input type="submit" value="Gravar">
        </form>
    </body>
    <?php
    if ($_POST) {
        if (empty($_POST['nome']) || empty($_POST['cpf']) || empty($_POST['status']) || empty($_POST['email']) || empty($_POST['login'])) {
            echo "<h2 style='color:red;'>Por favor, preencha todos os campos</h2>";
            die("<p style='color:red;'>erro, não foi possível editar o livro</p>");
            exit;
        } 
            $id = $_GET['id'];
            $nome = $_POST['nome'];
            $cpf = $_POST['cpf'];
            $status = $_POST['status'];
            $email = $_POST['email'];
            $login = $_POST['login'];
            mysqli_query($conexao, "UPDATE `usuarios` SET `nome`='$nome',`cpf`='$cpf',`status`='$status',`email`='$email',`login`='$login' WHERE `id_usuario` = $id");
            header("Location: listaFuncionario.php");
       
    }
    ?>

    </html>