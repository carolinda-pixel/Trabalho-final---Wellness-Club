<?php
    require 'includes/verifica_login.php';
    require 'includes/conexao_bd.php';

    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);

        $sql = "DELETE FROM alunos WHERE id = ?";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: listar.php?excluido=ok");
            exit();
        } else {
            echo "Erro ao excluir: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    } else {
        header("Location: listar.php");
        exit();
    }

    mysqli_close($conexao);
?>