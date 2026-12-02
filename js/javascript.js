const btnMenu = document.getElementById('btn-menu');
const menuNav = document.getElementById('menu-navegacao');

if (btnMenu && menuNav) {
    btnMenu.addEventListener('click', function () {
        menuNav.classList.toggle('ativo');
    });
}

const botoesPlanos = document.querySelectorAll('.btn-escolher');
const selectPlano = document.getElementById('plano');

if (botoesPlanos.length > 0 && selectPlano) {
    botoesPlanos.forEach(function (botao) {
        botao.addEventListener('click', function () {
            const planoEscolhido = botao.getAttribute('data-plano');
            selectPlano.value = planoEscolhido;

            document.getElementById('cadastro').scrollIntoView({ behavior: 'smooth' });
        });
    });
}

const formCadastro = document.getElementById('form-cadastro');
const mensagemErro = document.getElementById('mensagem-erro');

if (formCadastro && mensagemErro && selectPlano) {
    formCadastro.addEventListener('submit', function (evento) {
        const nome = document.getElementById('nome').value.trim();
        const email = document.getElementById('email').value.trim();
        const plano = selectPlano.value;

        mensagemErro.textContent = '';

        if (nome === '' || email === '' || plano === '') {
            evento.preventDefault();
            mensagemErro.textContent = 'Por favor, preencha nome, e-mail e escolha um plano.';
        }
    });
}

const parametros = new URLSearchParams(window.location.search);

if (parametros.get('cadastro') === 'ok') {
    alert('Matrícula realizada com sucesso!');
}

if (parametros.get('editado') === 'ok') {
    alert('Cadastro atualizado com sucesso!');
}

if (parametros.get('excluido') === 'ok') {
    alert('Aluno excluído com sucesso!');
}

const formLogin = document.getElementById('form-login');

if (formLogin && mensagemErro) {
    formLogin.addEventListener('submit', function (evento) {
        const email = document.getElementById('email').value.trim();
        const senha = document.getElementById('senha').value.trim();

        mensagemErro.textContent = '';

        if (email === '' || senha === '') {
            evento.preventDefault();
            mensagemErro.textContent = 'Por favor, preencha o e-mail e a senha.';
        }
    });
}

if (parametros.get('login') === 'ok') {
    alert('Login realizado com sucesso!');
}