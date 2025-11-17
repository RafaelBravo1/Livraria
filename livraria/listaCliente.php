<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Livros</title>
    <style>body{
        margin-left: 100px;
        margin-right: 100px;
    }</style>
</head>

<body>
    <h1>Listagem de Livros</h1>
    <input type="submit" value="Voltar" name="voltar" onclick="voltar()">
    <table border="1">
        <thead>
            <th>ID</th>
            <th>Nome</th>
            <th>Endereço</th>
            <th>CPF</th>
            <th>Telefone</th>
            <th>E-mail</th>
            <th colspan="2">Ação</th>
        </thead>
        <?php
        include_once("conecta.php");
        $dados = mysqli_query($conexao, "SELECT * FROM `clientes`");
        while ($item = mysqli_fetch_array($dados)) {

            echo "<tr>" ;
            echo "<td>" . $item['id_cliente'] .  "</td>" .
                "<td>" . $item['nome'] . "</td>" .
                "<td>" . $item['endereco'] . "</td>" .
                "<td>" . $item['cpf'] . "</td>" .
                "<td>" . $item['tel'] . "</td>" .
                "<td>" . $item['email'] . "</td>" ; ?>
                <td bgcolor='green'> <a href="editarCliente.php?id=<?=$item['id_cliente'];?>">✏️ </td>
                <?php
             echo   "<td bgcolor='red' onclick='verifica(" . $item['id_cliente'] . ")'> <a href='#'>🗑️</a> </td>" .
                "</tr>";
        }  ?>
    </table>
    <script>
        function verifica(recid) {
            if (confirm("Deseja realmente excluir o cliente?")) {
                window.location= "excluirCliente.php?id=" + recid;
            }
        }
    function voltar() {
        window.location="menuCliente.php";
    }
</script>

</body>

</html>