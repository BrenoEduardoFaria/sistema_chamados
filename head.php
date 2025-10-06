<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once("nav.php");

// Proteção contra CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Chamados - Prefeitura de Uberaba</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="caixa header-flex">
            <h1 class="titulo-central">
                <img src="logo_prefeitura.jfif" alt="Logo Prefeitura" class="logo-prefeitura">
                Prefeitura de Uberaba - TI
            </h1>
            <?php printNav($_SESSION['usuario'] ?? null, $_SESSION['nivel'] ?? null); ?>
        </div>
    </header>
    <main>