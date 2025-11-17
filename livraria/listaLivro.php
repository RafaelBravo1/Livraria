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
            <th>Título</th>
            <th>Autor</th>
            <th>Categoria</th>
            <th>Editora</th>
            <th>Numero de páginas</th>
            <th colspan="2">Ação</th>
        </thead>
        <?php
        include_once("conecta.php");
        $dados = mysqli_query($conexao, "SELECT * FROM livros");
        $editora = mysqli_query($conexao, "SELECT * FROM  editoras");

        function Editora($id) //mostra o nome da editora ao invés do id comparando os dois bancos. precisa ser função pois não é possivel usar fetch dentro de outro fetch.
        {
            include("conecta.php");
            $sql = "SELECT nome FROM editoras WHERE id_editora = $id";
            $query = $conexao->query($sql) or die($conexao->error);
            $dados = $query->fetch_assoc();
            return $dados['nome'];
        }

        while ($item = mysqli_fetch_array($dados)) {

            echo "<tr>" ;
            echo "<td>" . $item['id_livro'] .  "</td>" .
                "<td>" . $item['titulo'] . "</td>" .
                "<td>" . $item['autor'] . "</td>" .
                "<td>" . $item['categoria'] . "</td>" .
                "<td>" . Editora($item['editora']) . "</td>" .//chama a função para mostrar o nome da editora
                "<td>" . $item['num_de_pag'] . "</td>" ; ?>
                <td bgcolor='green'> <a href="editarLivros.php?id=<?=$item['id_livro'];?>">✏️ </td>
                <?php
             echo   "<td bgcolor='red' onclick='verifica(" . $item['id_livro'] . ")'> <a href='#'>🗑️</a> </td>" .
                "</tr>";
        }  ?>
    </table>
    <script>
        function verifica(recid) {
            if (confirm("Deseja realmente excluir o livro?")) {
                window.location= "excluirLivro.php?id=" + recid;
            }
        }
    function voltar() {
        window.location="menuLivros.php";
    }
</script>

</body>

</html>