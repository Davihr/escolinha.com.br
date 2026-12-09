<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Aluno</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>

<body>
    <header>
        <h1 class="h1-geral">Cadastro de aluno</h1>
        <nav class="navegacao">
            <a class="link-listar" href="../../index.html">Início</a>
            <a class="link-listar" href="listar_alunos.php">Ver Lista</a>
        </nav>
    </header>
    <main>
        <form class="form-gravar" method="POST" enctype="multipart/form-data">
            <label>Nome</label> <input type="text" name="nome" required><br><br>
            <label>CPF</label> <input type="text" name="cpf" required><br><br>
            <label>Curso</label> <input type="text" name="curso" required><br><br>
            <label>Login</label> <input type="text" name="login" required><br><br>
            <label>Senha</label> <input type="password" name="senha" required><br><br>
            <label>Foto</label> <input class="input-foto" type="file" name="foto"
                accept="image/jpeg,image/png,image/webp" required><br><br>
            <button class="button" type="submit">Cadastrar Aluno</button>
        </form>
        <div class="texts-php">
            <?php
            // Inclui a conexão e as funções. 
            require_once __DIR__ . "/../../config/conexao.php";
            require_once __DIR__ . "/../../include/functions.php";
            // Verifica se o formulário foi enviado. 
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                // Recebe os dados enviados pelo formulário. 
                $nome = trim($_POST["nome"]);
                $cpf = trim($_POST["cpf"]);
                $curso = trim($_POST["curso"]);
                $login = trim($_POST["login"]);
                $senha = $_POST["senha"];
                // Chama a função que está em functions.php. 
                // A chamada original de cadastro permanece igual.
                if (gravar_aluno($conexao, $nome, $cpf, $curso, $login, $senha)) {
                    // Salva a imagem na pasta uploads.
                    $foto = enviar_foto($_FILES["foto"], __DIR__ . "/../../data/uploads");
                    if ($foto !== false) {
                        // Associa o nome do arquivo ao aluno cadastrado.
                        atualizar_foto_aluno($conexao, md5($cpf), $foto);
                        echo "<p>Aluno cadastrado com foto!</p>";
                    } else {
                        echo "<p>Aluno cadastrado, mas houve erro ao enviar a foto.</p>";
                    }
                } else {
                    echo "<p>Erro ao cadastrar aluno.</p>";
                }
            }
            ?>
        </div>
    </main>
    <footer>
        <p>2026. DEV's Davhcruz & Zardi</p>
    </footer>
</body>

</html>