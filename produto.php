<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro de Produto</title>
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
            <p class="texto-tinta">PRODUTO</p>
        </div>
        <div class="glass-panel">
            <form id="formUnico" action="produto.php" method="POST" enctype="multipart/form-data"> 
                <div class="row mb-3 align-items-center">
                    <div class="col-12 col-md-2">
                        <label for="nome" class="col-form-label">Nome</label>
                    </div>
                    <div class="col-12 col-md-10">
                        <input name="nome" class="form-control" type="text" minlength="2" placeholder="Nome do produto" id="nome">
                    </div>
                </div> 
                <div class="row mb-3 align-items-center">
                    <div class="col-12 col-md-2">
                        <label for="codigo" class="col-form-label">Código</label>
                    </div>
                    <div class="col-12 col-md-10">
                        <input name="codigo" class="form-control" type="text" minlength="2" placeholder="Código do produto" id="codigo">
                    </div>
                </div> 
                <div class="row mb-3 align-items-center">
                    <div class="col-12 col-md-2">
                        <label for="descricao" class="col-form-label">Descrição</label>
                    </div>
                    <div class="col-12 col-md-10">
                        <input name="descricao" class="form-control" type="text" minlength="2" placeholder="Descrição do produto" id="descricao">
                    </div>
                </div> 
                <div class="row mb-3 align-items-center">
                    <div class="col-12 col-md-2">
                        <label for="categoria" class="col-form-label">Categoria</label>
                    </div>
                    <div class="col-12 col-md-4">
                        <input name="categoria" class="form-control" type="text" minlength="2" placeholder="Categoria" id="categoria">
                    </div>
                    <div class="col-12 col-md-2">
                        <label for="marca" class="col-form-label">Marca</label>
                    </div>
                    <div class="col-12 col-md-4">
                        <input name="marca" class="form-control" type="text" minlength="2" placeholder="Marca" id="marca">
                    </div>
                </div> 
                <div class="row mb-3 align-items-center">
                    <div class="col-12 col-md-2">
                        <label for="venda" class="col-form-label">Preço V.</label>
                    </div>
                    <div class="col-12 col-md-4">
                        <input name="venda" class="form-control" type="text" minlength="2" placeholder="R$ 0,00" id="venda">
                    </div>
                    <div class="col-12 col-md-2">
                        <label for="custo" class="col-form-label">Preço C.</label>
                    </div>
                    <div class="col-12 col-md-4">
                        <input name="custo" class="form-control" type="text" minlength="2" placeholder="R$ 0,00" id="custo">
                    </div>
                </div> 
                <div class="row mb-3 align-items-center">
                    <div class="col-12 col-md-2">
                        <label for="estoque" class="col-form-label">Q. Estoque</label>
                    </div>
                    <div class="col-12 col-md-4">
                        <input name="estoque" class="form-control" type="text" minlength="2" placeholder="Quantidade" id="estoque">
                    </div>
                    <div class="col-12 col-md-2">
                        <label for="cadastro" class="col-form-label">Data C.</label>
                    </div>
                    <div class="col-12 col-md-4">
                        <input name="cadastro" class="form-control" type="date" id="cadastro">
                    </div>
                </div> 
                <div class="row mb-3 align-items-center">
                    <div class="col-12 col-md-2">
                        <label for="tel" class="col-form-label">Telefone</label>
                    </div>
                    <div class="col-12 col-md-10">
                        <input name="tel" class="form-control" type="text" maxlength="14" placeholder="(00) 00000-0000" id="tel">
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
        $produto = array($_POST['nome'], $_POST['codigo'], $_POST['descricao'], $_POST['categoria'], $_POST['marca'], $_POST['venda'], $_POST['estoque'], $_POST['custo'], $_POST['cadastro'], $_POST['tel']);

        $conteudo = "Produto: ";

        for ($i = 0; $i < count($produto); $i++) {
            $conteudo .= $produto[$i] . ", ";
        }

        $conteudo .= "
";

        $caminho = "cadastros/produto.txt";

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
            $pasta_destino = 'img/produto/';
            if (!file_exists($pasta_destino)) {
                mkdir($pasta_destino, 0777, true);
            }

            // Gera um novo nome único para a imagem
            $extensao = pathinfo($nome_original, PATHINFO_EXTENSION);
            $novo_nome = 'produto_' . uniqid() . '.' . $extensao;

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
        const camposObrigatorios = ["nome", "codigo", "descricao", "categoria", "marca", "venda", "estoque", "custo", "cadastro", "tel"]; // o nome dos ids dos inputs

        camposObrigatorios.forEach((campoId) => { //falando para pegar cada um dos elementos da array esse nome ficando no campoId
            const campo = document.getElementById(campoId); // usou a var com o nome do array para facilitar a chamada do input, ai nao é necessario chamar cada um com seu nome

            campo.addEventListener("input", () => { //evento de clicar no input
                if (campo.value.trim() !== "") { // se nao estiver vazio apos o usuario clicar , ali o .value é para pegar só o valor e o .trim() remove espaços em branco
                    campo.classList.remove("is-invalid"); // deixa a borda normal
                }
            });
        });

        const codigo = document.getElementById('codigo');
        const venda = document.getElementById('venda');
        const custo = document.getElementById('custo');
        const estoque = document.getElementById('estoque');
        const tel = document.getElementById('tel');

        function somenteNumeros(event) {
            event.target.value = event.target.value.replace(/\D/g, '');
        }
        codigo.addEventListener('input', somenteNumeros);
        venda.addEventListener('input', somenteNumeros);
        custo.addEventListener('input', somenteNumeros);
        estoque.addEventListener('input', somenteNumeros);
        tel.addEventListener('input', somenteNumeros);

        form.addEventListener("submit", function(e) { // evento que é ativado no input apos o envio do formulario
            let formularioValido = true; // VARIAVEL AUXILIADORA 

            camposObrigatorios.forEach((campoId) => { // vai percorrer todos os objetos do array e garantir que cada um tenha sua vez, os nomes sao atribuidos ao campoId
                const campo = document.getElementById(campoId); // usando o nome que na vdd é um id dos inputs para chama-los e atribui-los a uma variavel
                if (campo.value.trim() === "") { // se for vazio
                    campo.classList.add("is-invalid"); // deixa a borda vermelha
                    formularioValido = false; // deixa a variavel auxiliadora como false
                }
            });

            if (!formularioValido) { // verifica se o formulario é valido por meio da var auxiliadora, se ela for false
                e.preventDefault(); // nao envie o formulario
                mostrarModalErro("Por favor, preencha todos os campos obrigatórios.");
            }

        });

        document.getElementById('limpar').addEventListener('click', function() { // evento de click no botao de limpar
            const form = document.getElementById('formUnico'); // pegando o forms
            form.reset(); // resetando o forms

            form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid')); // removendo tbm aquele negocio de invalido do bootstrap
        });
    </script>
</body>

</html>