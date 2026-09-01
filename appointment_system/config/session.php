<?php
/**
 * Session bootstrap + auth guard helper functions.
 * Include this at the top of any protected page.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Redirect helper */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/** Require a logged-in user; otherwise send to login */
function require_user_login() {
    if (!isset($_SESSION['user_id'])) {
        redirect(base_url('login.php'));
    }
}

/** Require a logged-in admin; otherwise send to admin login */
function require_admin_login() {
    if (!isset($_SESSION['admin_id'])) {
        redirect(base_url('admin/admin_login.php'));
    }
}

/** Simple flash message helpers (session-based, one-time display) */
function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash() {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Returns a path relative to the project root, so links work
 * regardless of which folder (user/, admin/) a page lives in.
 */
function base_url($path = '') {
    return get_root_prefix() . $path;
}

function get_root_prefix() {
    $script = $_SERVER['SCRIPT_NAME'];
    if (strpos($script, '/user/') !== false || strpos($script, '/admin/') !== false) {
        return '../';
    }
    return '';
}

/**
 * Send automated email notification helper (simulated SMTP or mail dispatch).
 */
function send_email_notification($toEmail, $subject, $messageBody) {
    // In production, integrate PHPMailer / Twilio / SendGrid here.
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: ApptTrack Notifications <no-reply@appttrack.local>" . "\r\n";
    @mail($toEmail, $subject, $messageBody, $headers);
}

/** Generate a unique, human-friendly appointment code like APT-2026-0001 */
function generate_appointment_code($conn) {
    $year = date('Y');
    $prefix = "APT-$year-";
    $result = $conn->query("SELECT appointment_code FROM appointments WHERE appointment_code LIKE '{$prefix}%' ORDER BY id DESC LIMIT 1");
    $next = 1;
    if ($result && $row = $result->fetch_assoc()) {
        $lastNum = (int) substr($row['appointment_code'], -4);
        $next = $lastNum + 1;
    }
    return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
}
