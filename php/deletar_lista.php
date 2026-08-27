<?php
require_once "conexao.php";
// Pega o código enviado pela URL
$codigo = $_GET["codigo"];

// Exclui o produto
$sql = "DELETE FROM produto WHERE codigo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $codigo);

if ($stmt->execute()) {
    // Volta para a lista
    header("Location: lista.php");
    exit;
} else {
    echo "Erro ao excluir: " . $stmt->error;
}
?>