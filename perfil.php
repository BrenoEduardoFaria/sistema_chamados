<?php
require_once("auth.php");
verificarLogin();
verificarPrimeiroAcesso();

require_once("conexao.php");
require_once("head.php");

$mensagem = '';
$csrf_token = $_SESSION['csrf_token'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf_token, $_POST['csrf_token'])) {
        die("Erro de segurança: Token CSRF inválido.");
    }
    $senha_atual = $_POST['senha_atual'];
    $nova_senha = $_POST['nova_senha'];
    $confirmar_senha = $_POST['confirmar_senha'];
    $usuario_id = $_SESSION['id'];

    $stmt = $conn->prepare("SELECT senha FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $dados_usuario = $resultado->fetch_assoc();

    if (!password_verify($senha_atual, $dados_usuario['senha'])) {
        $mensagem = "<p class='mensagem-erro'>A senha atual está incorreta.</p>";
    } elseif ($nova_senha !== $confirmar_senha) {
        $mensagem = "<p class='mensagem-erro'>As novas senhas não coincidem.</p>";
    } else {
        $nova_senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
        $stmt_update = $conn->prepare("UPDATE usuarios SET senha = ?, senha_alterada = 1 WHERE id = ?");
        $stmt_update->bind_param("si", $nova_senha_hash, $usuario_id);
        
        if ($stmt_update->execute()) {
            $mensagem = "<p class='mensagem-sucesso'>Senha alterada com sucesso!</p>";
        } else {
            $mensagem = "<p class='mensagem-erro'>Erro ao alterar a senha. Tente novamente.</p>";
        }
        $stmt_update->close();
    }
    $stmt->close();
}
?>

<section class="formulario">
    <h2 class="titulo-centralizado">Meu Perfil</h2>
    <?= $mensagem ?>
    <form action="perfil.php" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
        <h3>Alterar Senha</h3>
        <label for="senha_atual">Senha Atual:</label>
        <input type="password" id="senha_atual" name="senha_atual" required>
        <label for="nova_senha">Nova Senha:</label>
        <input type="password" id="nova_senha" name="nova_senha" required>
        <label for="confirmar_senha">Confirme a Nova Senha:</label>
        <input type="password" id="confirmar_senha" name="confirmar_senha" required>
        <button type="submit">Alterar Senha</button>
    </form>
</section>
<?php printFooter(); ?>