<?php
require_once '../config/config.php';
// Profile requires an authenticated user. If authentication is disabled or user not logged in,
// redirect back to home with a notice.
if (!isLoggedIn()) {
    // If user auth is globally disabled, inform and redirect
    header('Refresh: 3; URL=../index.php');
    echo "<p style='padding:40px;text-align:center;'>Halaman profil hanya tersedia untuk pengguna terdaftar. Mengarahkan ke beranda...</p>";
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user info
$user_query = "SELECT * FROM users WHERE user_id = ?";
$stmt = $conn->prepare($user_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Get user scores
$scores_query = "SELECT s.*, g.game_name, l.level_name 
                 FROM scores s
                 JOIN games g ON s.game_id = g.game_id
                 JOIN levels l ON s.level_id = l.level_id
                 WHERE s.user_id = ?
                 ORDER BY s.played_at DESC
                 LIMIT 20";
$stmt = $conn->prepare($scores_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$scores = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get total stats
$stats = $conn->query("SELECT 
    COUNT(DISTINCT game_id) as total_games,
    SUM(score) as total_score,
    COUNT(*) as total_plays,
    MAX(score) as highest_score
FROM scores WHERE user_id = $user_id")->fetch_assoc();

// Get achievements
$achievements = $conn->query("SELECT * FROM achievements WHERE user_id = $user_id ORDER BY earned_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - BPS Bangkalan Game Edukasi</title>
    <link rel="stylesheet" href="../assets/css/games.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        .profile-header { background: white; padding: 40px; border-radius: 25px; margin-bottom: 30px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .profile-avatar { width: 120px; height: 120px; background: linear-gradient(135deg, #dc2626 0%, #ea580c 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 4rem; margin: 0 auto 20px; box-shadow: 0 10px 30px rgba(220,38,38,0.3); }
        .profile-name { font-size: 2rem; font-weight: 700; color: var(--dark); margin-bottom: 10px; }
        .profile-email { color: #64748b; font-size: 1.1rem; }
        .stats-grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .history-section, .achievements-section { background: white; padding: 30px; border-radius: 25px; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .history-section h2, .achievements-section h2 { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        table th { background: #f8fafc; padding: 15px; text-align: left; font-weight: 600; border-bottom: 2px solid #e2e8f0; }
        table td { padding: 15px; border-bottom: 1px solid #e2e8f0; }
        .achievement-card { background: #f8fafc; padding: 20px; border-radius: 15px; margin-bottom: 15px; border-left: 5px solid #dc2626; }
        .achievement-card h4 { color: var(--dark); margin-bottom: 5px; }
        .achievement-card p { color: #64748b; font-size: 0.9rem; }
        .achievement-card small { color: #94a3b8; }
    </style>
</head>
<body>
    <div class="animated-bg">
        <div class="bg-circle"></div>
        <div class="bg-circle"></div>
        <div class="bg-circle"></div>
    </div>

    <nav class="navbar">
        <div class="navbar-container">
            <a href="../index.php" class="navbar-brand" style="text-decoration: none; color: inherit;">
                <div class="logo-icon">🏝️</div>
                <span>BPS Bangkalan</span>
            </a>
            <div class="navbar-menu">
                <a href="games.php" class="nav-item">🎮 Game</a>
                <a href="leaderboard.php" class="nav-item">🏆 Leaderboard</a>
                <a href="profile.php" class="nav-item active">👤 Profile</a>
                <a href="logout.php" class="nav-item logout">🚪 Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-avatar">👤</div>
            <h1 class="profile-name"><?php echo htmlspecialchars($user['full_name']); ?></h1>
            <p class="profile-email">📧 <?php echo htmlspecialchars($user['email']); ?></p>
            <p class="profile-email">@<?php echo htmlspecialchars($user['username']); ?></p>
            <p style="color: #94a3b8; margin-top: 10px;">Bergabung sejak <?php echo date('d F Y', strtotime($user['created_at'])); ?></p>
        </div>

        <!-- Statistics -->
        <div class="stats-grid-4">
            <div class="stat-card">
                <div class="stat-icon">🎮</div>
                <div class="stat-info">
                    <div class="stat-value"><?php echo $stats['total_games'] ?? 0; ?></div>
                    <div class="stat-label">Game Dimainkan</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-info">
                    <div class="stat-value"><?php echo number_format($stats['total_score'] ?? 0); ?></div>
                    <div class="stat-label">Total Skor</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🎯</div>
                <div class="stat-info">
                    <div class="stat-value"><?php echo $stats['total_plays'] ?? 0; ?></div>
                    <div class="stat-label">Total Permainan</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🏆</div>
                <div class="stat-info">
                    <div class="stat-value"><?php echo $stats['highest_score'] ?? 0; ?></div>
                    <div class="stat-label">Skor Tertinggi</div>
                </div>
            </div>
        </div>

        <!-- Score History -->
        <div class="history-section">
            <h2>📜 Riwayat Permainan</h2>
            <?php if (count($scores) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Game</th>
                        <th>Level</th>
                        <th>Skor</th>
                        <th>Waktu</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($scores as $score): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($score['game_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($score['level_name']); ?></td>
                        <td><strong><?php echo $score['score']; ?></strong> poin</td>
                        <td><?php echo $score['time_taken']; ?> detik</td>
                        <td><?php echo date('d/m/Y H:i', strtotime($score['played_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p style="text-align: center; color: #64748b; padding: 40px;">Belum ada riwayat permainan. Ayo mulai bermain! 🎮</p>
            <?php endif; ?>
        </div>

        <!-- Achievements -->
        <div class="achievements-section">
            <h2>🏅 Pencapaian</h2>
            <?php if (count($achievements) > 0): ?>
                <?php foreach ($achievements as $achievement): ?>
                <div class="achievement-card">
                    <h4>🏆 <?php echo htmlspecialchars($achievement['achievement_name']); ?></h4>
                    <p><?php echo htmlspecialchars($achievement['achievement_description']); ?></p>
                    <small>Diperoleh pada <?php echo date('d F Y H:i', strtotime($achievement['earned_at'])); ?></small>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <p style="text-align: center; color: #64748b; padding: 40px;">Belum ada pencapaian. Selesaikan level untuk mendapatkan achievement! 🎯</p>
            <?php endif; ?>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2025 Badan Pusat Statistik. All rights reserved.</p>
    </footer>

    <script src="../assets/js/games.js"></script>
</body>
</html>
