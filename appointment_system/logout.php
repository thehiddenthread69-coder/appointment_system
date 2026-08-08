<?php
require_once __DIR__ . '/config/session.php';

// Clear all user-related session data
unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email'], $_SESSION['user_pic']);

// If no admin session is active either, fully destroy the session
if (!isset($_SESSION['admin_id'])) {
    session_unset();
    session_destroy();
}

redirect('login.php');
