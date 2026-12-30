<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && valid_token()) {
    unset($_SESSION['user']);
    session_regenerate_id(true);
    $_SESSION['success'] = 'You have logged out.';
}
redirect('index.php');
