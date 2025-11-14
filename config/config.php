<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bps_game_db');

// Konfigurasi Aplikasi
define('BASE_URL', 'http://localhost/game2/');
define('SITE_NAME', 'BPS Game Edukasi');

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Toggle user authentication (set false to disable user login/register)
define('USER_AUTH_ENABLED', false);

// Koneksi Database
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Koneksi database gagal: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

// Helper Functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin() {
    // If user authentication is enabled, require login as before.
    // If disabled, allow guest access (no redirect).
    if (USER_AUTH_ENABLED && !isLoggedIn()) {
        // Redirect to the configured login page when auth is enabled.
        // If pages/login.php is removed, this will safely point to the site root.
        header('Location: ' . BASE_URL);
        exit();
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ' . BASE_URL . 'index.php');
        exit();
    }
}

function redirect($url) {
    header('Location: ' . BASE_URL . $url);
    exit();
}

function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(htmlspecialchars(strip_tags(trim($data))));
}

function showAlert($message, $type = 'info') {
    $_SESSION['alert'] = ['message' => $message, 'type' => $type];
}

function displayAlert() {
    if (isset($_SESSION['alert'])) {
        $alert = $_SESSION['alert'];
        echo "<div class='alert alert-{$alert['type']} alert-dismissible'>
                <button type='button' class='close' data-dismiss='alert'>&times;</button>
                {$alert['message']}
              </div>";
        unset($_SESSION['alert']);
    }
}
?>
