<!DOCTYPE html>
<html lang="pt-br">

<head>
    <link rel="stylesheet" href="estilo.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Clientes</title>
</head>

<body>
    <h1>Cadastro de clientes</h1>
    
    <form action="cliente.php" method="POST">
        
        <label for="text">Nome</label>
        <input type="text" id="nome" name="nome" required>
        <label for="text">Endereço</label>
        <input type="text" id="endereco" name="endereco">
        <label for="text">CPF</label>
        <input type="text" id="cpf" name="cpf">
        <label for="text">Telefone</label>
        <input type="text" id="tel" name="tel">
        <label for="text">E-mail</label>
        <input type="email" name="email" id="email">
        <input type="submit" value="cadastrar" name="cadastrar">
        <input type="button" value="Voltar" onclick="voltar()">

    </form>
</body>
<script>
        function voltar() {
        window.location="menuCliente.php";
    }
</script>
</html>