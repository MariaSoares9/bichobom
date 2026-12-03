
<?php

include "config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $senha = password_hash($senha, PASSWORD_DEFAULT);

    $sql = "SELECT * FROM funcionarios WHERE email = ?";
    $resultado = $conexao->prepare($sql);
    $resultado->execute([$email]);

    if ($resultado->rowCount() > 0) {

        echo "Erro: este funcionário já está cadastrado!";

    } else {

        $sql = "INSERT INTO funcionarios (nome, email, senha)
                VALUES (?, ?, ?)";

        $resultado = $conexao->prepare($sql);

        if ($resultado->execute([$nome, $email, $senha])) {

            echo "Funcionário cadastrado com sucesso!";
            echo "<br><a href='login.html'>Voltar ao login</a>";

        } else {

            echo "Erro ao cadastrar funcionário!";

        }
    }
}

?>
