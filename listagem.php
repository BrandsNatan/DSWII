<?php
    session_start();
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Cecília Meireles</title>
    <link href="css/estilo.css" rel="stylesheet" type="text/css"/>

</head>
<body>
    
    <form action="cadastrar.php" method="get">
        <div id="box">
            <div>
                <label for="titulo">Título:</label><br>
                <input type="text" name="titulo" id="titulo" required>
            </div>

            <div>
                <label for="autor">Autor:</label><br>
                <input type="text" name="autor" id="autor" required>
            </div>

            <div>
                <label for="ano">Ano:</label><br>
                <input type="number" name="ano" id="ano" required>
            </div>

            <div>
                <label for="isbn">ISBN:</label><br>
                <input type="number" name="isbn" id="isbn" required>
            </div>
        </div>

        <hr>

        <input type="submit" value="Cadastrar">
        
    </form>
    
    <?php if( !isset( $_SESSION["livros"] ) ) : ?>
        <blockquote>Nenhum livro cadastrado</blockquote>
    <?php else : ?>
        <h3>Acervo:</h3>

        <table>
            <thead>
                <th></th>
                <th>TÍTULO</th>
                <th>AUTOR</th>
                <th>ANO</th>
                <th>ISBN</th>
                <th></th>
            </thead>
            <tbody>
                <?php for( $i=0; $i < count($_SESSION["livros"]); $i++ ) : ?>
                    <tr>
                        <td> <?= $i + 1 ?> </td>
                        <td> <?= $_SESSION["livros"][$i]["titulo"] ?> </td>
                        <td> <?= $_SESSION["livros"][$i]["autor"] ?> </td>
                        <td> <?= $_SESSION["livros"][$i]["ano"] ?> </td>
                        <td> <?= $_SESSION["livros"][$i]["isbn"] ?> </td>
                        <td id="btn-apaga" onclick='apagar(
                            "<?= $i ?>"
                        )'> 🗑️ </td>
                    </tr>
                <?php endfor ?>
            </tbody>
        </table>

        <button onclick="apagarTudo()">Limpar acervo</button>
    <?php endif ?>

    <script>
        function apagar(titulo) {
            confirm("Excluir " + titulo + "?")
            window.location.href = "deleta.php"
        }

        function apagarTudo() {
            confirm("Deseja excluir todo o acervo?")
            window.location.href = "limpa_acervo.php"
        }
    </script>

</body>
</html>