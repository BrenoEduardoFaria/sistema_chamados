<?php
require_once("auth.php");
verificarLogin();
verificarNivelDeAcesso('admin');
verificarPrimeiroAcesso();

require_once("conexao.php");
require_once("nav.php");

$mensagem = '';

// Processamento de Ações (Alterar Nível / Excluir)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['alterar_nivel'])) {
        $id = (int)$_POST['usuario_id'];
        $novo_nivel = $_POST['novo_nivel'];
        if ($id !== (int)$_SESSION['id']) {
            $stmt = $conn->prepare("UPDATE usuarios SET nivel = ? WHERE id = ?");
            $stmt->bind_param("si", $novo_nivel, $id);
            if ($stmt->execute()) {
                $mensagem = "<p class='mensagem-sucesso'>Nível do usuário alterado com sucesso!</p>";
            } else {
                $mensagem = "<p class='mensagem-erro'>Erro ao alterar o nível.</p>";
            }
        } else {
            $mensagem = "<p class='mensagem-erro'>Você não pode alterar seu próprio nível.</p>";
        }
    } elseif (isset($_POST['excluir_usuario'])) {
        $id = (int)$_POST['usuario_id'];
        if ($id !== (int)$_SESSION['id']) {
            $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
            if ($stmt->execute()) {
                $mensagem = "<p class='mensagem-sucesso'>Usuário excluído com sucesso!</p>";
            } else {
                $mensagem = "<p class='mensagem-erro'>Erro ao excluir o usuário.</p>";
            }
        } else {
            $mensagem = "<p class='mensagem-erro'>Você não pode excluir a si mesmo.</p>";
        }
    }
}

// Obtenção dos usuários para a tabela
$sql = "SELECT id, usuario, nivel, senha_alterada FROM usuarios";
$resultado = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Usuários</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .tabela-usuarios {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .tabela-usuarios th,
        .tabela-usuarios td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: left;
        }
        .tabela-usuarios th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .tabela-usuarios tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .tabela-usuarios form {
            display: inline-block;
            margin-right: 5px;
        }
        .tabela-usuarios button {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }
        .tabela-usuarios button[name="alterar_nivel"] {
            background-color: #007bff;
        }
        .tabela-usuarios button[name="excluir_usuario"] {
            background-color: #dc3545;
        }
    </style>
</head>
<body>
    <header>
        <div class="caixa header-flex">
            <h1 class="titulo-central"><img src="logo_prefeitura.jfif" alt="Logo Prefeitura" class="logo-prefeitura">Prefeitura de Uberaba - TI</h1>
            <?php printNav($_SESSION['usuario'], $_SESSION['nivel']); ?>
        </div>
    </header>

    <main>
        <h2 class="titulo-centralizado">Gerenciar Usuários</h2>
        <?= $mensagem ?>
        <table class="tabela-usuarios">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuário</th>
                    <th>Nível</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['id']) ?></td>
                        <td><?= htmlspecialchars($user['usuario']) ?></td>
                        <td><?= htmlspecialchars($user['nivel']) ?></td>
                        <td>
                            <form method="post" action="gerenciar_usuarios.php">
                                <input type="hidden" name="usuario_id" value="<?= $user['id'] ?>">
                                
                                <select name="novo_nivel">
                                    <option value="usuario" <?= $user['nivel'] === 'usuario' ? 'selected' : '' ?>>Usuário</option>
                                    <option value="tecnico" <?= $user['nivel'] === 'tecnico' ? 'selected' : '' ?>>Técnico</option>
                                    <option value="admin" <?= $user['nivel'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                </select>
                                <button type="submit" name="alterar_nivel" <?= ($user['id'] == $_SESSION['id']) ? 'disabled' : '' ?>>Alterar Nível</button>
                            </form>
                            
                            <form method="post" action="gerenciar_usuarios.php" onsubmit="return confirm('Atenção: Esta ação é irreversível.\\nDeseja mesmo excluir este usuário?');">
                                <input type="hidden" name="usuario_id" value="<?= $user['id'] ?>">
                                <button type="submit" name="excluir_usuario" <?= ($user['id'] == $_SESSION['id']) ? 'disabled' : '' ?>>Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>

    <?php printFooter(); ?>
</body>
</html>