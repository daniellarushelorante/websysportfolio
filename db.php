<?php
// Database connection + shared helpers. Edit the credentials below if needed.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// -------------------------------------------------------------------
// Pick the block that matches the server you are running.
// Only one block may be active at a time.
// -------------------------------------------------------------------

// --- XAMPP / WAMP / Laragon (active) ---
$DB_HOST = 'sql306.infinityfree.com';
$DB_USER = 'if0_43668316';
$DB_PASS = 'f73bKwWkDfJGlt';
$DB_NAME = 'if0_43668316_portfolio';
$DB_PORT = null;     // null means "use the default port"

// --- MAMP on Mac: comment out the five lines above, uncomment these five ---
// $DB_HOST = '127.0.0.1';
// $DB_USER = 'root';
// $DB_PASS = 'root';     // MAMP's MySQL password is 'root', not blank
// $DB_NAME = 'portfolio_db';
// $DB_PORT = 8889;       // MAMP's MySQL port on Mac

// --- MAMP on Windows: same as above but with $DB_PORT = 3306; ---

// --- InfinityFree / shared hosting: comment out the others, uncomment these ---
// Copy all four values from Control Panel > MySQL Databases. Do NOT use 'localhost':
// InfinityFree keeps MySQL on a separate server, so localhost always fails there.
// $DB_HOST = 'sql123.infinityfree.com';   // the EXACT hostname shown in your panel
// $DB_USER = 'if0_12345678';              // your account username
// $DB_PASS = 'your client area password';
// $DB_NAME = 'if0_12345678_portfolio';    // the full assigned name, prefix included
// $DB_PORT = null;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = $DB_PORT
        ? new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT)
        : new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (Exception $e) {
    http_response_code(500);
    exit('Database connection failed. Import database.sql, then check the settings block in includes/db.php '
       . '(on MAMP the password is "root" and the port is 8889).');
}

// Escape output
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

// Flash messages
function flash(string $type, string $msg): void { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; }
function get_flash(): ?array { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }

// Access control
function require_login(): void {
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

// CSRF token (used for POST forms and GET delete links)
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_ok(?string $t): bool { return is_string($t) && hash_equals($_SESSION['csrf'] ?? '', $t); }

function back(string $page, string $type, string $msg): void {
    flash($type, $msg);
    header("Location: $page");
    exit;
}
