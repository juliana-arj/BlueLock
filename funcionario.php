<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro de Funcionário</title>
    <link rel="icon" href="imagens/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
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
            text-align: center;
            margin-top: 0;
            width: 55%;
        }

        .tinta {
            background-image: url("https://cdn.interago.com.br/img/png/w_0_q_8/300/mc/P%C3%A1ginas/01.%20Inicial//tinta-azul-background");
            background-repeat: no-repeat;
            background-size: contain;
            background-position: center;
            width: 35vw;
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
 
        .glass-panel {
            background: rgba(0, 2, 29, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 30px;
            margin-top: 15px;
            box-shadow: 0 8px 32px rgba(0, 4, 58, 0.3);
        }
 
        .glass-panel .col-form-label {
            color: white;
            font-weight: 500;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }

        .botoes {
            background: #005ca7ff;
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            padding: 10px 40px;
            transition: all 0.3s ease;
        }

        .botoes:hover {
            background: #0069FA;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .botaoCep {
            background: #005ca7ff;
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            padding: 10px 20px;
            transition: all 0.3s ease;
        }

        .botaoCep:hover {
            background: #0069FA;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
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
 
        @media (max-width: 768px) {
            .glass-panel {
                padding: 20px 15px;
            }

            .row.mb-3 {
                margin-bottom: 1rem !important;
            }

            .col-form-label {
                margin-bottom: 5px;
                font-weight: 600;
            }
 
            .col-12 {
                padding-left: 5px;
                padding-right: 5px;
            }
 
            .glass-panel .col-form-label {
                font-size: 14px;
            }
 
            .botaoCep {
                margin-top: 8px;
            }
        }

        @media (max-width: 576px) {
            .content {
                width: 95% !important;
                padding: 0 5px;
            }

            .tinta {
                width: 90%;
                height: 20vw;
            }

            .texto-tinta {
                font-size: 5vw;
            }
 
            .botoes {
                padding: 10px 20px;
                font-size: 14px;
            }
        }
 
        @media (max-width: 768px) {
            .form-select {
                font-size: 14px;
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

            .tinta {
                width: 90%;
                height: 25vw;
            }

            .texto-tinta {
                font-size: 5vw;
            }

            .content {
                width: 95%;
            }

            .glass-panel {
                padding: 15px;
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
        <div class="glass-panel">
            <form id="formUnico" action="funcionario.php" method="POST" enctype="multipart/form-data"> 
                <div class="row mb-3 align-items-center">
                    <div class="col-12 col-md-2">
                        <label for="nome" class="col-form-label">Nome</label>
                    </div>
                    <div class="col-12 col-md-10">
                        <input name="nome" class="form-control" type="text" minlength="2" placeholder="Nome completo" id="nome">
                    </div>
                </div> 
                <div class="row mb-3 align-items-center">
                    <div class="col-12 col-md-2">
                        <label for="cpf" class="col-form-label">CPF</label>
                    </div>
                    <div class="col-12 col-md-10">
                        <input name="cpf" class="form-control" type="text" maxlength="11" minlength="11" placeholder="000.000.000-00" id="cpf">
                    </div>
                </div> 
                <div class="row mb-3 align-items-center">
                    <div class="col-12 col-md-2">
                        <label for="rg" class="col-form-label">RG</label>
                    </div>
                    <div class="col-12 col-md-10">
                        <input name="rg" class="form-control" type="text" maxlength="8" minlength="7" placeholder="Número do RG" id="rg">
                    </div>
                </div> 
                <div class="row mb-3 align-items-center">
                    <div class="col-12 col-md-2">
                        <label for="sexo" class="col-form-label">Sexo</label>
                    </div>
                    <div class="col-12 col-md-4">
                        <select name="sexo" id="sexo" class="form-select">
                            <option selected disabled>Selecione o sexo</option>
                            <option value="masculino">Masculino</option>
                            <option value="feminino">Feminino</option>
                            <option value="outro">Outro</option>
                            <option value="naoDizer">Prefiro não dizer</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-2">
                        <label for="nascimento" class="col-form-label">Nascimento</label>
                    </div>
                    <div class="col-12 col-md-4">
                        <input name="nascimento" class="form-control" type="date" id="nascimento">
                    </div>
                </div> 
                <div class="row mb-3 align-items-center">
                    <div class="col-12 col-md-2">
                        <label for="cargo" class="col-form-label">Cargo</label>
                    </div>
                    <div class="col-12 col-md-4">
                        <input name="cargo" class="form-control" type="text" placeholder="Cargo do funcionário" id="cargo">
                    </div>
                    <div class="col-12 col-md-2">
                        <label for="estadoCivil" class="col-form-label">Estado C.</label>
                    </div>
                    <div class="col-12 col-md-4">
                        <select name="estadoCivil" id="estadoCivil" class="form-select">
                            <option selected disabled>Selecione</option>
                            <option value="solteiro">Solteiro</option>
                            <option value="casado">Casado</option>
                            <option value="divorciado">Divorciado</option>
                            <option value="viuvo">Viúvo</option>
                        </select>
                    </div>
                </div> 
                <div class="row mb-3 align-items-center">
                    <div class="col-12 col-md-2">
                        <label for="tel" class="col-form-label">Telefone</label>
                    </div>
                    <div class="col-12 col-md-4">
                        <input name="tel" class="form-control" type="text" maxlength="14" placeholder="(00) 00000-0000" id="tel">
                    </div>
                    <div class="col-12 col-md-2">
                        <label for="departamento" class="col-form-label">Depart.</label>
                    </div>
                    <div class="col-12 col-md-4">
                        <input name="departamento" class="form-control" type="text" placeholder="Departamento" id="departamento">
                    </div>
                </div> 
                <div class="row mb-3 align-items-center">
                    <div class="col-12 col-md-2">
                        <label for="email" class="col-form-label">Email</label>
                    </div>
                    <div class="col-12 col-md-10">
                        <input name="email" class="form-control" type="email" placeholder="email@exemplo.com" id="email">
                    </div>
                </div> 
                <div class="row mb-3 align-items-center">
                    <div class="col-12 col-md-2">
                        <label for="cep" class="col-form-label">CEP</label>
                    </div>
                    <div class="col-12 col-md-8">
                        <input name="cep" class="form-control" type="text" maxlength="8" placeholder="00000-000" id="cep">
                    </div>
                    <div class="col-12 col-md-2 mt-2 mt-md-0">
                        <button type="button" onclick="buscarCEP()" class="btn btn-primary botaoCep w-100">Buscar</button>
                    </div>
                </div> 
                <div class="row mb-3 align-items-center">
                    <div class="col-12 col-md-2">
                        <label for="rua" class="col-form-label">Rua</label>
                    </div>
                    <div class="col-12 col-md-7">
                        <input name="rua" class="form-control" type="text" placeholder="Nome da rua" id="rua">
                    </div>
                    <div class="col-12 col-md-1">
                        <label for="ne" class="col-form-label">Nº</label>
                    </div>
                    <div class="col-12 col-md-2">
                        <input name="ne" class="form-control" type="text" placeholder="Número" id="ne">
                    </div>
                </div> 
                <div class="row mb-3 align-items-center">
                    <div class="col-12 col-md-2">
                        <label for="bairro" class="col-form-label">Bairro</label>
                    </div>
                    <div class="col-12 col-md-4">
                        <input name="bairro" class="form-control" type="text" placeholder="Nome do bairro" id="bairro">
                    </div>
                    <div class="col-12 col-md-1">
                        <label for="cidade" class="col-form-label">Cid.</label>
                    </div>
                    <div class="col-12 col-md-2">
                        <input name="cidade" class="form-control" type="text" placeholder="Cidade" id="cidade">
                    </div>
                    <div class="col-12 col-md-1">
                        <label for="uf" class="col-form-label">UF</label>
                    </div>
                    <div class="col-12 col-md-2">
                        <select name="uf" id="uf" class="form-select">
                            <option selected disabled>UF</option>
                            <option value="AC">AC</option>
                            <option value="AL">AL</option>
                            <option value="AP">AP</option>
                            <option value="AM">AM</option>
                            <option value="BA">BA</option>
                            <option value="CE">CE</option>
                            <option value="DF">DF</option>
                            <option value="ES">ES</option>
                            <option value="GO">GO</option>
                            <option value="MA">MA</option>
                            <option value="MT">MT</option>
                            <option value="MS">MS</option>
                            <option value="MG">MG</option>
                            <option value="PA">PA</option>
                            <option value="PB">PB</option>
                            <option value="PR">PR</option>
                            <option value="PE">PE</option>
                            <option value="PI">PI</option>
                            <option value="RJ">RJ</option>
                            <option value="RN">RN</option>
                            <option value="RS">RS</option>
                            <option value="RO">RO</option>
                            <option value="RR">RR</option>
                            <option value="SC">SC</option>
                            <option value="SP">SP</option>
                            <option value="SE">SE</option>
                            <option value="TO">TO</option>
                        </select>
                    </div>
                </div> 
                <div class="row mb-3">
                    <div class="col-12 col-md-2">
                        <label for="formFile" name="tmp_name" class="form-label" style="color: white; font-weight: 500;">Perfil</label>
                    </div>
                    <div class="col-12 col-md-10">
                        <input class="form-control" id="foto" name="foto" type="file" id="formFile" accept="image/*">
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-12 col-md-4 mb-2">
                        <button type="submit" class="btn btn-outline-primary botoes w-100">Cadastrar</button>
                    </div>
                    <div class="col-12 col-md-4 mb-2">
                        <button type="button" id="limpar" class="btn btn-outline-primary botoes w-100">Limpar</button>
                    </div>
                    <div class="col-12 col-md-4 mb-2">
                        <a class="btn btn-outline-primary botoes w-100" href="menu.php" role="button">Voltar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="loginErrorModal" tabindex="-1" aria-labelledby="loginErrorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginErrorModalLabel"><i class="bi bi-exclamation-triangle-fill me-2"></i>Aviso</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="modal-icon">
                        <i class="bi bi-x-circle-fill"></i>
                    </div>
                    <p style="color: black;">Erro! Certifique-se de que preencheu tudo corretamente.</p>
                    <p class="text-muted">Agradecemos pela compreensão!</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-modal" data-bs-dismiss="modal">Entendi</button>
                </div>
            </div>
        </div>
    </div>
    <?php
    if (!empty($_POST)) {
        $funcionario = array($_POST['nome'], $_POST['cpf'], $_POST['rg'], $_POST['sexo'], $_POST['nascimento'], $_POST['cargo'], $_POST['estadoCivil'], $_POST['tel'], $_POST['departamento'], $_POST['email'], $_POST['cep'], $_POST['rua'], $_POST['ne'], $_POST['bairro'], $_POST['cidade'], $_POST['uf']);

        $conteudo = "Funcionário: ";

        for ($i = 0; $i < count($funcionario); $i++) {
            $conteudo .= $funcionario[$i] . ", ";
        }

        $conteudo .= "
";

        $caminho = "cadastros/funcionario.txt";

        if (file_put_contents($caminho, $conteudo, FILE_APPEND)) {
            echo "<script> alert('Cadastro feito com sucesso!');</script>";
        } else {
            echo "<script> alert('Erro ao cadastrar!');</script>";
        }

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {

            $arquivo_tmp = $_FILES['foto']['tmp_name'];
            $nome_original = $_FILES['foto']['name'];
            $tamanho = $_FILES['foto']['size'];
            $tipo = mime_content_type($arquivo_tmp);

            // Define tamanho máximo em bytes (1 MB = 1 * 1024 * 1024)
            $tamanho_maximo = 1 * 1024 * 1024;

            // Tipos permitidos
            $tipos_permitidos = ['image/jpeg', 'image/png', 'image/webp'];

            // Verifica o tamanho
            if ($tamanho > $tamanho_maximo) {
                echo "<script>alert('Erro: A imagem ultrapassa o limite de 2 MB.');</script>";
                exit;
            }

            // Verifica o tipo do arquivo
            if (!in_array($tipo, $tipos_permitidos)) {
                echo "<script>alert('Erro: Apenas imagens JPEG, PNG ou WEBP são permitidas.');</script>";
                exit;
            }

            // Cria a pasta de destino se não existir
            $pasta_destino = 'img/funcionario/';
            if (!file_exists($pasta_destino)) {
                mkdir($pasta_destino, 0777, true);
            }

            // Gera um novo nome único para a imagem
            $extensao = pathinfo($nome_original, PATHINFO_EXTENSION);
            $novo_nome = 'funcionario_' . uniqid() . '.' . $extensao;

            $destino = $pasta_destino . $novo_nome;

            // Move o arquivo
            if (move_uploaded_file($arquivo_tmp, $destino)) {
                echo "<script>alert('{$mensagem}\\nImagem salva com sucesso como: {$novo_nome}');</script>";
            } else {
                echo "<script>alert('Erro ao salvar a imagem.');</script>";
            }
        } else {
            echo "<script>alert('{$mensagem}\\nNenhuma imagem foi enviada.');</script>";
        }
    }
    ?>
    <div class="rodape" style="width: 100%;">
        <div class="logo-colorida" alt="logo" style="width: 100px; height: 70px;">
        </div>
        <p style="font-family: 'Kanit'; color: #4f4f4f; text-align: center; width: 50%; margin-left: 25%; 
        font-size: 12px; margin-top: -6%;">© 2025 BlueLock, Inc. BLUE LOCK: BlueLock e todos os logotipos
            relacionados são
            marcas comerciais, marcas de serviço e/ou marcas registradas do Blue Lock, Inc.</p>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script>
        let modalInstance = null;

        function limparOverlays() { // limpa os modais da tela
            const backdrops = document.querySelectorAll('.modal-backdrop'); // remove os backdrops de modal, no caso aquela coisa escura atras
            backdrops.forEach(backdrop => {
                backdrop.parentNode.removeChild(backdrop);
            });

            document.body.classList.remove('modal-open'); //faz o modal sumir tirando a classe dele
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        }

        function mostrarModalErro(mensagem) { // modal de erro
            limparOverlays();

            if (mensagem) { // coloca mensagem no modal se houver
                const modalBody = document.querySelector('#loginErrorModal .modal-body p');
                if (modalBody) {
                    modalBody.textContent = mensagem;
                }
            }

            // Mostra o modal
            const myModal = new bootstrap.Modal(document.getElementById('loginErrorModal'));
            myModal.show();
        }

        const form = document.querySelector("form"); //pegando o forms
        const camposObrigatorios = ["nome", "cpf", "rg", "tel", "email", "nascimento", "cargo", "departamento", "cep", "rua", "ne", "bairro", "cidade"]; // o nome dos ids dos inputs
        const sexo = document.getElementById("sexo"); // está pegando o valor do select do sexo pq eu nn estava conseguindo misturar ele com os inputs
        const estadoCivil = document.getElementById("estadoCivil");
        const uf = document.getElementById("uf"); // está pegando o valor do select do uf pq eu nn estava conseguindo misturar ele com os inputs

        [uf, sexo, estadoCivil].forEach(select => {
            select.addEventListener("change", () => {
                if (select.value !== "" && select.value !== "UF" && select.value !== "Selecione o sexo" && select.value !== "Selecione") {
                    select.classList.remove("is-invalid");
                }
            });
        });

        camposObrigatorios.forEach((campoId) => { //falando para pegar cada um dos elementos da array esse nome ficando no campoId
            const campo = document.getElementById(campoId); // usou a var com o nome do array para facilitar a chamada do input, ai nao é necessario chamar cada um com seu nome

            campo.addEventListener("input", () => { //evento de clicar no input
                if (campo.value.trim() !== "") { // se nao estiver vazio apos o usuario clicar , ali o .value é para pegar só o valor e o .trim() remove espaços em branco
                    campo.classList.remove("is-invalid"); // deixa a borda normal
                }
            });
        });

        form.addEventListener("submit", function(e) { // evento que é ativado no input apos o envio do formulario
            let formularioValido = true; // VARIAVEL AUXILIADORA 

            camposObrigatorios.forEach((campoId) => { // vai percorrer todos os objetos do array e garantir que cada um tenha sua vez, os nomes sao atribuidos ao campoId
                const campo = document.getElementById(campoId); // usando o nome que na vdd é um id dos inputs para chama-los e atribui-los a uma variavel
                if (campo.value.trim() === "") { // se for vazio
                    campo.classList.add("is-invalid"); // deixa a borda vermelha
                    formularioValido = false; // deixa a variavel auxiliadora como false
                }
            });

            if (!uf.value || uf.value === "UF") { // esse é um separado só pro UF pq ele é um select e nn tava funcionando
                uf.classList.add("is-invalid"); //mesma coisa das coisas acima
                formularioValido = false;
            }

            if (!sexo.value || sexo.value === "Selecione o sexo") { // esse é um separado só pro sexo pq ele é um select e nn tava funcionando
                sexo.classList.add("is-invalid");
                formularioValido = false;
            }
            if (!estadoCivil.value || estadoCivil.value === "Selecione") {
                estadoCivil.classList.add("is-invalid"); //mesma coisa das coisas acima
                formularioValido = false;
            }
            if (!formularioValido) { // verifica se o formulario é valido por meio da var auxiliadora, se ela for false
                e.preventDefault(); // nao envie o formulario
                mostrarModalErro("Por favor, preencha todos os campos obrigatórios.");
            }

        });

        function buscarCEP() { //chama a função pelo botao
            const cep = document.getElementById('cep').value.replace(/\D/g, ''); //pega o valor do input

            if (cep.length !== 8) { //verifica se o cep tem 8 digitos
                mostrarModalErro('CEP inválido! O CEP deve conter 8 dígitos.');
                return;
            }

            const url = "https://viacep.com.br/ws/" + cep + "/json/"; // adicionando o cep a url

            fetch(url) // o fetch esta pedindo as informações do cep com o web service
                .then(response => response.json()) //espera a resposta do servidor e converte pra objeto do js
                .then(dados => { // se os dados nn forem encontrados ou derem erro ira imprimir uma mensagem
                    if (dados.erro) {
                        mostrarModalErro('CEP não encontrado. Verifique o número digitado.');
                        return;
                    }

                    document.getElementById('rua').value = dados.logradouro; //colocando as informações nos inputs
                    document.getElementById('bairro').value = dados.bairro;
                    document.getElementById('cidade').value = dados.localidade;
                    const ufSelect = document.getElementById('uf');
                    ufSelect.value = dados.uf;
                    ufSelect.dispatchEvent(new Event('change'));
                })
                .catch(error => {
                    console.error('Erro ao buscar CEP:', error);
                    mostrarModalErro('Erro ao buscar CEP. Tente novamente.');
                });
        }

        function validarCPF(cpf) {
            cpf = cpf.replace(/[^\d]+/g, ''); // tira oq nn é numero
            if (cpf.length !== 11) return false; // diferentye de 11 é falso
            if (/^(\d)\1{10}$/.test(cpf)) return false; // compara se o numero se repetiu 10 vezes, no caso o cpf com todos os numeros iguais

            let soma = 0;
            for (let i = 0; i < 9; i++) { //conta do cpf
                soma += parseInt(cpf.charAt(i)) * (10 - i); // esse chartAt vai pegar o caractere no campo designado entre as aspas, no caso esta o (i) que ira mudar seu numero, quando ele for 1 ira pegar o 1 digito e por ai vai
            }
            let resto = (soma * 10) % 11;
            if (resto === 10) resto = 0;
            if (resto !== parseInt(cpf.charAt(9))) return false;

            soma = 0;
            for (let i = 0; i < 10; i++) {
                soma += parseInt(cpf.charAt(i)) * (11 - i);
            }
            resto = (soma * 10) % 11;
            if (resto === 10) resto = 0;
            if (resto !== parseInt(cpf.charAt(10))) return false;

            return true;
        }

        const cpf = document.getElementById('cpf');
        const rg = document.getElementById('rg');
        const cep = document.getElementById('cep');
        const tel = document.getElementById('tel');

        function somenteNumeros(event) {
            event.target.value = event.target.value.replace(/\D/g, '');
        }
        cpf.addEventListener('input', somenteNumeros);
        rg.addEventListener('input', somenteNumeros);
        cep.addEventListener('input', somenteNumeros);
        tel.addEventListener('input', somenteNumeros);

        document.getElementById('formUnico').addEventListener('submit', function(event) { // ativado depois de enviar
            const cpfInput = document.getElementById('cpf').value;
            if (!validarCPF(cpfInput)) { // se o valor da autenticação for falso vai mandar uma mensagem
                event.preventDefault(); // impede o envio do formulário
                mostrarModalErro('CPF inválido! Por favor, corrija.');
            }
        });

        document.getElementById('limpar').addEventListener('click', function() { // evento de click no botao de limpar
            const form = document.getElementById('formUnico'); // pegando o forms
            form.reset(); // resetando o forms

            form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid')); // removendo tbm aquele negocio de invalido do bootstrap
        });
        document.addEventListener('DOMContentLoaded', function() {
            limparOverlays();
        });
    </script>
</body>

</html>