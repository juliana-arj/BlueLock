<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Funcionários</title>
    <link rel="icon" href="imagens/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to top, #02030D, #0E0C47);
            background-repeat: no-repeat;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .navbar-custom {
            background-color: #121212;
            padding: 0.8rem 1rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            width: 100%;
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
            margin-top: 0;
            width: 55%;
        }

        .tinta {
            background-image: url("https://cdn.interago.com.br/img/png/w_0_q_8/300/mc/P%C3%A1ginas/01.%20Inicial//tinta-azul-background");
            background-repeat: no-repeat;
            background-size: contain;
            background-position: center;
            width: 45vw;
            height: 15vw;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .texto-tinta {
            color: #0A0934;
            font-size: 3vw;
            font-weight: 800;
            text-align: center;
            margin: 0;
            padding: 0;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        .status-box {
            transition: all 0.5s ease;
            background-color: #5497fbc8;
            color: white;
        }

        .client-card {
            background: rgba(0, 2, 29, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 10px;
            box-shadow: 0 8px 32px rgba(0, 4, 58, 0.3);
            border-left: 4px solid #0d6efd;
            transition: transform 0.3s ease;
            color: white;
        }

        .client-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .empty-state {
            padding: 3rem;
            text-align: center;
            background-color: #06407aff;
            border-radius: 8px;
        }

        @media (max-width: 1200px) {
            .content {
                width: 65%;
            }

            .tinta {
                width: 50vw;
                height: 17vw;
            }

            .texto-tinta {
                font-size: 3.2vw;
            }
        }

        @media (max-width: 992px) {
            .content {
                width: 75%;
            }

            .nav-links li {
                margin: 0 10px;
            }

            .nav-links a {
                padding: 8px 12px;
                font-size: 0.9rem;
            }

            .tinta {
                width: 55vw;
                height: 19vw;
            }

            .texto-tinta {
                font-size: 3.5vw;
            }
        }

        @media (max-width: 768px) {
            .content {
                width: 85%;
            }

            .nav-container {
                flex-direction: column;
                padding: 10px 0;
            }

            .nav-links {
                margin-top: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .nav-links li {
                margin: 5px;
            }

            .tinta {
                width: 55vw;
                height: 22vw;
                margin: 20px auto;
            }

            .texto-tinta {
                font-size: 3vw;
            }

            .client-card {
                padding: 15px;
            }

            .btn {
                padding: 8px 16px;
                font-size: 0.9rem;
                margin-bottom: 10px;
            }
        }

        @media (max-width: 576px) {
            .content {
                width: 95%;
                padding: 0 0.5rem;
            }

            .tinta {
                width: 60vw;
                height: 25vw;
            }

            .texto-tinta {
                font-size: 4vw;
            }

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
                width: 100%;
                left: 0;
                right: 0;
            }

            .client-card {
                padding: 12px;
                margin-bottom: 15px;
            }

            .empty-state {
                padding: 2rem;
            }

            .status-box {
                padding: 15px;
            }

            .status-box .d-flex {
                flex-direction: column;
                text-align: center;
            }

            .status-box .spinner-border {
                margin-bottom: 10px;
                margin-right: 0;
            }
        }

        @media (max-width: 400px) {
            .tinta {
                width: 60vw;
                height: 28vw;
            }

            .texto-tinta {
                font-size: 4vw;
            }

            .content {
                margin: 1rem auto;
            }

            .btn {
                width: 100%;
                margin-bottom: 10px;
            }

            .btn-group {
                flex-direction: column;
            }
        }
        .rodape {
            padding: 40px;
            text-align: center;
            align-items: center;
        }
    </style>
</head>

<body class="bg-light">
    <nav class="navbar-custom">
        <div class="nav-container">
            <div class="logo">
                <a href="menu.php">
                    <img src="imagens/logo.png" alt="logo" width="100vw">
                </a>
            </div>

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
                    <a href="inicio.php" class="sair-btn"><i class="fas fa-sign-out-alt"></i> SAIR</a>
                </li>
            </ul>
        </div>
    </nav>
    <div class="content" style="width: 55%;">
        <div class="tinta">
            <p class="texto-tinta">FUNCIONÁRIO</p>
        </div>
        <div id="statusBox" class="status-box alert alert-info d-none">
            <div class="d-flex align-items-center">
                <div class="spinner-border spinner-border-sm me-3" role="status">
                    <span class="visually-hidden">Carregando...</span>
                </div>
                <div>
                    <h5 class="alert-heading mb-1">Carregando dados de funcionario</h5>
                    <p class="mb-0">Os registros estão sendo recuperados do arquivo...</p>
                </div>
            </div>
        </div>

        <div id="clientData" class="mt-4">
            <?php
            $filename = "cadastros/funcionario.txt"; // caminho

            if (file_exists($filename)) { //ve se o arquivo existe
                $content = file_get_contents($filename);

                if (!empty($content)) {
                    echo '<script>document.getElementById("statusBox").classList.remove("d-none");</script>'; //mostra a div de carregamento

                    $lines = explode("\n", $content); //explode seria para dividir uma string em um array de strings usando o n/ como delimitador

                    echo '<div class="mb-4"><h4 style="color: white;">Funcionários Cadastrados:</h4>' . '</div>';

                    foreach ($lines as $index => $line) { //vai criar um card pra cada funcionario
                        if (!empty(trim($line))) {
                            echo '<div class="card client-card mb-3">';
                            echo '<div class="card-body">';
                            echo '<h5 class="card-title">Funcionário ' . ($index + 1) . '</h5>';
                            echo '<p class="card-text">' . nl2br(htmlspecialchars($line)) . '</p>';
                            echo '</div></div>';
                        }
                    }

                    echo '<script>setTimeout(function() { document.getElementById("statusBox").classList.add("d-none"); }, 1000);</script>'; // esconde a div de carregamento
                } else {
                    echo '<div class="empty-state">';
                    echo '<i class="bi bi-inbox" style="font-size: 3rem; color: #6c757d;"></i>';
                    echo '<h4 class="mt-3 text-secondary">Nenhum dado encontrado</h4>';
                    echo '<p class="">O arquivo de funcionario está vazio.</p>';
                    echo '</div>';
                }
            } else {
                echo '<div class="alert alert-primary">';
                echo '<h4 class="alert-heading">Cadastro não encontrado</h4>';
                echo '<hr>';
                echo '<p class="mb-0">Verifique se o Cadastro foi feito devidamente.</p>';
                echo '</div>';
            }
            ?>
        </div>

        <div class="mt-4 text-center">
            <a href="funcionario.php" class="btn btn-primary me-2">
                <i class="bi bi-arrow-left"></i> Voltar para Cadastro
            </a>
            <button onclick="location.reload()" class="btn btn-outline-light">
                <i class="bi bi-arrow-clockwise"></i> Atualizar
            </button>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <script>
        document.addEventListener('DOMContentLoaded', function() { // imitar uma tela de carregamento
            const statusBox = document.getElementById('statusBox');
            const clientData = document.getElementById('clientData');

            if (clientData.textContent.trim() !== '') {
                statusBox.classList.remove('d-none');

                setTimeout(function() {
                    statusBox.classList.add('d-none');
                }, 1500);
            }
        });
    </script>
</body>

</html>