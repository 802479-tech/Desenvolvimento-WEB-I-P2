<?php include_once __DIR__ . '/partials/header.php'; ?>

<h2>Login</h2>

<?php if (isset($_GET['erro'])): ?>
    <?php if ($_GET['erro'] === '1'): ?>
        <p class="erro">E-mail ou senha inválidos.</p>
    <?php elseif ($_GET['erro'] === 'acesso'): ?>
        <p class="erro">Você precisa estar logado para acessar essa página.</p>
    <?php endif; ?>
<?php endif; ?>


<form method="POST" action="../controllers/authController.php?action=login">
    <label for="email">E-mail:</label><br>
    <input type="email" id="email" name="email" required><br><br>

    <label for="senha">Senha:</label><br>
    <input type="password" id="senha" name="senha" required><br><br>

    <button type="submit">Entrar</button>
</form>

<p>
    Não tem conta?
    <a href="register.php">Criar conta</a>
</p>

<?php include_once __DIR__ . '/partials/footer.php'; ?>