<?php

include "config/conexao.php";

$id_produto = $_GET["id_produto"];

$sql = "SELECT * FROM produtos WHERE id_produto = $id_produto";

$resultado = $conexao->query($sql);

$produto = $resultado->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Bicho Bom</h1>

        <p class="subtitulo">Editar produto</p>

        <div class="formulario">

            <h2>Alterar Produto</h2>

            <form action="atualizar.php" method="POST">

                <input type="hidden" name="id_produto"
                    value="<?php echo $produto["id_produto"]; ?>">

                <label for="nome">Nome do produto:</label>

                <input type="text" id_produto="nome" name="nome"
                    value="<?php echo htmlspecialchars($produto["nome"]); ?>"
                    required>

                <label for="categoria">Categoria:</label>

                <select id="categoria" name="categoria" required>

                    <option value="">Selecione uma categoria</option>

                    <option value="Rações" <?php if ($produto["categoria"] == "Rações") echo "selected"; ?>>
                        Rações
                    </option>

                    <option value="Brinquedos" <?php if ($produto["categoria"] == "Brinquedos") echo "selected"; ?>>
                        Brinquedos
                    </option>

                    <option value="Higiene" <?php if ($produto["categoria"] == "Higiene") echo "selected"; ?>>
                        Higiene
                    </option>

                    <option value="Acessórios" <?php if ($produto["categoria"] == "Acessórios") echo "selected"; ?>>
                        Acessórios
                    </option>

                    <option value="Medicamentos" <?php if ($produto["categoria"] == "Medicamentos") echo "selected"; ?>>
                        Medicamentos
                    </option>

                </select>

                <label for="preco">Preço de venda (R$):</label>

                <input type="number" id="preco" name="preco"
                    min="0.01" step="0.01"
                    value="<?php echo $produto["preco"]; ?>"
                    required>

                <label for="quantidade">Quantidade em estoque:</label>

                <input type="number" id="quantidade" name="quantidade"
                    min="0"
                    value="<?php echo $produto["qtd"]; ?>"
                    required>

                <button type="submit">Salvar alterações</button>

            </form>

        </div>

        <p class="rodape">
            <a href="listar.php">Voltar para a lista</a>
        </p>

    </div>

</body>
</html>