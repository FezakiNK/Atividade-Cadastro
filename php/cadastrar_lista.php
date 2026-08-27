<?php
require_once "conexao.php";

$nome = $_POST["nome"];
$categoria = $_POST["categoria"];
$marca = $_POST["marca"];
$preco = $_POST["preco"];
$quantidade = $_POST["quantidade"];
$fornecedor = $_POST["fornecedor"];

$sql = "INSERT INTO produto (Nome, Categoria, Marca, Preço, Quantidade, Fornecedor) VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "sssdis",$nome,$categoria,$marca,$preco,$quantidade,$fornecedor
);

if ($stmt->execute()) {
    header("Location: lista.php");
    exit;
} else {
    echo "Erro ao cadastrar: " . $stmt->error;
}
?>
