<?php
require_once("auth.php");
verificarLogin();
verificarPrimeiroAcesso();

require_once("conexao.php");
require_once("head.php"); // Usando o novo arquivo de cabeçalho

function obterTecnicos($conn) {
    $tecnicos = [];
    $sql = "SELECT id, usuario FROM usuarios WHERE LOWER(nivel) = 'tecnico' ORDER BY usuario ASC";
    $resultado = $conn->query($sql);
    if ($resultado) {
        while ($row = $resultado->fetch_assoc()) {
            $tecnicos[] = $row;
        }
    }
    return $tecnicos;
}

function obterChamados($conn, $status, $nivel_usuario, $nome_usuario, $id_usuario) {
    $sql = "SELECT c.id, c.setor, c.tipo, c.descricao, c.usuario, c.data_criacao, c.status, c.atribuido_para, u.usuario as tecnico_nome 
            FROM chamados c 
            LEFT JOIN usuarios u ON c.atribuido_para = u.id 
            WHERE c.status = ?";
    
    $params = [$status]; 
    $types = "s";

    if ($nivel_usuario === 'usuario') {
        $sql .= " AND c.usuario = ?";
        $types .= "s";
        $params[] = $nome_usuario;
    } elseif ($nivel_usuario === 'tecnico') {
        $sql .= " AND c.atribuido_para = ?";
        $types .= "i";
        $params[] = $id_usuario;
    }

    $sql .= " ORDER BY c.data_criacao DESC";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        // Trata o erro na preparação da query
        return false;
    }
    
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    return $resultado;
}

$tecnicos = obterTecnicos($conn);
$status_chamados = ['Em aberto', 'Em andamento', 'Fechado'];
$chamados_por_status = [];

foreach ($status_chamados as $status) {
    $chamados_por_status[$status] = obterChamados($conn, $status, $_SESSION['nivel'], $_SESSION['usuario'], $_SESSION['id']);
}

$csrf_token = $_SESSION['csrf_token'];
?>
<div class="painel">
    <h2 class="titulo-centralizado">Painel de Chamados</h2>
    <div class="painel-colunas">
        <?php foreach ($status_chamados as $status): ?>
            <div class="coluna">
                <h3><?= htmlspecialchars($status) ?></h3>
                <ul>
                    <?php if ($chamados_por_status[$status] && $chamados_por_status[$status]->num_rows > 0): ?>
                        <?php while ($chamado = $chamados_por_status[$status]->fetch_assoc()): ?>
                            <li>
                                <h4>Chamado #<?= htmlspecialchars($chamado['id']) ?></h4>
                                <p><strong>Usuário:</strong> <?= htmlspecialchars($chamado['usuario']) ?></p>
                                <p><strong>Setor:</strong> <?= htmlspecialchars($chamado['setor']) ?></p>
                                <p><strong>Tipo:</strong> <?= htmlspecialchars($chamado['tipo']) ?></p>
                                <p><strong>Data:</strong> <?= date('d/m/Y H:i', strtotime($chamado['data_criacao'])) ?></p>
                                <p><strong>Descrição:</strong> <?= htmlspecialchars($chamado['descricao']) ?></p>
                                <p><strong>Atribuído a:</strong> 
                                    <?= $chamado['tecnico_nome'] ? htmlspecialchars($chamado['tecnico_nome']) : 'Ninguém' ?>
                                </p>
                                <?php if ($chamado['status'] === 'Fechado' && !empty($chamado['solucao'])): ?>
                                    <div class="solucao-box">
                                        <strong>Solução:</strong> <?= htmlspecialchars($chamado['solucao']) ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($_SESSION['nivel'] === 'admin'): ?>
                                    <form action="atribuir_chamado.php" method="POST" class="form-atribuir">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                        <input type="hidden" name="chamado_id" value="<?= $chamado['id'] ?>">
                                        <select name="tecnico_id">
                                            <option value="0">-- Desatribuir --</option>
                                            <?php foreach ($tecnicos as $tecnico): ?>
                                                <option value="<?= htmlspecialchars($tecnico['id']) ?>" 
                                                        <?= ($chamado['atribuido_para'] == $tecnico['id']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($tecnico['usuario']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit">Atribuir</button>
                                    </form>

                                    <form action="atualizar_status.php" method="POST" class="form-status">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                        <input type="hidden" name="id" value="<?= $chamado['id'] ?>">
                                        <select name="status" onchange="this.nextElementSibling.style.display = this.value === 'Fechado' ? 'block' : 'none'">
                                            <option value="Em aberto" <?= $chamado['status'] == 'Em aberto' ? 'selected' : '' ?>>Em Aberto</option>
                                            <option value="Em andamento" <?= $chamado['status'] == 'Em andamento' ? 'selected' : '' ?>>Em Andamento</option>
                                            <option value="Fechado" <?= $chamado['status'] == 'Fechado' ? 'selected' : '' ?>>Fechado</option>
                                        </select>
                                        <textarea name="solucao" placeholder="Descreva a solução..." style="display:<?= ($chamado['status'] === 'Fechado') ? 'block' : 'none' ?>; margin-top: 5px;"><?= htmlspecialchars($chamado['solucao']) ?></textarea>
                                        <button type="submit">Alterar</button>
                                    </form>
                                <?php endif; ?>
                            </li>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <li>Nenhum chamado nesta categoria.</li>
                    <?php endif; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php printFooter(); ?>