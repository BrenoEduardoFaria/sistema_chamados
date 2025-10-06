<?php
require_once("auth.php");
verificarLogin();
verificarPrimeiroAcesso();

require_once("conexao.php");
require_once("nav.php");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Chamados - TI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="caixa header-flex">
            <h1 class="titulo-central">
                <img src="logo_prefeitura.jfif" alt="Logo Prefeitura de Uberaba" class="logo-prefeitura">
                Prefeitura de Uberaba - TI
            </h1>
            <?php printNav($_SESSION['usuario'], $_SESSION['nivel']); ?>
        </div>
    </header>

    <main>
        <section class="contato">
            <h2 class="titulo-centralizado">Bem-vindo ao Sistema de Chamados da TI</h2>
            <p style="text-align: center;">Utilize o menu acima para registrar ou acompanhar seus chamados.</p>
        </section>
        <section class="contato">
            <h2 class="titulo-centralizado">Recados</h2>
            <p style="text-align: center;">Aqui serão dados os recados, informações sobre atualizações, etc...</p>
        </section>
    </main>
    
    <?php printFooter(); ?>
</body>
</html>