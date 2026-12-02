<?php
    session_start();
    require 'includes/conexao_bd.php';

    if (isset($_SESSION['usuario'])) {
        header("Location: listar.php");
        exit();
    }

    $erro = "";

    if (isset($_GET['restrito'])) {
        $erro = "Área restrita! Faça login de administrador para acessar.";
    }
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = trim($_POST['email']);
        $senha = trim($_POST['senha']);

        $sql = "SELECT * FROM admin WHERE email = ? AND senha = ?";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $email, $senha);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($resultado) == 1) {
            $usuario = mysqli_fetch_assoc($resultado);
            $_SESSION['usuario'] = $usuario['email'];
            header("Location: listar.php?login=ok");
            exit();
        } else {
            $erro = "E-mail ou senha incorretos.";
        }

        mysqli_stmt_close($stmt);
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Wellness Club</title>
    <link rel="stylesheet" href="css/css.css">
</head>
<body class="pagina-login">

    <main class="login-box">
        <a href="index.php" class="login-logo">
            <img src="imagens/Logo.png" alt="Wellness Club">
        </a>

        <form id="form-login" action="login.php" method="POST" class="formulario">
            <h1 class="titulo-secao">Acesso ao Sistema</h1>

            <div class="campo">
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" placeholder="email@exemplo.com">
            </div>

            <div class="campo">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" placeholder="Digite sua senha">
            </div>

            <p id="mensagem-erro" class="erro"><?php echo $erro; ?></p>

            <button type="submit" class="btn-verde btn-largo">Entrar</button>
            <a href="index.php" class="btn-cancelar">Voltar ao Início</a>
        </form>
    </main>

    <script src="js/javascript.js"></script>
</body>
</html>