<header class="app-header">
    <a href="dashboard.php" class="app-logo">
        <span class="app-logo-mark">Q</span>
        <span class="app-logo-text">QuizTime IFSC</span>
    </a>
    <?php if (($pagina ?? '') === 'dashboard'): ?>
        <input type="search" id="input-busca" placeholder="Buscar quizzes..." aria-label="Buscar quizzes">
    <?php else: ?>
        <form action="dashboard.php" method="get" role="search" class="app-busca-form">
            <input type="search" name="busca" class="app-busca" placeholder="Buscar quizzes..." aria-label="Buscar quizzes">
        </form>
    <?php endif; ?>
    <div class="app-header-direita">
        <a href="ranking.php">Ranking geral</a>
        <span class="avatar-usuario" role="img" aria-label="<?= escapar($usuario['nome']) ?>"><?= escapar(iniciais($usuario['nome'])) ?></span>
        <button type="button" class="btn btn-outline" data-logout>Sair</button>
    </div>
</header>
<p id="mensagemLogout" role="alert"></p>
