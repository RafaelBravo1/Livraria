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
    <form action="" method="POST">
        <label for="text">Nome:</label>
        <input type="text" name="nome" placeholder="Nome">
        <label for="text">CPF:</label>
        <input type="text" name="cpf" placeholder="CPF">
        <label for="text">Status:</label>
        <select name="status" required>
            <option disabled selected>Escolha uma Categoria</option>
            <option value="diretor">Diretor</option>
            <option value="Gerente">Gerente</option>
            <option value="supervisor">Supervisor</option>
            <option value="funcionario">Funcionário</option>
            <option value="estagiario">Estagiário</option>
        </select>
        <label for="text">E-mail:</label>
        <input type="email" name="email" placeholder="email">
        <label for="text">Login:</label>
        <input type="text" name="login" placeholder="login">
        <label for="text">Senha:</label>
        <input type="password" name="senha" placeholder="Senha">
        <br>
        <input type="submit" value="cadastrar">
        <input type="button" value="Voltar" onclick="voltar()">
    </form>
    <?php
    include("conecta.php");
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST['nome'];
        $cpf = $_POST['cpf'];
        $status = $_POST['status'];
        $email = $_POST['email'];
        $login = $_POST['login'];
        $senha =/* $_POST['senha'];  */ password_hash($_POST['senha'], PASSWORD_DEFAULT);
        mysqli_query($conexao, "INSERT INTO `usuarios`(`id_usuario`, `nome`, `cpf`, `status`, `email`, `login`, `senha`) VALUES (default,'$nome','$cpf','$status','$email','$login','$senha')");
    }

    ?>
</body>
<script>
    function voltar() {
        window.location = "menuFuncionario.php";
    }
</script>

</html>