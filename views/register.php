<?php include_once __DIR__ . '/partials/header.php'; ?>

<h2>Criar Conta</h2>

<?php if (isset($_GET['erro'])): ?>
    <p class="erro"><?= htmlspecialchars($_GET['erro']) ?></p>
<?php endif; ?>

<form method="POST" action="../controllers/authController.php?action=register">

    <label for="nome">Nome completo:</label><br>
    <input type="text" id="nome" name="nome" required><br><br>

    <label for="email">E-mail:</label><br>
    <input type="email" id="email" name="email" required><br><br>

    <label for="senha">Senha:</label><br>
    <input type="password" id="senha" name="senha" required><br><br>

    <button type="submit">Registrar</button>
    <a class="cancelar botao" href="login.php">Cancelar</a>
</form>

<?php include_once __DIR__ . '/partials/footer.php'; ?>