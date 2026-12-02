<?php
    require 'includes/conexao_bd.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wellness Club</title>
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
                    <li><a href="login.php">Login</a></li>
                    <li><a href="#sobre">Sobre</a></li>
                    <li><a href="#planos">Planos</a></li>
                    <li><a href="#modalidades">Modalidades</a></li>
                    <li><a href="#horarios">Horários</a></li>
                    <li><a href="listar.php">Admin</a></li>
                    <li><a href="#cadastro" class="btn-nav">Matricule-se</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>

        <section id="sobre" class="secao fundo-claro">

            <div class="container sobre-conteudo">
                <div class="sobre-texto">
                    <h1>Bem-vindo à Wellness Club</h1>
                    <p>Aqui na Wellness Club você irá contar com uma estrutura de alto padrão, climatizada, aberta todos os dias para você.</p>
                    <p>Aqui você irá cuidar da sua saúde, mente e corpo, em um ambiente certo. Alegre e ideal para as suas atividades.</p>
                    <a href="#planos" class="btn-verde">Conhecer os Planos</a>
                </div>

                <div class="sobre-imagem">
                    <img src="imagens/Wellness_club.jpg" alt="Fachada da academia Wellness Club">
                </div>
            </div>

        </section>

        <section id="planos" class="secao">

            <div class="container">
                <h2 class="titulo-secao">Wellness Club - Escolha o seu plano</h2>
                <p class="subtitulo-secao">Equipamentos modernos, aulas coletivas, sem taxa de cancelamento e com acesso imediato.</p>

                <div class="grade-cards">
                    <article class="card-plano">
                        <h3>Plano Mensal</h3>
                        <p class="preco">R$ 109,99<span>/mês</span></p>
                        <ul class="lista-beneficios">
                            <li>✔ Acesso à musculação e cardio</li>
                            <li>✔ Acesso ao Wellness App</li>
                            <li>✖ Aulas coletivas</li>
                        </ul>
                        <button class="btn-escolher" data-plano="Mensal">Escolher Plano Mensal</button>
                    </article>

                    <article class="card-plano">
                        <h3>Plano Semestral</h3>
                        <p class="preco">R$ 99,90<span>/mês</span></p>
                        <ul class="lista-beneficios">
                            <li>✔ Acesso à musculação e cardio</li>
                            <li>✔ Acesso ao Wellness App</li>
                            <li>✔ Aulas coletivas inclusas</li>
                            <li>✔ Leve 1 amigo 5x por mês</li>
                            <li>✔ 1 Avaliação física gratuita</li>
                        </ul>
                        <button class="btn-escolher" data-plano="Semestral">Escolher Plano Semestral</button>
                    </article>

                    <article class="card-plano plano-destaque">
                        <span class="etiqueta">Mais vantajoso</span>
                        <h3>Plano Anual</h3>
                        <p class="preco">R$ 79,90<span>/mês</span></p>
                        <ul class="lista-beneficios">
                            <li>✔ Acesso à musculação e cardio</li>
                            <li>✔ Acesso ao Wellness App</li>
                            <li>✔ Aulas coletivas inclusas</li>
                            <li>✔ Leve 2 amigos 5x por mês</li>
                            <li>✔ Desconto na mensalidade</li>
                            <li>✔ 1 Avaliação física gratuita a cada 3 meses</li>
                            <li>✔ Fidelidade de 12 meses</li>
                        </ul>
                        <button class="btn-escolher" data-plano="Anual">Escolher Plano Anual</button>
                    </article>
                </div>
            </div>

        </section>

        <section id="modalidades" class="secao fundo-claro">

            <div class="container">
                <h2 class="titulo-secao">Nossas Modalidades</h2>
                <div class="grade-cards">
                    <article class="card-modalidade">
                        <img src="imagens/musculacao.jpeg" alt="Área de musculação com aparelhos">
                        <div class="card-info">
                            <h3>Musculação</h3>
                            <p>Aparelhos modernos e acompanhamento de professores na sala.</p>
                        </div>
                    </article>

                    <article class="card-modalidade">
                        <img src="imagens/cardio.jpeg" alt="Esteiras e bicicletas ergométricas">
                        <div class="card-info">
                            <h3>Área Cardio</h3>
                            <p>Esteiras, bikes e elípticos para melhorar seu condicionamento.</p>
                        </div>
                    </article>

                    <article class="card-modalidade">
                        <img src="imagens/aulas_coletivas.jpeg" alt="Aula coletiva em grupo">
                        <div class="card-info">
                            <h3>Aulas Coletivas</h3>
                            <p>FitDance, Spinning, Funcional e Alongamento.</p>
                        </div>
                    </article>
                </div>
            </div>

        </section>

        <section id="horarios" class="secao">

            <div class="container">
                <h2 class="titulo-secao">Horário das Aulas</h2>
                <div class="tabela-responsiva">
                    <table>
                        <thead>
                            <tr>
                                <th>Horário</th>
                                <th>Segunda / Quarta</th>
                                <th>Terça / Quinta</th>
                                <th>Sexta</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>08:00</td>
                                <td>Funcional</td>
                                <td>Alongamento</td>
                                <td>Funcional</td>
                            </tr>
                            <tr>
                                <td>18:30</td>
                                <td>Spinning</td>
                                <td>FitDance</td>
                                <td>Spinning</td>
                            </tr>
                            <tr>
                                <td>19:30</td>
                                <td>FitDance</td>
                                <td>Abdominal</td>
                                <td>Treino Livre</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </section>

        <section id="cadastro" class="secao fundo-azul">

            <div class="container">
                <h2 class="titulo-secao texto-branco">Faça sua matrícula abaixo</h2>

                <form id="form-cadastro" action="cadastro.php" method="POST" class="formulario">
                    <div class="campo">
                        <label for="nome">Nome Completo:</label>
                        <input type="text" id="nome" name="nome" placeholder="Seu nome">
                    </div>

                    <div class="campo">
                        <label for="email">E-mail:</label>
                        <input type="email" id="email" name="email" placeholder="email@exemplo.com">
                    </div>

                    <div class="campo">
                        <label for="telefone">Telefone:</label>
                        <input type="tel" id="telefone" name="telefone" placeholder="(21) 99999-9999">
                    </div>

                    <div class="campo">
                        <label for="plano">Plano Escolhido:</label>
                        <select id="plano" name="plano">
                            <option value="Mensal">Plano Mensal - R$ 109,99</option>
                            <option value="Semestral">Plano Semestral - R$ 99,90</option>
                            <option value="Anual">Plano Anual - R$ 79,90</option>
                        </select>
                    </div>

                    <p id="mensagem-erro" class="erro"></p>

                    <button type="submit" class="btn-verde btn-largo">Confirmar Cadastro</button>
                </form>
            </div>

        </section>
    </main>

    <footer>

        <div class="container">
            <p>&copy; 2026 Wellness Club - Projeto de Tecnologias Computacionais</p>
        </div>

    </footer>

    <script src="js/javascript.js"></script>
</body>
</html>