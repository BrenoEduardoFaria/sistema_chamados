<?php
require_once("auth.php");
verificarLogin();
verificarNivelDeAcesso('admin');

require_once("conexao.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['chamado_id'], $_POST['tecnico_id'])) {
    $chamado_id = (int)$_POST['chamado_id'];
    $tecnico_id = (int)$_POST['tecnico_id'];

    $atribuido_para = ($tecnico_id === 0) ? NULL : $tecnico_id;

    $stmt = $conn->prepare("UPDATE chamados SET atribuido_para = ? WHERE id = ?");
    $stmt->bind_param("ii", $atribuido_para, $chamado_id);
    $stmt->execute();
    
    if ($atribuido_para !== NULL) {
        $stmt_status = $conn->prepare("UPDATE chamados SET status = 'Em andamento' WHERE id = ? AND status = 'Em aberto'");
        $stmt_status->bind_param("i", $chamado_id);
        $stmt_status->execute();
    }
}

header("Location: painel.php");
exit();
?>