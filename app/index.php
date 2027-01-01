<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar</title>
    <style>
        :root {
            --destaque: #2f45c5;
            --texto: #151929;
            --suave: #555b6e;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, sans-serif;
            color: var(--texto);
            background: #eeeded;
        }


        main {
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .cartao {
            width: 100%;
            max-width: 420px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 32px;
            padding: 48px 24px 32px;
        }

        .icone {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: var(--destaque);
            display: grid;
            place-items: center;
        }

        h1 {
            margin: 24px 0 12px;
            font-size: 32px;
            line-height: 1.15;
        }

        header p {
            margin: 0;
            color: var(--suave);
            line-height: 1.5;
        }

        form,
        .campo {
            display: flex;
            flex-direction: column;
        }

        form {
            gap: 20px;
        }

        .campo {
            gap: 8px;
        }

        label {
            font-size: 14px;
            font-weight: 500;
        }

        input,
        button {
            font: inherit;
            font-size: 16px;
            height: 52px;
            border-radius: 12px;
        }

        input {
            width: 100%;
            min-width: 0;
            padding: 0 16px;
            color: var(--texto);
            border: 1px solid #7d8397;
        }

        button {
            border: 0;
            cursor: pointer;
        }

        .senha {
            display: flex;
            gap: 8px;
        }

        .alternar {
            min-width: 80px;
            font-size: 14px;
            font-weight: 500;
            color: var(--texto);
            background: #eef0f6;
        }

        .entrar {
            font-weight: 600;
            color: #fff;
            background: var(--destaque);
        }

        a {
            color: var(--destaque);
            font-size: 14px;
            font-weight: 500;
        }

        .esqueci {
            align-self: flex-end;
            min-height: 44px;
            display: flex;
            align-items: center;
        }

        .mensagem {
            margin: 0;
            font-size: 14px;
            color: #b3261e;
        }

        .mensagem:empty {
            display: none;
        }

        .mensagem.ok {
            color: #176b3a;
        }

        .cadastro {
            margin: auto 0 0;
            text-align: center;
            font-size: 14px;
            color: var(--suave);
        }

        .cadastro a {
            display: inline-block;
            padding: 12px 4px;
            font-weight: 600;
        }

        input:focus-visible,
        button:focus-visible,
        a:focus-visible {
            outline: 3px solid var(--destaque);
            outline-offset: 2px;
        }

        /* Telas maiores: cartão centralizado */
        @media (min-width: 600px) {
            body {
                background: #eef0f6;
            }

            main {
                justify-content: center;
            }

            .cartao {
                flex: 0 1 auto;
                padding: 48px;
                background: #fff;
                border-radius: 20px;
                box-shadow: 0 12px 40px rgba(20, 24, 46, .08);
            }
        }
    </style>
</head>

<body>
    <main>
        <div class="cartao">
            <header>
                <div class="icone" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="5" y="11" width="14" height="10" rx="2" />
                        <path d="M8 11V7a4 4 0 0 1 8 0v4" />
                    </svg>
                </div>
                <h1>Entrar</h1>
                <p>Acesse sua conta para continuar.</p>
            </header>

            <form id="login" novalidate>
                <div class="campo">
                    <label for="email">E-mail</label>
                    <input id="email" name="email" type="email" autocomplete="email" placeholder="voce@exemplo.com">
                </div>

                <div class="campo">
                    <label for="senha">Senha</label>
                    <div class="senha">
                        <input id="senha" name="senha" type="password" autocomplete="current-password"
                            placeholder="Sua senha">
                        <button class="alternar" type="button" aria-pressed="false">Mostrar</button>
                    </div><br>
                    <a class="esqueci" href="#">Esqueci minha senha</a>
                </div>

                <p class="mensagem" role="status"></p>
                <button class="entrar" type="submit">Entrar</button>
            </form>

            <p class="cadastro">Não tem conta? <a href="#">Criar conta</a></p>
        </div>
    </main>

    <script>
        const form = document.getElementById('login');
        const email = document.getElementById('email');
        const senha = document.getElementById('senha');
        const alternar = document.querySelector('.alternar');
        const mensagem = document.querySelector('.mensagem');

        alternar.addEventListener('click', () => {
            const mostrar = senha.type === 'password';
            senha.type = mostrar ? 'text' : 'password';
            alternar.textContent = mostrar ? 'Ocultar' : 'Mostrar';
            alternar.setAttribute('aria-pressed', mostrar);
        });

        form.addEventListener('input', () => {
            mensagem.textContent = '';
        });

        form.addEventListener('submit', (evento) => {
            evento.preventDefault();
            let erro = '';
            if (!/^\S+@\S+\.\S+$/.test(email.value.trim())) erro = 'Digite um e-mail válido.';
            else if (!senha.value) erro = 'Digite sua senha.';

            mensagem.classList.toggle('ok', !erro);
            mensagem.textContent = erro || 'Dados válidos. Demonstração: nada foi enviado.';
        });
    </script>
</body>

</html>