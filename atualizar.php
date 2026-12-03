<?php

include "config/conexao.php";

$id = $_POST["id_produto"];
$nome = $_POST["nome"];
$categoria = $_POST["categoria"];
$preco = $_POST["preco"];
$qtd = $_POST["quantidade"];

$sql = "UPDATE produtos SET
        nome='$nome',
        categoria='$categoria',
        preco='$preco',
        qtd='$qtd'
        WHERE id=$id_produto";

if ($conexao->query($sql)) {
    echo "Produto atualizado com sucesso!";
} else {
    echo "Erro ao atualizar o produto!";
}

echo "<br><a href='listar.php'>Voltar para a lista</a>";

?>