<?php
    require 'includes/verifica_login.php';
    require 'includes/conexao_bd.php';
    $sql = "SELECT * FROM alunos ORDER BY id DESC";
    $resultado = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alunos Cadastrados - Wellness Club</title>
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
                    <li><a href="index.php">Voltar ao Início</a></li>
                    <li><a href="index.php#cadastro" class="btn-nav">Novo Aluno</a></li>
                    <li><a href="logout.php">Sair</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="secao">
        <div class="container">
            <h1 class="titulo-secao">Alunos Cadastrados</h1>
            <div class="tabela-responsiva">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Telefone</th>
                            <th>Plano</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($aluno = mysqli_fetch_assoc($resultado)): ?>
                            <tr>
                                <td><?php echo $aluno['id']; ?></td>
                                <td><?php echo htmlspecialchars($aluno['nome']); ?></td>
                                <td><?php echo htmlspecialchars($aluno['email']); ?></td>
                                <td><?php echo htmlspecialchars($aluno['telefone']); ?></td>
                                <td><?php echo htmlspecialchars($aluno['plano']); ?></td>
                                <td class="acoes">
                                    <a href="editar.php?id=<?php echo $aluno['id']; ?>" class="btn-editar">Editar</a>
                                    <a href="excluir.php?id=<?php echo $aluno['id']; ?>" class="btn-excluir" onclick="return confirm('Tem certeza que deseja excluir este aluno?');">Excluir</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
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