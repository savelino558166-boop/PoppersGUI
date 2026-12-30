<?php
require 'config.php';
$user = $_SESSION['user'] ?? null;
$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);
page_top('Welcome');
?>
<div class="welcome">
    <?php if ($success): ?><p class="success" role="status"><?= e($success) ?></p><?php endif; ?>
    <h1>WELCOME TO<br>POPPERS</h1>
    <?php if ($user): ?>
        <p>Signed in as <?= e($user) ?></p>
        <form method="post" action="logout.php">
            <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
            <button type="submit">LOG OUT</button>
        </form>
    <?php else: ?>
        <a class="button" href="login.php">LOGIN</a>
        <a href="register.php">Sign up</a>
    <?php endif; ?>
</div>
<?php page_bottom(); ?>
