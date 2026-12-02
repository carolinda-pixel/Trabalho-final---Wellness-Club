<?php
    require 'includes/verifica_login.php';
    require 'includes/conexao_bd.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = intval($_POST['id']);
        $nome = trim($_POST['nome']);
        $email = trim($_POST['email']);
        $telefone = trim($_POST['telefone']);
        $plano = trim($_POST['plano']);

        $sql = "UPDATE alunos SET nome = ?, email = ?, telefone = ?, plano = ? WHERE id = ?";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "ssssi", $nome, $email, $telefone, $plano, $id);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: listar.php?editado=ok");
            exit();
        } else {
            echo "Erro ao atualizar: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }

    if (!isset($_GET['id'])) {
        header("Location: listar.php");
        exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM alunos WHERE id = ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$aluno = mysqli_fetch_assoc($resultado);
mysqli_stmt_close($stmt);

if (!$aluno) {
    header("Location: listar.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Aluno - Wellness Club</title>
    <link rel="stylesheet" href="css/css.css">
</head>
<body>
    <header id="topo">
        <div class="container header-conteudo">
            <a href="index.php" class="logo">
                <img src="imagens/Logo.png" alt="Wellness Club">
            </a>

            <button id="btn-menu" class="btn-menu" aria-label="Abrir menu">☰</button>

            <nav id="menu-navegacao">
                <ul>
                    <li><a href="index.php">Início</a></li>
                    <li><a href="listar.php">Voltar para Lista</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="secao fundo-azul">
        <div class="container">
            <h1 class="titulo-secao texto-branco">Editar Cadastro do Aluno</h1>

            <form id="form-cadastro" action="editar.php" method="POST" class="formulario">
                <input type="hidden" name="id" value="<?php echo $aluno['id']; ?>">

                <div class="campo">
                    <label for="nome">Nome Completo:</label>
                    <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($aluno['nome']); ?>">
                </div>

                <div class="campo">
                    <label for="email">E-mail:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($aluno['email']); ?>">
                </div>

                <div class="campo">
                    <label for="telefone">Telefone:</label>
                    <input type="tel" id="telefone" name="telefone" value="<?php echo htmlspecialchars($aluno['telefone']); ?>">
                </div>

                <div class="campo">
                    <label for="plano">Plano Escolhido:</label>
                    <select id="plano" name="plano">
                        <option value="">Selecione um plano...</option>
                        <option value="Mensal" <?php if ($aluno['plano'] == 'Mensal') echo 'selected'; ?>>Plano Mensal - R$ 109,99</option>
                        <option value="Semestral" <?php if ($aluno['plano'] == 'Semestral') echo 'selected'; ?>>Plano Semestral - R$ 99,90</option>
                        <option value="Anual" <?php if ($aluno['plano'] == 'Anual') echo 'selected'; ?>>Plano Anual - R$ 79,90</option>
                    </select>
                </div>

                <p id="mensagem-erro" class="erro"></p>

                <button type="submit" class="btn-verde btn-largo">Salvar Alterações</button>
                <a href="listar.php" class="btn-cancelar">Cancelar</a>
            </form>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 Wellness Club - Projeto de Tecnologias Computacionais</p>
        </div>
    </footer>

    <script src="js/javascript.js"></script>
</body>
</html>