<?php
if (!empty($_POST['login']) && !empty($_POST['senha'])) {
    include('conecta.php');
    $usuario = $_POST['login'];
    $senha = $_POST['senha'];
    $query = "SELECT * FROM `usuarios` WHERE `login`='$usuario'";
    $sql = mysqli_query($conexao, $query);

    if (mysqli_num_rows($sql) >= 1) {
        $dadosBanco = mysqli_fetch_assoc($sql);//pega os dados do usuário e coloca na variavel
        $senhaCriptografada = $dadosBanco['senha'];//separa o dado expecifico "senha" para outra variavel
        if (password_verify($senha, $senhaCriptografada))/* verifica se a senha digitada($senha) é a descriptografia da senha que está no banco($senhaCriptografada) */ {
            $_SESSION['usuario'] = $usuario;
            header('location:menu.php');
        } else {
            unset($_SESSION['usuario']);
            echo "usuario ou senha inválido";
        }
    } else {
        unset($_SESSION['usuario']);
        header('location:home.php');
    }
}

?>




<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css"
        integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/61b248fb6c.js" crossorigin="anonymous"></script>
</head>

<body>
    <div class="container" style="margin-top: 5%;">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header text-center">
                        <h1>Login</h1>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST">
                            <fieldset>
                                <div class="form-group">
                                    <label for="login">Login</label>
                                    <input type="text" name="login" id="login" required class="form-control">
                                </div>
                                <div class="form-group">
                                    <label for="senha">Senha</label>
                                    <input type="password" name="senha" id="senha" required class="form-control">
                                </div>
                                <input type="submit" value="Login" name="Login" class="btn btn-success btn-block">
                                <div class="text-center">
                                    <a href="cadastrar.php"> Cadastre-se</a>
                                </div>
                            </fieldset>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <script>
            const $aviso = document.querySelector(".alerta");
            if ($aviso) {
                setTimeout(() => {
                    $aviso.remove();
                }, 2000);
            }
        </script>
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
            integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous">
        </script>
</body>

</html>