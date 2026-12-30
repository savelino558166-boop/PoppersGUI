<?php
require 'config.php';
if (isset($_SESSION['user'])) redirect('index.php');

$errors = [];
$email = '';
$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim(post('email')));
    $password = post('password');

    if ($email === '') {
        $errors['email'] = 'Enter your email.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email, like name@example.com.';
    }
    if ($password === '') $errors['password'] = 'Enter your password.';
    if (!valid_token()) $errors['form'] = 'Your session expired. Please try again.';

    if (!$errors) {
        $matches = array_filter(load_users(), fn($u) => $u['email'] === $email);
        $account = reset($matches);
        if ($account && password_verify($password, $account['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = $account['username'];
            $_SESSION['success'] = 'Login successful!';
            redirect('index.php');
        }
        $errors['form'] = 'Incorrect email or password.';
    }
}

page_top('Login');
?>
<h1>LOGIN</h1>
<?php if ($success): ?><p class="success" role="status"><?= e($success) ?></p><?php endif; ?>
<?php if (isset($errors['form'])): ?><p class="error" role="alert"><?= e($errors['form']) ?></p><?php endif; ?>
<form class="login-form" method="post" novalidate>
    <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
    <?php
    field('email', 'email', 'email', $errors, $email);
    field('password', 'password', 'password', $errors);
    ?>
    <button type="submit">ENTER</button>
</form>
<a href="register.php">Sign up</a>
<?php page_bottom(); ?>
