<?php
require_once __DIR__ . '/includes/helpers.php';
if (session_status() !== PHP_SESSION_NONE) {
    $_SESSION = [];
    session_destroy();
}
redirect('login.php');
