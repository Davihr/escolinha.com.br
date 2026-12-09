<?php
require_once __DIR__ . "/../../config/conexao.php";
require_once __DIR__ . "/../../include/functions.php";
// Solicita a lista de professores ao arquivo de funções. 
// Nova consulta: traz os professores e o campo foto.
$resultado = listar_professores_com_foto($conexao);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Professores</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>

<body>
    <header>
        <h1 class="h1-geral">Prof. Cadastrados</h1>
        <nav class="navegacao">
            <a class="link-listar" href="../../index.html">Início</a>
            <a class="link-listar" href="gravar_professor.php">Cadastrar</a>
        </nav>
    </header>
    <main>
        <div class="table-listar">
    <table class="table">
        <tr>
            <th>Foto</th>
            <th>ID</th>
            <th>Nome</th>
            <th>CPF (MD5)</th>
            <th>Curso</th>
            <th>Login</th>
            <th>Editar</th>
            <th>Excluir</th>
        </tr>
        <?php while ($professor = mysqli_fetch_assoc($resultado)) { ?>
            <tr>
                <td>
                    <?php if (!empty($professor["foto"])) { ?>
                        <img src="../../data/uploads/<?= htmlspecialchars($professor["foto"]) ?>"
                            width="70" height="70" style="object-fit:cover;"
                            alt="Foto do professor">
                    <?php } else { ?>
                        Sem foto
                    <?php } ?>
                </td>
                <td><?= $professor["id_professor"] ?></td>
                <td><?= htmlspecialchars($professor["nome"]) ?></td>
                <td><?= htmlspecialchars($professor["cpf"]) ?></td>
                <td><?= htmlspecialchars($professor["curso"]) ?></td>
                <td><?= htmlspecialchars($professor["login"]) ?></td>
                <td>
                    <a class="link-td" href="editar_professor.php?id=<?= $professor["id_professor"] ?>">Editar</a>
                </td>
                <td>
                    <a class="link-td" href="excluir_professor.php?id=<?= $professor["id_professor"] ?>"
                        onclick="return confirm('Deseja excluir este professor?')">
                        Excluir
                    </a>
                </td>
            </tr>
        <?php } ?>
    </table>
    </div>
    </main>
    <footer>
        <p>2026 DEV's Davhcruz & Zardi</p>
    </footer>
</body>

</html>