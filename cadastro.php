<?php
require 'includes/conexao_bd.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $plano = trim($_POST['plano']);

    $sql = "INSERT INTO alunos (nome, email, telefone, plano) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $nome, $email, $telefone, $plano);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?cadastro=ok#cadastro");
        exit();
    } else {
        echo "Erro ao cadastrar: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conexao);
?>