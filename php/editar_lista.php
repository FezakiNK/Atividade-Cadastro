<?php
require_once "conexao.php";

$codigo = $_GET["codigo"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = $_POST["nome"];
    $categoria = $_POST["categoria"];
    $marca = $_POST["marca"];
    $preco = $_POST["preco"];
    $quantidade = $_POST["quantidade"];
    $fornecedor = $_POST["fornecedor"];

    // Atualiza o produto
    $sql = "UPDATE produto SET Nome = ?, Categoria = ?, Marca = ?, Preço = ?, Quantidade = ?, Fornecedor = ? WHERE codigo = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssdisi",$nome,$categoria,$marca,$preco,$quantidade,$fornecedor,$codigo);

    if ($stmt->execute()) {
        header("Location: lista.php");
        exit;
    } else {
        echo "Erro ao editar: " . $stmt->error;
    }
}
// Busca o produto no banco
$sql = "SELECT * FROM produto WHERE codigo = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $codigo);
$stmt->execute();

$resultado = $stmt->get_result();
$produto = $resultado->fetch_assoc();

if (!$produto) {
    die("Produto não encontrado.");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <title>Editar Produto</title>
</head>

<body>
    <header>
        <h1>Editar Produto</h1>
    </header>

    <nav>
        <a href="index.php">Início</a>
        <a href="lista.php">Voltar à Lista</a>
    </nav>

    <main>

        <div class="caixa">

            <form method="POST">
                <label>Nome:</label>
                <br>
                <input type="text" name="nome" value="<?= ($produto["Nome"]) ?>" required>
                <br><br>

                <label>Categoria:</label>
                <br>
                <input type="text" name="categoria" value="<?= ($produto["Categoria"]) ?>" required>
                <br><br>

                <label>Marca:</label>
                <br>
                <input type="text" name="marca" value="<?= ($produto["Marca"]) ?>" required>
                <br><br>

                <label>Preço:</label>
                <br>
                <input type="number" name="preco" step="0.01" value="<?= ($produto["Preço"]) ?>"
                    required>
                <br><br>

                <label>Quantidade:</label>
                <br>
                <input type="number" name="quantidade" value="<?= ($produto["Quantidade"]) ?>" required>
                <br><br>

                <label>Fornecedor:</label>
                <br>
                <input type="text" name="fornecedor" value="<?= ($produto["Fornecedor"]) ?>" required>
                <br><br>

                <input type="submit" value="Editar" onclick="return confirm('Você deseja editar este produto?')">
            </form>

        </div>

    </main>

    <footer>
        <p>Contatos:<br></p>
        <p>Telefone: 99 4002-8922<br></p>
        <p>Instagram:</p>
    </footer>

</body>
</html>