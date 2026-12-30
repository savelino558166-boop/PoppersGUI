<?php
require 'config.php';
if (isset($_SESSION['user'])) redirect('index.php');

$errors = [];
$username = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(post('username'));
    $email = strtolower(trim(post('email')));
    $password = post('password');
    $confirm = post('confirm');
    $users = load_users();

    if ($username === '') {
        $errors['username'] = 'Username is required.';
    } elseif (!preg_match('/^[A-Za-z0-9_]{3,20}$/D', $username)) {
        $errors['username'] = 'Use 3-20 letters, numbers or underscores.';
    } elseif (isset($users[strtolower($username)])) {
        $errors['username'] = 'That username is taken.';
    }

    if ($email === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email, like name@example.com.';
    } elseif (in_array($email, array_column($users, 'email'), true)) {
        $errors['email'] = 'That email is already registered.';
    }

    if ($password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($password) < 8 || strlen($password) > 72
        || !preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password)
        || !preg_match('/[0-9]/', $password)) {
        $errors['password'] = 'Use 8-72 characters with uppercase, lowercase and a number.';
    }

    if ($confirm === '') {
        $errors['confirm'] = 'Please confirm your password.';
    } elseif ($confirm !== $password) {
        $errors['confirm'] = 'Passwords do not match.';
    }

    if (!valid_token()) $errors['form'] = 'Your session expired. Please try again.';

    if (!$errors) {
        $users[strtolower($username)] = [
            'username' => $username,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];
        if (save_users($users)) {
            $_SESSION['success'] = 'Account created! You can now log in.';
            redirect('login.php');
        }
        $errors['form'] = 'Could not save. Check that the data folder is writable.';
    }
}

page_top('Sign up');
?>
<h1>SIGN UP</h1>
<?php if (isset($errors['form'])): ?><p class="error" role="alert"><?= e($errors['form']) ?></p><?php endif; ?>
<form class="register-form" method="post" novalidate>
    <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
    <?php
    field('username', 'username', 'text', $errors, $username);
    field('email', 'email', 'email', $errors, $email);
    field('password', 'password', 'password', $errors);
    field('confirm', 'confirm password', 'password', $errors);
    ?>
    <button type="submit">ENTER</button>
</form>
<a href="login.php">Back to login</a>
<?php page_bottom(); ?>
