<?php
// Shared setup: session, user storage and helper functions.
session_start();

// The first line stops anyone from reading the accounts in a browser.
const USERS_FILE = __DIR__ . '/data/users.php';
const GUARD = "<?php exit; ?>\n";

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function post($key) {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}

function valid_token() {
    return hash_equals($_SESSION['token'], post('token'));
}

function load_users() {
    if (!is_file(USERS_FILE)) return [];
    return json_decode(substr(file_get_contents(USERS_FILE), strlen(GUARD)), true) ?: [];
}

function save_users($users) {
    return file_put_contents(USERS_FILE, GUARD . json_encode($users, JSON_PRETTY_PRINT), LOCK_EX) !== false;
}

function redirect($page) {
    header("Location: $page");
    exit;
}

function page_top($title) { ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Poppers</title>
    <link href="https://fonts.googleapis.com/css2?family=Coiny&family=Francois+One&display=swap" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<main class="card">
<?php }

function page_bottom() { ?>
</main>
</body>
</html>
<?php }

// Prints one input with its error message underneath.
function field($name, $label, $type, $errors, $value = '') {
    $bad = isset($errors[$name]); ?>
    <div class="field">
        <input type="<?= $type ?>" name="<?= $name ?>" placeholder="<?= $label ?>" aria-label="<?= $label ?>"
               value="<?= e($value) ?>" <?= $bad ? 'class="invalid" aria-invalid="true"' : '' ?>>
        <?php if ($bad): ?><p class="error"><?= e($errors[$name]) ?></p><?php endif; ?>
    </div>
<?php }
