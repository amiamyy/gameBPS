<?php
require_once '../config/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    } else {
        $stmt = $conn->prepare("SELECT user_id, username, password, role, full_name FROM users WHERE username = ? AND role = 'admin'");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['full_name'] = $user['full_name'];
                
                redirect('admin/dashboard.php');
            } else {
                $error = 'Password salah!';
            }
        } else {
            $error = 'Admin tidak ditemukan!';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - BPS Bangkalan</title>
    <link rel="stylesheet" href="../assets/css/auth.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div class="auth-left">
            <div class="auth-branding">
                <div class="logo-circle">🛡️</div>
                <h1>Admin<br><span>Dashboard</span></h1>
                <p>Panel kontrol untuk mengelola game edukasi BPS Bangkalan</p>
            </div>
            <div class="mascot-container">
                <div class="mascot">👨‍💼</div>
                <div class="bubble">Selamat datang, Admin! 🔐</div>
            </div>
        </div>
        
        <div class="auth-right">
            <div class="auth-form-container">
                <div class="back-link">
                    <a href="../index.php">← Kembali ke Beranda</a>
                </div>
                
                <h2>Login Admin</h2>
                <p class="subtitle">Masukkan kredensial admin Anda</p>
                
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        ⚠️ <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="auth-form">
                    <div class="form-group">
                        <label>Username Admin</label>
                        <input type="text" name="username" placeholder="Masukkan username admin" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Masukkan password" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        🔐 Login sebagai Admin
                    </button>
                </form>
                
                <div class="auth-footer">
                    <p style="color: #64748b; font-size: 0.9rem;">
                        <strong>Default Login:</strong><br>
                        Username: admin<br>
                        Password: password123
                    </p>
                    <!-- User login disabled; link removed -->
                </div>
            </div>
        </div>
    </div>
</body>
</html>
