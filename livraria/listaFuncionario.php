<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Funcionários</title>
    <style>body{
        margin-left: 100px;
        margin-right: 100px;
    }</style>
</head>

<body>
    <h1>Lista de Funcionários</h1>
    <input type="submit" value="Voltar" name="voltar" onclick="voltar()">
    <table border="1">
        <thead>
            <th>ID</th>
            <th>Nome</th>
            <th>CPF</th>
            <th>Status</th>
            <th>E-mail</th>
            <th>Login</th>
            <th colspan="2">Ação</th>
        </thead>
        <?php
        include_once("conecta.php");
        $dados = mysqli_query($conexao, "SELECT * FROM `usuarios`");
        while ($item = mysqli_fetch_array($dados)) {

            echo "<tr>" ;
            echo "<td>" . $item['id_usuario'] .  "</td>" .
                "<td>" . $item['nome'] . "</td>" .
                "<td>" . $item['cpf'] . "</td>" .
                "<td>" . $item['status'] . "</td>" .
                "<td>" . $item['email'] . "</td>" .
                "<td>" . $item['login'] . "</td>" ; ?>
                <td bgcolor='green'> <a href="editarFuncionario.php?id=<?=$item['id_usuario'];?>">✏️ </td>
                <?php
             echo   "<td bgcolor='red' onclick='verifica(" . $item['id_usuario'] . ")'> <a href='#'>🗑️</a> </td>" .
                "</tr>";
        }  ?>
    </table>
    <script>
        function verifica(recid) {
            if (confirm("Deseja realmente excluir o Funcionário?")) {
                window.location= "excluirFuncionario.php?id=" + recid;
            }
        }
    function voltar() {
        window.location="menuFuncionario.php";
    }
</script>

</body>

</html>