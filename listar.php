<?php

include "config/conexao.php";

$pesquisa = $_GET["pesquisa"] ?? "";

$sql = "SELECT * FROM produtos WHERE nome LIKE '%$pesquisa%'";

$resultado = $conexao->query($sql);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Bicho Bom</h1>
        <p class="subtitulo">Produtos cadastrados no pet shop</p>

        <div class="formulario">

            <h2>Lista de Produtos</h2>

            <form action="listar.php" method="GET">

                <input type="text" name="pesquisa"
                    placeholder="Digite o nome do produto"
                    value="<?php echo htmlspecialchars($pesquisa); ?>">

                <button type="submit">Pesquisar</button>

                <a href="listar.php">Limpar</a>

            </form>

            <table>

                <tr>
                    <th>ID</th>
                    <th>Imagem</th>
                    <th>Produto</th>
                    <th>Categoria</th>
                    <th>Preço</th>
                    <th>Quantidade</th>
                    <th>Ação</th>
                </tr>

                <?php while ($produto = $resultado->fetch(PDO::FETCH_ASSOC)) { ?>

                    <tr>

                        <td><?php echo $produto["id_produto"]; ?></td>

                        <td>
                            <?php if ($produto["nomeImagem"]): ?>
                                <img width="80" src="uploads/<?php echo htmlspecialchars($produto["nomeImagem"]); ?>">
                            <?php else: ?>
                                <span>Sem imagem</span>
                            <?php endif; ?>
                        </td>

                        <td><?php echo htmlspecialchars($produto["nome"]); ?></td>

                        <td><?php echo htmlspecialchars($produto["categoria"]); ?></td>

                        <td>R$ <?php echo number_format($produto["preco"], 2, ",", "."); ?></td>

                        <td><?php echo $produto["qtd"]; ?></td>

                        <td>
                            <a href="editar.php?id_produto=<?php echo $produto["id_produto"]; ?>">Editar</a>

                            <a href="excluir.php?id_produto=<?php echo $produto["id_produto"]; ?>"
                                onclick="return confirm('Tem certeza que deseja excluir este produto?');">
                                Excluir
                            </a>
                        </td>

                    </tr>

                <?php } ?>

            </table>

            <a href="cadastrar.html" class="botao">Voltar</a>

        </div>

    </div>

</body>
</html>