<?php
session_start();
// Verifica se está logado e se é admin
if (!isset($_SESSION['usuario']) || $_SESSION['nivel'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require("conexao.php");
require("nav.php");
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Registro de usuário</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <div class="caixa header-flex">
            <h1 class="titulo-central">
                <img src="logo_prefeitura.jfif" alt="Logo Prefeitura de Uberaba" class="logo-prefeitura">
                Prefeitura de Uberaba - TI
            </h1>

            <?php
                printNav($_SESSION['usuario'], $_SESSION['nivel']);;
            ?>
        </div>
    </header>

    <main>
        <section class="formulario">
            <h2 class="titulo-centralizado">Login do Sistema</h2>
            <form action="#" method="post">
                <label for="usuario">Usuário:</label>
                <input type="text" id="usuario" name="usuario" required>

                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>

                <button type="submit">Entrar</button>
            </form>
        </section>
    </main>
    <?php printFooter(); ?>
</body>

</html>