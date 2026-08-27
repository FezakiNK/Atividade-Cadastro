<?php
require_once "conexao.php";

$sql = "SELECT * FROM produto ORDER BY codigo DESC";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <title>Cadastro de Produtos</title>
</head>

<body>
    <header>
        <img src="../img/logotipo.jpeg" alt="Logo da Tech Novix" width="80px">
        <h1>Tech Novix</h1>
    </header>

    <nav>
        <a href="index.php">Início</a>
        <a href="lista.php">Lista</a>
    </nav>

    <h2>Lista de Produtos</h2>

    <main>

    <div class="tabela">

        <table border="1">
            <tr>
                <th>Código</th>
                <th>Nome</th>
                <th>Categoria</th>
                <th>Marca</th>
                <th>Preço</th>
                <th>Quantidade</th>
                <th>Fornecedor</th>
                <th>Editar</th>
                <th>Excluir</th>
            </tr>
            <?php while ($produto = $resultado->fetch_assoc()) { ?>
            <tr>
                <td>
                    <?= $produto["codigo"] ?>
                </td>
                <td>
                    <?= ($produto["Nome"]) ?>
                </td>
                <td>
                    <?= ($produto["Categoria"]) ?>
                </td>
                <td>
                    <?= ($produto["Marca"]) ?>
                </td>
                <td>
                    R$ <?= number_format($produto["Preço"], 2, ",", ".") ?>
                </td>
                <td>
                    <?= $produto["Quantidade"] ?>
                </td>
                <td>
                    <?= ($produto["Fornecedor"]) ?>
                </td>
                <td>
                    <a class="editar" href="editar_lista.php?codigo=<?= $produto["codigo"] ?>">
                        Editar
                    </a>
                </td>
                <td>
                    <a class="excluir" href="deletar_lista.php?codigo=<?= $produto["codigo"] ?>"
                        onclick="return confirm('Você deseja excluir este produto?')">
                        Excluir
                    </a>
                </td>
            </tr>
            <?php } 
        ?>
        </table>

        </div>

    </main>

     <footer>
        <p>Contatos:<br></p>
        <p>Telefone: 99 4002-8922<br><br></p>
        <p>© 2026 Tech Novix. Todos os direitos reservados<br></p>
        <p>Desenvolvido por: Anderson e Miqueias</p>
    </footer>

</body>
</html>