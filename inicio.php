<?php
session_start();

$mostrar_modal = false;

if (!empty($_POST)) {
    $usuario_digitado = $_POST['usuario'] ?? '';
    $senha_digitada = $_POST['senha'] ?? '';

    $login_valido = false;
    $foto_usuario = '';

    if ($usuario_digitado === "admin" && $senha_digitada === "admin123") {
        $login_valido = true;
        $foto_usuario = 'https://cdn.rafled.com/anime-icons/images/2fddba302e7514f8ecd617bb9c1fc373cab0ef19e26f83ac48b03c1be83e61e1.jpg';
    } elseif ($usuario_digitado === "usuario" && $senha_digitada === "usuario123") {
        $login_valido = true;
        $foto_usuario = 'https://spider145hqs.com/wp-content/uploads/2022/10/destaque_bluelock_muneyukikaneshiro_yusukenomura_panini_17102022.jpg?w=640';
    } elseif ($usuario_digitado === "aleatorio" && $senha_digitada === "aleatorio123") {
        $login_valido = true;
        $foto_usuario = 'https://i.redd.it/i-got-bored-so-i-decided-to-draw-a-random-image-on-the-v0-4ig97vv85vjb1.png?width=1280&format=png&auto=webp&s=7177756d1f393b6e093596d06e1ba539f723264b';
    }
    if ($login_valido) {
        $_SESSION["usuario"] = $usuario_digitado;
        $_SESSION["logado"] = true;
        $_SESSION["foto"] = $foto_usuario;

        header("Location: menu.php");
        exit();
    } else {
        echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            var myModal = new bootstrap.Modal(document.getElementById("loginErrorModal"));
            myModal.show();
        });
        </script>';
    }
}
?>
<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - BlueLock</title>
    <link rel="icon" href="imagens/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <style>
        body {
            background: linear-gradient(to right, #02030D, #0E0C47);
        }

        p {
            color: white;
        }

        .fundo {
            background-image: url("https://images6.alphacoders.com/131/1319754.jpeg");
            background-repeat: no-repeat;
            background-size: cover;
            position: relative;
            width: 100%;
            height: 100vh;
        }

        .tinta {
            background-image: url("https://cdn.interago.com.br/img/png/w_0_q_8/300/mc/P%C3%A1ginas/01.%20Inicial//tinta-azul-background");
            background-repeat: no-repeat;
            background-size: contain;
            width: 80%;
            height: 10vw;
            margin: 0 auto;
            margin-top: 7%;
        }

        .placa {
            position: absolute;
            width: 40vw;
            height: 100vh;
            background: linear-gradient(to right, #02030D, #0E0C47);
        }

        .col-form-label {
            color: white;
            margin-left: 0;
        }

        .btn {
            width: 50%;
            margin-top: 3%;
        }

        .logar {
            background-color: white;
            margin-top: 5%;
            width: 100%;
            border-radius: 5px;
            padding-bottom: 2%;
            padding-top: 1%;
        }

        .modal-content {
            border-radius: 15px;
            border: none;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            background: linear-gradient(135deg, #0069FA, #0355c9ff);
            color: white;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            border-bottom: none;
        }

        .modal-body {
            padding: 25px;
            text-align: center;
            font-size: 1.1rem;
        }

        .modal-icon {
            font-size: 3rem;
            color: #0069FA;
            margin-bottom: 15px;
        }

        .btn-modal {
            background: linear-gradient(135deg, #02030D, #0E0C47);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 10px 25px;
            transition: all 0.3s;
        }

        .btn-modal:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        @media (max-width: 500px) {
            .placa {
                width: 100% !important;
                min-width: 100% !important;
                max-width: 100% !important;
                position: relative;
                height: 100vh;
            }

            .tinta {
                height: 20vw;
                margin-top: 10%;
            }

            .btn {
                width: 60%;
            }

            body,
            .fundo {
                background: linear-gradient(to right, #02030D, #0E0C47);
            }
        }
    </style>
</head>

<body>
    <div class="fundo">
        <div class="text-center placa">
            <div class="tinta">
                <p style="color: #0A0934; padding-top: 6%; font-size: 3vw; font-weight: 500;">LOGIN</p>
            </div>
            <form id="formUnico" action="" method="POST">
                <div style="margin-left: 15%; margin-right: 15%;">
                    <div class="row mb-3" style="text-align: start;">
                        <div class="col">
                            <label for="nome" class="col-form-label">Usuário</label>
                            <input name="usuario" class="form-control" type="text" minlength="2" placeholder="Digite seu usuário" aria-label="default input example" id="nome">
                        </div>
                    </div>
                    <div class="row mb-3" style="text-align: start;">
                        <div class="col">
                            <label for="senha" class="col-form-label">Senha</label>
                            <div class="position-relative">
                                <input name="senha" type="password" class="form-control" id="senha" placeholder="Digite sua senha" minlength="5" style="padding-right: 5vw;">
                                <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-4" id="toggleSenha" style="cursor: pointer; font-size: 1.2rem;"></i>
                            </div>
                            <p style="margin-top: 1%;">Esqueceu a senha?</p>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-outline-light" role="button">Logar</button>
                <div class="row mb-3" style="margin-top: 5%">
                    <div class="col-3"></div>
                    <div class="col-3">
                        <div class="logar">
                            <img src="https://agenciapnz.com/wp-content/uploads/Logo-Google-G.png" alt="Google" width="20">
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="logar">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/51/Facebook_f_logo_%282019%29.svg/1280px-Facebook_f_logo_%282019%29.svg.png" alt="Facebook" width="20">
                        </div>
                    </div>
                    <div class="col-3"></div>
                </div>
                <p style="margin-top: 1%;">Não tem uma conta? <a href="usuario.php" style="color: #28A5E3;">Cadastre-se</a></p>
            </form>
        </div>
    </div>

    <div class="modal fade" id="loginErrorModal" tabindex="-1" aria-labelledby="loginErrorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginErrorModalLabel"><i class="bi bi-exclamation-triangle-fill me-2"></i>Erro de Login</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="modal-icon">
                        <i class="bi bi-x-circle-fill"></i>
                    </div>
                    <p style="color: black;">Nome de usuário ou senha incorretos.</p>
                    <p class="text-muted">Por favor, verifique suas credenciais e tente novamente.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-modal" data-bs-dismiss="modal">Entendi</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const senhaInput = document.getElementById('senha');
            const toggleSenha = document.getElementById('toggleSenha');

            if (senhaInput && toggleSenha) {
                toggleSenha.addEventListener('click', function() {
                    if (senhaInput.type === "password") {
                        senhaInput.type = "text";
                        toggleSenha.classList.remove("bi-eye");
                        toggleSenha.classList.add("bi-eye-slash");
                    } else {
                        senhaInput.type = "password";
                        toggleSenha.classList.remove("bi-eye-slash");
                        toggleSenha.classList.add("bi-eye");
                    }
                });
            } else {
                console.error('Elementos de senha não encontrados');
            }

            const form = document.querySelector("form");
            const camposObrigatorios = ["nome", "senha"];

            if (form) {
                camposObrigatorios.forEach((campoId) => {
                    const campo = document.getElementById(campoId);
                    if (campo) {
                        campo.addEventListener("input", () => {
                            if (campo.value.trim() !== "") {
                                campo.classList.remove("is-invalid");
                            }
                        });
                    }
                });

                form.addEventListener("submit", function(e) {
                    let formularioValido = true;
                    camposObrigatorios.forEach((campoId) => {
                        const campo = document.getElementById(campoId);
                        if (campo && campo.value.trim() === "") {
                            campo.classList.add("is-invalid");
                            formularioValido = false;
                        }
                    });
                    if (!formularioValido) e.preventDefault();
                });
            }
        });
    </script>
</body>

</html>