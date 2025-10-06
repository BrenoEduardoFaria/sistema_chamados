<?php
require_once("auth.php");
verificarLogin();

if (isset($_SESSION['senha_alterada']) && $_SESSION['senha_alterada'] == 1) {
    header("Location: inicio.php");
    exit();
}

require_once("conexao.php");
require_once("head.php"); // Usando o novo arquivo de cabeçalho

$mensagem = '';
$csrf_token = $_SESSION['csrf_token'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf_token, $_POST['csrf_token'])) {
        die("Erro de segurança: Token CSRF inválido.");
    }
    $nova_senha = $_POST['nova_senha'];
    $confirmar_senha = $_POST['confirmar_senha'];

    if (empty($nova_senha) || empty($confirmar_senha)) {
        $mensagem = "<p class='mensagem-erro'>Por favor, preencha ambos os campos.</p>";
    } elseif ($nova_senha !== $confirmar_senha) {
        $mensagem = "<p class='mensagem-erro'>As senhas não coincidem!</p>";
    } else {
        $nova_senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
        $usuario_id = $_SESSION['id'];
        $stmt = $conn->prepare("UPDATE usuarios SET senha = ?, senha_alterada = 1 WHERE id = ?");
        $stmt->bind_param("si", $nova_senha_hash, $usuario_id);

        if ($stmt->execute()) {
            $_SESSION['senha_alterada'] = 1;
            header("Location: painel.php");
            exit();
        } else {
            $mensagem = "<p class='mensagem-erro'>Erro ao alterar a senha.</p>";
        }
        $stmt->close();
    }
}
?>
<section class="formulario">
    <div class="aviso">
        <p><strong>Primeiro Acesso:</strong> Para sua segurança, é necessário que você cadastre uma nova senha.</p>
    </div>
    <h2 class="titulo-centralizado">Crie sua Nova Senha</h2>
    <?= $mensagem ?>
    <form action="alterar_senha.php" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
        <label for="nova_senha">Nova Senha:</label>
        <input type="password" id="nova_senha" name="nova_senha" required>
        <label for="confirmar_senha">Confirme a Nova Senha:</label>
        <input type="password" id="confirmar_senha" name="confirmar_senha" required>
        <button type="submit">Salvar Nova Senha</button>
    </form>
</section>