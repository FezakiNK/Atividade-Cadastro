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

    <h2>Cadastro de Produtos</h2>

    <main>

        <div class="caixa">

            <form action="cadastrar_lista.php" method="POST">
                <label>Nome do produto:</label>
                <br>
                <input type="text" name="nome" required>
                <br><br>

                <label>Categoria:</label>
                <br>
                <input type="text" name="categoria" required>
                <br><br>

                <label>Marca:</label>
                <br>
                <input type="text" name="marca" required>
                <br><br>

                <label>Preço:</label>
                <br>
                <input type="number" name="preco" step="0.01" required>
                <br><br>

                <label>Quantidade:</label>
                <br>
                <input type="number" name="quantidade" required>
                <br><br>

                <label>Fornecedor:</label>
                <br>
                <input type="text" name="fornecedor" required>
                <br><br>

                <input type="submit" value="Cadastrar">

            </form>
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