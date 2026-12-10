<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Controle de Devoluções</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background:
                linear-gradient(rgba(0, 41, 107, 0.88), rgba(0, 41, 107, 0.88)),
                url('https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?q=80&w=1600&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
        }

        .login-container {
            width: 100%;
            max-width: 460px;
            padding: 20px;
        }

        .login-card {
            background: #fff;
            border-radius: 28px;
            padding: 50px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
        }

        .logo {
            text-align: center;
            margin-bottom: 10px;
            font-size: 54px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #0b5ed7;
        }

        .subtitulo {
            text-align: center;
            color: #475569;
            font-size: 18px;
            margin-bottom: 40px;
        }

        .form-label {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .form-control {
            height: 54px;
            border-radius: 14px;
            border: 1px solid #dbe2ea;
            padding-left: 16px;
            font-size: 15px;
        }

        .form-control:focus {
            border-color: #0b5ed7;
            box-shadow: 0 0 0 4px rgba(11,94,215,.15);
        }

        .btn-login {
            width: 100%;
            height: 54px;
            border: none;
            border-radius: 14px;
            background: #0b5ed7;
            color: white;
            font-size: 16px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-login:hover {
            background: #0848a8;
            transform: translateY(-1px);
        }

        .alert {
            border-radius: 14px;
            font-size: 14px;
        }

        .footer-text {
            margin-top: 28px;
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
        }

    </style>

</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <div class="logo">
                Controle de Devoluções
            </div>

            <div class="subtitulo">
                Sistema de Devoluções
            </div>

            @if(session('error'))
                <div class="alert alert-danger mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="mb-4">
                    <label class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Digite seu email"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        Senha
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Digite sua senha"
                        required>
                </div>

                <button
                    type="submit"
                    class="btn-login">
                    Entrar
                </button>

                <div class="text-center mt-3">

    <a href="#"
       class="text-decoration-none fw-semibold"
       data-bs-toggle="modal"
       data-bs-target="#modalEsqueciSenha">

        Esqueceu sua senha?

    </a>

</div>
            </form>

            <div class="footer-text">
                Controle de Devoluções
            </div>

        </div>

    </div>

    <!-- modal esqueci minha senha -->

<div class="modal fade"
     id="modalEsqueciSenha"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4">

            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="bi bi-shield-lock me-2 text-primary"></i>

                    Recuperação de Senha

                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <p class="mb-3">

                    Por questões de segurança, a redefinição de senha é realizada apenas pelo administrador do sistema.

                </p>

                <div class="alert alert-info mb-0">

                    <strong>Como proceder?</strong>

                    <br>

                    Entre em contato com o setor de TI ou com o administrador responsável para solicitar uma nova senha.

                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-primary"
                        data-bs-dismiss="modal">

                    Entendi

                </button>

            </div>

        </div>

    </div>

</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
