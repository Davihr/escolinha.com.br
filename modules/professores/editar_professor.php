<?php
require_once __DIR__ . "/../../config/conexao.php";
require_once __DIR__ . "/../../include/functions.php";
// Recebe o ID pela URL e converte para inteiro. 
$id_professor = (int)($_GET["id"] ?? 0);
// Se o formulário foi enviado, atualiza os dados. 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $cpf = trim($_POST["cpf"]);
    $curso = trim($_POST["curso"]);
    $login = trim($_POST["login"]);
    $senha = $_POST["senha"]; // Vazio = mantém a senha atual. 
    if (atualizar_professor($conexao, $id_professor, $nome, $cpf, $curso, $login, $senha)) {
        header("Location: listar_professores.php");
        exit;
    }
    echo "Não foi possível atualizar.";
}
// Busca os dados atuais para preencher o formulário. 
$resultado = buscar_professor($conexao, $id_professor);
$professor = mysqli_fetch_assoc($resultado);
if (!$professor) {
    die("Professor não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Aluno</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>

<body>
    <header>
        <h1 class="h1-geral">Editar professor</h1>
        <nav class="navegacao">
            <a class="link-listar" href="../../index.html">Início</a>
            <a class="link-listar" href="listar_professores.php">Ver lista</a>
            <a class="link-listar" href="gravar_professor.php">Cadastrar</a>
        </nav>
    </header>
    <main>
        <form class="form-gravar" method="POST">
            Nome: <input name="nome" value="<?= htmlspecialchars($professor["nome"]) ?>" required><br>
            CPF: <input name="cpf" value="<?= htmlspecialchars($professor["cpf"]) ?>" required><br>
            Curso: <input name="curso" value="<?= htmlspecialchars($professor["curso"]) ?>" required><br> Login: <input name="login" value="<?= htmlspecialchars($professor["login"]) ?>" required><br> Nova senha: <input type="password" name="senha"><br>
            <small>Deixe a senha vazia para manter a atual.</small><br>
            <button class="button" type="submit">Salvar alterações</button>
        </form>
    </main>
    <footer>
        <p>2026 DEV's Davhcruz & Zardi</p>
    </footer>
</body>

</html>