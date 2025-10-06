<?php
session_start();
// Proteção da página: Apenas administradores podem acessar
if (!isset($_SESSION['usuario']) || $_SESSION['nivel'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require("conexao.php");
require("nav.php");

$mensagem = ''; // Variável para guardar mensagens de sucesso ou erro

// Processamento do formulário de registro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'];
    $senha = md5($_POST['senha']); // Criptografando a senha com MD5 como no seu login
    $nivel = $_POST['nivel'];

    // Validação básica
    if (!empty($usuario) && !empty($senha) && !empty($nivel)) {
        // Verifica se o usuário já existe
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 0) {
            // Insere o novo usuário no banco de dados
            $insert_stmt = $conn->prepare("INSERT INTO usuarios (usuario, senha, nivel) VALUES (?, ?, ?)");
            $insert_stmt->bind_param("sss", $usuario, $senha, $nivel);
            
            if ($insert_stmt->execute()) {
                $mensagem = "<p class='mensagem-sucesso'>Usuário '{$usuario}' registrado com sucesso!</p>";
            } else {
                $mensagem = "<p class='mensagem-erro'>Erro ao registrar o usuário.</p>";
            }
            $insert_stmt->close();
        } else {
            $mensagem = "<p class='mensagem-erro'>O usuário '{$usuario}' já existe.</p>";
        }
        $stmt->close();
    } else {
        $mensagem = "<p class='mensagem-erro'>Por favor, preencha todos os campos.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Registrar Novo Usuário</title>
    <link rel="stylesheet" href="style.css">
    <style>
    .mensagem-sucesso { color: green; text-align: center; font-weight: bold; }
    .mensagem-erro { color: red; text-align: center; font-weight: bold; }
    </style>
</head>
<body>
    <header>
        <div class="caixa header-flex">
            <h1 class="titulo-central">
                <img src="logo_prefeitura.jfif" alt="Logo Prefeitura" class="logo-prefeitura">
                Prefeitura de Uberaba - TI
            </h1>
            <?php printNav($_SESSION['usuario'], $_SESSION['nivel']); ?>
        </div>
    </header>

    <main>
        <section class="formulario">
            <h2 class="titulo-centralizado">Registrar Novo Usuário</h2>
            <?= $mensagem ?>
            <form action="registrar_usuario.php" method="post">
                <label for="usuario">Nome de Usuário:</label>
                <input type="text" id="usuario" name="usuario" required>

                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
                
                <label for="nivel">Nível de Acesso:</label>
                <select id="nivel" name="nivel" required>
                <option value="usuario">Usuário Comum</option>
                <option value="admin">Administrador</option>
                <option value="tecnico">Técnico</option> </select>
                </select>
                

                <button type="submit">Registrar Usuário</button>
            </form>
        </section>
    </main>
    <?php printFooter(); ?>
</body>
</html>