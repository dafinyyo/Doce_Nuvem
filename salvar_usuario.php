<?php

// inicia a sessão do usuário
session_start();

// conecta com o banco de dados
include "conexao.php";

// verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // pega os dados preenchidos no formulário
    $nome = trim($_POST["nome"] ?? "");
    $cpf = trim($_POST["cpf"] ?? "");
    $telefone = trim($_POST["telefone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $endereco = trim($_POST["endereco"] ?? "");

    // verifica se todos os campos foram preenchidos
    if ($nome == "" || $cpf == "" || $telefone == "" || $email == "" || $endereco == "") {
        die("Preencha todos os campos.");
    }

    // prepara o comando para salvar os dados
    $sql = "INSERT INTO usuarios (nome, cpf, telefone, email, endereco)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Não foi possível preparar o cadastro.");
    }

    // coloca os dados nos espaços do comando
    $stmt->bind_param("sssss", $nome, $cpf, $telefone, $email, $endereco);

    // tenta salvar no banco
    if ($stmt->execute()) {

        // guarda o id do usuário na sessão
        $_SESSION["usuario_id"] = $conn->insert_id;

        // volta para a página mostrando a confirmação
        header("Location: usuario.php?cadastro=sucesso");
        exit();

    } else {
        die("Não foi possível salvar o cadastro.");
    }

    $stmt->close();

} else {
    echo "O formulário não foi enviado corretamente.";
}

// fecha a conexão
$conn->close();

?>