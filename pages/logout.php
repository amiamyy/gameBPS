<?php
session_start();

// Cek apakah user adalah admin
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

// Destroy session
session_destroy();

// Redirect berdasarkan role
if ($is_admin) {
    // Admin logout -> ke landing page (beranda game)
    header('Location: ../index.php');
} else {
    // User logout -> ke landing page
    header('Location: ../index.php');
}
exit();
?>
