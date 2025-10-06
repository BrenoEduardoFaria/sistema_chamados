<?php
require_once("auth.php");
verificarLogin();
verificarPrimeiroAcesso();

require_once("conexao.php");
require_once("nav.php");

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $setor = trim($_POST['setor']);
    $tipo = trim($_POST['tipo']);
    $descricao = trim($_POST['descricao']);
    $usuario = $_SESSION['usuario'];

    if (!empty($setor) && !empty($tipo) && !empty($descricao)) {
        $stmt = $conn->prepare("INSERT INTO chamados (setor, tipo, descricao, usuario) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $setor, $tipo, $descricao, $usuario);

        if ($stmt->execute()) {
            $mensagem = "<p class='mensagem-sucesso'>Chamado registrado com sucesso!</p>";
        } else {
            $mensagem = "<p class='mensagem-erro'>Erro ao registrar o chamado.</p>";
        }
        $stmt->close();
    } else {
        $mensagem = "<p class='mensagem-erro'>Preencha todos os campos.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Criar Novo Chamado</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="caixa header-flex">
            <h1 class="titulo-central"><img src="logo_prefeitura.jfif" alt="Logo Prefeitura" class="logo-prefeitura">Prefeitura de Uberaba - TI</h1>
            <?php printNav($_SESSION['usuario'], $_SESSION['nivel']); ?>
        </div>
    </header>
    <main>
        <section class="formulario">
            <h2 class="titulo-centralizado">Novo Chamado</h2>
            <?= $mensagem ?>
            <form action="chamado.php" method="post">
                <label for="setor">Setor:</label>
                <input type="text" id="setor" name="setor" required>

                <label for="tipo">Tipo de Chamado:</label>
                <select id="tipo" name="tipo" required>
                    <option value="" disabled selected>-- Selecione uma opção --</option>
                    <optgroup label="Solicitações">
                        <option value="Mouse">Mouse</option>
                        <option value="Teclado">Teclado</option>
                        <option value="Toner">Toner</option>
                        <option value="Monitor">Monitor</option>
                        <option value="Computador Novo">Computador Novo</option>
                    </optgroup>
                    <optgroup label="Defeitos">
                        <option value="Problema de Login">Problema de Login</option>
                        <option value="Problema de Rede">Problema de Rede</option>
                        <option value="Defeito no Monitor">Defeito no Monitor</option>
                        <option value="Defeito no Computador">Defeito no Computador</option>
                        <option value="Defeito na Impressora">Defeito na Impressora</option>
                        <option value="Defeito no Telefone">Defeito no Telefone</option>
                    </optgroup>
                </select>

                <label for="descricao">Descrição Detalhada:</label>
                <textarea id="descricao" name="descricao" rows="6" required></textarea>

                <button type="submit">Registrar Chamado</button>
            </form>
        </section>
    </main>
    <?php printFooter(); ?>
</body>
</html>