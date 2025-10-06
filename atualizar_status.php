<?php
require_once("auth.php");
verificarLogin();
verificarNivelDeAcesso('admin');

require_once("conexao.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['status'], $_POST['csrf_token'])) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Erro de segurança: Token CSRF inválido.");
    }

    $chamado_id = (int)$_POST['id'];
    $status = $_POST['status'];
    $solucao = $_POST['solucao'] ?? NULL;

    $status_permitidos = ['Em aberto', 'Em andamento', 'Fechado'];

    if (in_array($status, $status_permitidos)) {
        if ($status === 'Fechado') {
            $stmt = $conn->prepare("UPDATE chamados SET status = ?, solucao = ? WHERE id = ?");
            $stmt->bind_param("ssi", $status, $solucao, $chamado_id);
        } else {
            $stmt = $conn->prepare("UPDATE chamados SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $status, $chamado_id);
        }
        $stmt->execute();
        $stmt->close();
    }
}
header("Location: painel.php");
exit();
?>