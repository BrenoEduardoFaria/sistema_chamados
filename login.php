<?php
session_start();
require_once("conexao.php");
require_once("nav.php");

$mensagem_erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'];
    $senha = md5($_POST['senha']);

    $stmt = $conn->prepare("SELECT id, usuario, nivel, senha_alterada FROM usuarios WHERE usuario = ? AND senha = ?");
    $stmt->bind_param("ss", $usuario, $senha);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $dados = $resultado->fetch_assoc();
        $_SESSION['id'] = $dados['id'];
        $_SESSION['usuario'] = $dados['usuario'];
        $_SESSION['nivel'] = $dados['nivel'];
        $_SESSION['senha_alterada'] = $dados['senha_alterada'];

        if ($dados['senha_alterada'] == 0) {
            header("Location: alterar_senha.php");
        } else {
            header("Location: inicio.php");
        }
        exit();
    } else {
        $mensagem_erro = "Usuário ou senha inválidos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Chamados</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="caixa header-flex">
            <h1 class="titulo-central"><img src="logo_prefeitura.jfif" alt="Logo Prefeitura" class="logo-prefeitura"> Prefeitura de Uberaba - TI</h1>
            <?php printNav(null, null); // Menu para deslogado ?>
        </div>
    </header>
    <main>
        <section class="formulario">
            <h2 class="titulo-centralizado">Login do Sistema</h2>
            <?php if(!empty($mensagem_erro)): ?>
                <p style="color: red; text-align: center;"><?= $mensagem_erro ?></p>
            <?php endif; ?>
            <form action="login.php" method="post">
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