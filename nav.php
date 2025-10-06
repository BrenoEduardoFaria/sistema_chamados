<?php

function printNav($usuario, $nivel) {
    echo "
    <nav>
        <ul>
            <li><a href='inicio.php'>Início</a></li>";

    if (isset($usuario)) {
        echo "
            <li class='dropdown'>
                <a href='#'>Chamados</a>
                <ul class='submenu'>
                    <li><a href='chamado.php'>Criar Chamado</a></li>
                    <li><a href='painel.php'>Painel de Chamados</a></li>
                </ul>
            </li>";

        if ($nivel === 'admin') {
            echo "<li><a href='gerenciar_usuarios.php'>Gerenciar Usuários</a></li>";
        }
        
        echo "
            <li class='dropdown'>
                <a href='perfil.php'>Olá, " . htmlspecialchars($usuario) . "</a>
                <ul class='submenu'>
                    <li><a href='perfil.php'>Meu Perfil</a></li>
                    <li><a href='logout.php'>Logout</a></li>
                </ul>
            </li>";
    } else {
        echo "<li><a href='login.php'>Login</a></li>";
    }

    echo "
        </ul>
    </nav>
    ";
}

function printFooter() {
    echo "
    </main>
    <footer>
        <div class='footer-container'>
            <p>Departamento de Tecnologia em Saúde</p>
            <p>Av. Guilherme Ferreira, 1539 - Cidade Jardim, Uberaba - MG, 38022-200</p>
            <p>Ramal: 2216/2746 | Email: <a href='mailto:ti.saude@uberaba.mg.gov.br'>ti.saude@uberaba.mg.gov.br</a></p>
        </div>
    </footer>
</body>
</html>
";
}

?>