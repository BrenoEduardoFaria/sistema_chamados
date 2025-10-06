<?php
// --- GERENCIADOR DE AUTENTICAÇÃO E SESSÃO ---
session_start();

/**
 * Verifica se o usuário está logado. Se não estiver, redireciona para o login.
 */
function verificarLogin() {
    if (!isset($_SESSION['id'])) {
        header("Location: login.php");
        exit();
    }
}

/**
 * Verifica se o usuário precisa alterar a senha inicial.
 */
function verificarPrimeiroAcesso() {
    if (basename($_SERVER['PHP_SELF']) === 'alterar_senha.php') {
        return; // A própria página de alterar senha não precisa desta verificação.
    }

    if (isset($_SESSION['senha_alterada']) && $_SESSION['senha_alterada'] == 0) {
        header("Location: alterar_senha.php");
        exit();
    }
}

/**
 * Verifica se o usuário tem um nível de acesso específico (ex: 'admin').
 * @param string $nivelRequerido O nível de permissão necessário ('admin', 'tecnico', etc.)
 */
function verificarNivelDeAcesso($nivelRequerido) {
    if (!isset($_SESSION['nivel']) || $_SESSION['nivel'] !== $nivelRequerido) {
        header("Location: inicio.php"); // Redireciona para a página inicial se não tiver permissão.
        exit();
    }
}
?>