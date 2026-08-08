<?php
require_once __DIR__ . '/../config/session.php';

unset($_SESSION['admin_id'], $_SESSION['admin_name']);

if (!isset($_SESSION['user_id'])) {
    session_unset();
    session_destroy();
}

redirect('admin_login.php');
