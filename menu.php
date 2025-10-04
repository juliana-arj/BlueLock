<?php
session_start();

if (!isset($_SESSION["logado"]) || $_SESSION["logado"] !== true) {
    header("Location: index.php");
    exit();
}
?>
<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BlueLock</title>
    <link rel="icon" href="imagens/logo.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .user-info {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: white;
            position: relative;
            cursor: pointer;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #0069FA;
        }

        .user-name {
            font-size: 0.8rem;
            margin-top: 5px;
        }

        .user-menu {
            display: none;
            position: absolute;
            top: 100%;
            right: -1rem;
            background: #2a2a2a;
            border-radius: 5px;
            padding: 1px;
            margin-top: 5px;
        }

        .user-menu a {
            color: white;
            text-decoration: none;
            white-space: nowrap;
        }

        .user-menu a:hover {
            color: #0069FA;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to top, #02030D, #0E0C47);
            background-repeat: no-repeat;
            min-height: 100vh;
        }

        .navbar-custom {
            background-color: #121212;
            padding: 0.8rem 1rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .nav-links {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            align-items: center;
        }

        .nav-links li {
            position: relative;
            margin: 0 15px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            border-radius: 5px;
        }

        .nav-links a:hover {
            background-color: #2a2a2a;
        }

        .nav-links a i {
            margin-right: 8px;
            font-size: 1.1rem;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #2a2a2a;
            min-width: 200px;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            border-radius: 5px;
            overflow: hidden;
            top: 100%;
            left: 0;
        }

        .dropdown-content a {
            color: white;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            border-bottom: 1px solid #3a3a3a;
        }

        .dropdown-content a:last-child {
            border-bottom: none;
        }

        .dropdown-content a:hover {
            background-color: #3a3a3a;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .logo {
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .content {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
            text-align: center;
        }

        .tinta {
            background-image: url("https://cdn.interago.com.br/img/png/w_0_q_8/300/mc/P%C3%A1ginas/01.%20Inicial//tinta-azul-background");
            background-repeat: no-repeat;
            background-size: contain;
            background-position: center;
            width: 60vw;
            height: 15vw;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .texto-tinta {
            color: #0A0934;
            font-size: 4vw;
            font-weight: 700;
            text-align: center;
            margin: 0;
            padding: 0;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        .produtos {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 100px;
            margin-top: 5%;
        }

        .produto {
            width: 200px;
            height: 250px;
            background-color: #2a2a2a;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: transform 0.3s ease;
            margin-bottom: 10vh;
        }

        .produto:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        @media (max-width: 1200px) {
            .produtos {
                gap: 15px;
            }

            .produto {
                width: 180px;
                height: 220px;
            }
        }

        @media (max-width: 992px) {
            .nav-container {
                flex-direction: column;
                padding: 10px 0;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                margin-top: 10px;
            }

            .nav-links li {
                margin: 5px 10px;
            }

            .produto {
                width: 160px;
                height: 200px;
            }

            .tinta {
                width: 70%;
                height: 18vw;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                flex-direction: column;
                width: 100%;
            }

            .nav-links li {
                width: 100%;
                margin: 5px 0;
                text-align: center;
            }

            .dropdown-content {
                position: static;
                width: 100%;
                margin-top: 5px;
            }

            .user-info {
                flex-direction: row;
                justify-content: center;
                gap: 10px;
            }

            .user-name {
                margin-top: 0;
            }

            .user-menu {
                right: 0;
                left: 0;
                text-align: center;
            }
        }

        @media (max-width: 576px) {
            .navbar-custom {
                padding: 0.5rem;
            }

            .nav-links a {
                padding: 8px 12px;
                font-size: 0.9rem;
            }

            .logo img {
                width: 80px;
            }

            .user-avatar {
                width: 35px;
                height: 35px;
            }

            .user-name {
                font-size: 0.8rem;
            }

            .produtos {
                gap: 15px;
            }

            .produto {
                width: 140px;
                height: 180px;
            }

            .tinta {
                width: 80%;
                height: 20vw;
            }
        }

        @media (max-width: 200px) {
            .nav-container {
                flex-direction: column;
            }

            .nav-links {
                flex-direction: column;
                width: 100%;
            }

            .nav-links li {
                width: 100%;
                margin: 5px 0;
            }

            .dropdown-content {
                position: static;
                width: 100%;
            }

            .produtos {
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }

            .produto {
                width: 80%;
                height: 150px;
                max-width: 300px;
            }

            .tinta {
                width: 90%;
                height: 25vw;
            }

            .texto-tinta {
                font-size: 5vw;
            }
        }

        .rodape {
            padding: 40px;
            text-align: center;
            align-items: center;
        }
    </style>
</head>

<body>
    <nav class="navbar-custom">
        <div class="nav-container">
            <div class="logo"><img src="imagens/logo.png" alt="logo" width="100vw"></div>

            <ul class="nav-links">
                <li class="dropdown">
                    <a href="#">CADASTRO</a>
                    <div class="dropdown-content">
                        <a href="cliente.php"><i class="fas fa-user"></i> Cliente</a>
                        <a href="funcionario.php"><i class="fas fa-briefcase"></i> Funcionário</a>
                        <a href="fornecedor.php"><i class="fas fa-truck"></i> Fornecedor</a>
                        <a href="produto.php"><i class="fas fa-box"></i> Produto</a>
                        <a href="usuario.php"><i class="fas fa-users"></i> Usuários</a>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="#"></i> CONSULTA</a>
                    <div class="dropdown-content">
                        <a href="consultaCliente.php"><i class="fas fa-user"></i> Cliente</a>
                        <a href="consultaFuncionario.php"><i class="fas fa-briefcase"></i> Funcionário</a>
                        <a href="consultaFornecedor.php"><i class="fas fa-truck"></i> Fornecedor</a>
                        <a href="consultaProduto.php"><i class="fas fa-box"></i> Produto</a>
                        <a href="consultaUsuario.php"><i class="fas fa-users"></i> Usuários</a>
                    </div>
                </li>

                <li>
                    <div class="user-info" onclick="toggleUserMenu()">
                        <img src="<?php echo $_SESSION['foto'] ?? ''; ?>"
                            alt="Foto"
                            class="user-avatar"
                            onerror="this.src='https://media.istockphoto.com/id/827247322/pt/vetorial/danger-sign-vector-icon-attention-caution-illustration-business-concept-simple-flat.jpg?s=612x612&w=0&k=20&c=Sh_ACBawrfyU23atGVRvQzB6ql4nyVoKxsbN9ARoU6U='">
                        <span class="user-name"><?php echo $_SESSION["usuario"] ?? 'Visitante'; ?></span>

                        <div class="user-menu" id="userMenu">
                            <a onclick="sair()" style="color: white; text-decoration: none; display: block; padding: 8px 12px;">
                                <i class="fas fa-sign-out-alt"></i> Sair
                            </a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </nav>

    <div class="content">
        <div class="tinta">
            <p class="texto-tinta">PRODUTOS</p>
        </div>
        <div class="produtos">
            <div class="produto">
                <img src="https://cdn.kobo.com/book-images/4b8ad135-1214-4a67-93d2-d12a29fd6640/1200/1200/False/blue-lock-19.jpg" alt="logo" width="100%">
            </div>
            <div class="produto">
                <img src="https://a-static.mlcdn.com.br/1500x1500/manga-blue-lock-volume-25-panini/ebancas/a755d19ccf5611efac3f4201ac18503c/d9d7734ccba7e9e4f5ec7ee4747dbb20.jpeg" alt="logo" width="100%">
            </div>
            <div class="produto">
                <img src="https://img.assinaja.com/assets/tZ/099/img/600221_520x520.png" alt="logo" width="100%">
            </div>
            <div class="produto">
                <img src="https://m.media-amazon.com/images/I/61PlVEPZ7+L._UF1000,1000_QL80_.jpg" alt="logo" width="100%">
            </div>
        </div>
    </div>
    <div class="rodape" style="width: 100%;">
        <div class="logo-colorida" alt="logo" style="width: 100px; height: 70px;">
        </div>
        <p style="font-family: 'Kanit'; color: #4f4f4f; text-align: center; width: 50%; margin-left: 25%; 
        font-size: 12px; margin-top: -6%;">© 2025 BlueLock, Inc. BLUE LOCK: BlueLock e todos os logotipos
            relacionados são
            marcas comerciais, marcas de serviço e/ou marcas registradas do Blue Lock, Inc.</p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous"></script>
    <script>
        function toggleUserMenu() {
            var menu = document.getElementById('userMenu');
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        }

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.user-info')) {
                document.getElementById('userMenu').style.display = 'none';
            }
        });

        function sair() {
            window.location.href = 'sair.php';
        }
    </script>
</body>

</html>