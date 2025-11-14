<?php
require_once '../config/config.php';

// allow guest viewing; user_id = 0 for guest
$user_id = isLoggedIn() ? $_SESSION['user_id'] : 0;


// Get top players (All time)
$top_players = $conn->query("
    SELECT u.username, u.full_name, 
           SUM(s.score) as total_score, 
           COUNT(s.score_id) as games_played,
           MAX(s.score) as highest_score
    FROM scores s
    JOIN users u ON s.user_id = u.user_id
    GROUP BY s.user_id
    ORDER BY total_score DESC
    LIMIT 50
")->fetch_all(MYSQLI_ASSOC);

// Get current user rank
// Get current user rank and total score if logged in
if ($user_id > 0) {
    $user_rank_query = "
        SELECT COUNT(*) + 1 as rank
        FROM (
            SELECT user_id, SUM(score) as total_score
            FROM scores
            GROUP BY user_id
            HAVING total_score > (
                SELECT SUM(score) FROM scores WHERE user_id = ?
            )
        ) as higher_scores
    ";
    $stmt = $conn->prepare($user_rank_query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user_rank = $stmt->get_result()->fetch_assoc()['rank'];

    // Get user total score
    $user_total = $conn->query("SELECT SUM(score) as total FROM scores WHERE user_id = $user_id")->fetch_assoc()['total'] ?? 0;
} else {
    $user_rank = null;
    $user_total = null;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard - BPS Bangkalan Game Edukasi</title>
    <link rel="stylesheet" href="../assets/css/games.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        .leaderboard-header { background: white; padding: 40px; border-radius: 25px; margin-bottom: 30px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .leaderboard-header h1 { font-size: 2.5rem; color: var(--dark); margin-bottom: 15px; }
        .user-rank-card { background: linear-gradient(135deg, #dc2626 0%, #ea580c 100%); color: white; padding: 25px; border-radius: 20px; margin-bottom: 30px; text-align: center; box-shadow: 0 10px 30px rgba(220,38,38,0.4); }
        .user-rank-card h2 { font-size: 3rem; margin-bottom: 10px; }
        .user-rank-card p { font-size: 1.2rem; opacity: 0.9; }
        .leaderboard-table { background: white; padding: 30px; border-radius: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        table th { background: linear-gradient(135deg, #dc2626 0%, #ea580c 100%); color: white; padding: 20px; text-align: left; font-weight: 700; }
        table td { padding: 20px; border-bottom: 1px solid #e2e8f0; }
        table tr:hover { background: #f8fafc; }
        .rank-badge { width: 50px; height: 50px; background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.3rem; color: white; box-shadow: 0 5px 15px rgba(251,191,36,0.4); }
        .rank-badge.gold { background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); }
        .rank-badge.silver { background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%); }
        .rank-badge.bronze { background: linear-gradient(135deg, #fb923c 0%, #ea580c 100%); }
        .rank-badge.normal { background: linear-gradient(135deg, #dc2626 0%, #ea580c 100%); }
        .player-cell { display: flex; align-items: center; gap: 15px; }
        .player-avatar { width: 45px; height: 45px; background: linear-gradient(135deg, #dc2626 0%, #ea580c 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        .player-info strong { display: block; color: var(--dark); font-size: 1.1rem; }
        .player-info span { color: #64748b; font-size: 0.9rem; }
        .score-cell { font-size: 1.3rem; font-weight: 700; color: var(--primary); }
        .highlight-user { background: #eff6ff !important; border-left: 4px solid #3b82f6; }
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
                <a href="leaderboard.php" class="nav-item active">🏆 Leaderboard</a>
                <a href="profile.php" class="nav-item">👤 Profile</a>
                <a href="logout.php" class="nav-item logout">🚪 Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Header -->
        <div class="leaderboard-header">
            <h1>🏆 Leaderboard BPS Bangkalan</h1>
            <p style="color: #64748b; font-size: 1.1rem;">Peringkat pemain terbaik berdasarkan total skor</p>
        </div>

        <!-- User Rank Card -->
        <div class="user-rank-card">
            <?php if ($user_id > 0): ?>
                <h2>#<?php echo $user_rank; ?></h2>
                <p>Peringkat Kamu Saat Ini</p>
                <p style="font-size: 1.5rem; font-weight: 700; margin-top: 10px;"><?php echo number_format($user_total); ?> Poin</p>
            <?php else: ?>
                <h2>—</h2>
                <p>Masuk untuk melihat peringkat Anda</p>
                <p style="font-size: 1.1rem; color:#64748b; margin-top: 10px;">Anda sedang bermain sebagai tamu</p>
            <?php endif; ?>
        </div>

        <!-- Leaderboard Table -->
        <div class="leaderboard-table">
            <h2 style="margin-bottom: 25px; color: var(--dark);">🎖️ Top 50 Players</h2>
            
            <?php if (count($top_players) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th style="width: 80px;">Rank</th>
                        <th>Player</th>
                        <th style="width: 150px;">Total Skor</th>
                        <th style="width: 150px;">Games</th>
                        <th style="width: 150px;">Highest</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($top_players as $index => $player): 
                        $rank = $index + 1;
                        $badge_class = 'normal';
                        if ($rank == 1) $badge_class = 'gold';
                        elseif ($rank == 2) $badge_class = 'silver';
                        elseif ($rank == 3) $badge_class = 'bronze';
                        
                        $current_username = isset($_SESSION['username']) ? $_SESSION['username'] : null;
                        $is_current_user = ($current_username && $player['username'] == $current_username);
                        $row_class = $is_current_user ? 'highlight-user' : '';
                    ?>
                    <tr class="<?php echo $row_class; ?>">
                        <td>
                            <div class="rank-badge <?php echo $badge_class; ?>">
                                <?php echo $rank <= 3 ? ['🥇', '🥈', '🥉'][$rank-1] : $rank; ?>
                            </div>
                        </td>
                        <td>
                            <div class="player-cell">
                                <div class="player-avatar">
                                    <?php echo $is_current_user ? '👑' : '👤'; ?>
                                </div>
                                <div class="player-info">
                                    <strong>
                                        <?php echo htmlspecialchars($player['full_name']); ?>
                                        <?php if ($is_current_user): ?>
                                            <span style="color: #3b82f6; font-size: 0.9rem;"> (Kamu)</span>
                                        <?php endif; ?>
                                    </strong>
                                    <span>@<?php echo htmlspecialchars($player['username']); ?></span>
                                </div>
                            </div>
                        </td>
                        <td class="score-cell"><?php echo number_format($player['total_score']); ?></td>
                        <td><?php echo $player['games_played']; ?> games</td>
                        <td><strong><?php echo number_format($player['highest_score']); ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p style="text-align: center; color: #64748b; padding: 60px;">Belum ada data leaderboard. Jadilah yang pertama! 🚀</p>
            <?php endif; ?>
        </div>

        <!-- Info Box -->
        <div style="background: #fef3c7; padding: 25px; border-radius: 20px; margin-top: 30px; border-left: 5px solid #f59e0b;">
            <h3 style="color: #92400e; margin-bottom: 10px;">💡 Tips Naik Peringkat</h3>
            <ul style="color: #78350f; line-height: 2;">
                <li>✅ Mainkan semua game yang tersedia</li>
                <li>✅ Selesaikan level dengan skor maksimal</li>
                <li>✅ Jawab pertanyaan dengan cepat untuk bonus waktu</li>
                <li>✅ Kumpulkan poin konsisten setiap hari</li>
            </ul>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2025 Badan Pusat Statistik. All rights reserved.</p>
    </footer>

    <script src="../assets/js/games.js"></script>
</body>
</html>
