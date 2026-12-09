<?php
require_once __DIR__ . "/../../config/conexao.php";
require_once __DIR__ . "/../../include/functions.php";
// Chama a função que consulta os alunos. 
// Nova consulta: traz os alunos e o campo foto.
$resultado = listar_alunos_com_foto($conexao);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Alunos</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>

<body>
    <header>
        <h1 class="h1-geral">Alunos cadastrados</h1>
        <nav class="navegacao">
            <a class="link-listar" href="../../index.html">Início</a>
            <a class="link-listar" href="gravar_aluno.php">Cadastrar</a>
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
                <?php while ($aluno = mysqli_fetch_assoc($resultado)) { ?>
                    <tr>
                        <td>
                            <?php if (!empty($aluno["foto"])) { ?>
                                <img src="../../data/uploads/<?= htmlspecialchars($aluno["foto"]) ?>"
                                    width="70" height="70" style="object-fit:cover;"
                                    alt="Foto do aluno">
                            <?php } else { ?>
                                Sem foto
                            <?php } ?>
                        </td>
                        <td><?= $aluno["id_aluno"] ?></td>
                        <td><?= htmlspecialchars($aluno["nome"]) ?></td>
                        <td><?= htmlspecialchars($aluno["cpf"]) ?></td>
                        <td><?= htmlspecialchars($aluno["curso"]) ?></td>
                        <td><?= htmlspecialchars($aluno["login"]) ?></td>
                        <td><a class="link-td" href="editar_aluno.php?id=<?= $aluno["id_aluno"] ?>">Editar</a></td>
                        <td><a class="link-td" href="excluir_aluno.php?id=<?= $aluno["id_aluno"] ?>"
                                onclick="return confirm('Deseja excluir este aluno?')">
                                Excluir
                            </a>
                        </td>
                    </tr>
                    <div>
                    </div>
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