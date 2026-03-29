<?php
require_once __DIR__ . '/db.php';

// Load all settings from DB into a handy array
$stmt = $pdo->query("SELECT setting_key, setting_val FROM settings");
$config = [];
while ($row = $stmt->fetch()) {
    $config[$row['setting_key']] = $row['setting_val'];
}

// Helpers
function setting(string $key, string $default = ''): string {
    global $config;
    return htmlspecialchars($config[$key] ?? $default);
}

function wa_link(string $message = ''): string {
    global $config;
    $num = preg_replace('/\D/', '', $config['whatsapp'] ?? '');
    $text = $message ? '?text=' . rawurlencode($message) : '';
    return "https://wa.me/{$num}{$text}";
}

function mail_link(string $subject = '', string $body = ''): string {
    global $config;
    $mail = $config['email'] ?? '';
    $q = http_build_query(array_filter(['subject' => $subject, 'body' => $body]));
    return "mailto:{$mail}" . ($q ? "?{$q}" : '');
}

// Upload directory (relative to project root)
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', 'uploads/');
define('BASE_URL',   '');  // Set to '/furniture-system' if running in a subfolder
