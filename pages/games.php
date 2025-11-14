<?php
require_once '../config/config.php';

// If user authentication is enabled, require login; otherwise allow guest access
if (defined('USER_AUTH_ENABLED') && USER_AUTH_ENABLED) {
    requireLogin();
}

// Prepare user context (support guest users)
if (isLoggedIn()) {
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $full_name = $_SESSION['full_name'];

    // Get user statistics
    $stats_query = "SELECT 
        COUNT(DISTINCT game_id) as games_played,
        SUM(score) as total_score,
        COUNT(*) as total_plays
    FROM scores WHERE user_id = ?";
    $stmt = $conn->prepare($stats_query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user_stats = $stmt->get_result()->fetch_assoc();
} else {
    // Guest defaults
    $user_id = null;
    $username = 'Guest';
    $full_name = 'Tamu';
    $user_stats = ['games_played' => 0, 'total_score' => 0, 'total_plays' => 0];
}

// Get available games
$games_query = "SELECT * FROM games WHERE is_active = 1 ORDER BY game_id";
$games = $conn->query($games_query);

// Get user progress for each game (returns 0 for guests)
function getUserProgress($conn, $user_id, $game_id) {
    if (empty($user_id)) return 0;
    $query = "SELECT MAX(highest_level) as max_level FROM user_progress 
              WHERE user_id = ? AND game_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $user_id, $game_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['max_level'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Game - BPS Bangkalan Game Edukasi</title>
    <link rel="stylesheet" href="../assets/css/games.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Background -->
    <div class="animated-bg">
        <div class="bg-circle"></div>
        <div class="bg-circle"></div>
        <div class="bg-circle"></div>
    </div>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="../index.php" class="navbar-brand" style="text-decoration: none; color: inherit; cursor: pointer;">
                <div class="logo-icon">🏝️</div>
                <span>BPS Bangkalan</span>
            </a>
            <div class="navbar-menu">
                <a href="games.php" class="nav-item active">🎮 Game</a>
                <a href="leaderboard.php" class="nav-item">🏆 Leaderboard</a>
                <a href="profile.php" class="nav-item">👤 Profile</a>
                <a href="logout.php" class="nav-item logout">🚪 Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container">
        <!-- Welcome Section -->
        <section class="welcome-section">
            <div class="welcome-content">
                <h1>Selamat Datang, <span class="gradient-text"><?php echo htmlspecialchars($full_name); ?>!</span></h1>
                <p>Pilih game favoritmu dan mulai petualangan belajar statistik Bangkalan & Madura</p>
            </div>
            
            <!-- Character with Bubble -->
            <div class="character-bubble">
                <div class="character-avatar">😊</div>
                <div class="bubble-chat">
                    <p id="dynamic-text">Ayo pilih game dan mulai bermain! 🎮</p>
                </div>
            </div>
        </section>

        <!-- User Stats -->
        <section class="stats-section">
            <div class="stat-card">
                <div class="stat-icon">🎮</div>
                <div class="stat-info">
                    <div class="stat-value"><?php echo $user_stats['games_played'] ?? 0; ?></div>
                    <div class="stat-label">Game Dimainkan</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-info">
                    <div class="stat-value"><?php echo $user_stats['total_score'] ?? 0; ?></div>
                    <div class="stat-label">Total Poin</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🎯</div>
                <div class="stat-info">
                    <div class="stat-value"><?php echo $user_stats['total_plays'] ?? 0; ?></div>
                    <div class="stat-label">Total Permainan</div>
                </div>
            </div>
        </section>

        <!-- Games Section -->
        <section class="games-section">
            <h2 class="section-title">Pilih <span class="gradient-text">Game</span></h2>
            
            <div class="games-grid">
                <?php 
                // Define game icons and colors
                $game_icons = [
                    'quiz' => '❓', 
                    'tebak_data' => '🎯', 
                    'memory_match' => '🧩',
                    'guess_number' => '🎲',
                    'quick_math' => '⚡',
                    'guess_word' => '🔤',
                    'sort_data' => '📊'
                ];
                $game_colors = [
                    'quiz' => '#3b82f6', 
                    'tebak_data' => '#10b981', 
                    'memory_match' => '#f59e0b',
                    'guess_number' => '#8E2B2B',
                    'quick_math' => '#C57F5A',
                    'guess_word' => '#E9D7A6',
                    'sort_data' => '#6366f1'
                ];
                
                while($game = $games->fetch_assoc()): 
                    // Validate game data
                    if (!isset($game['game_type']) || empty($game['game_type'])) {
                        continue; // Skip game dengan type kosong
                    }
                    
                    $user_level = getUserProgress($conn, $user_id, $game['game_id']);
                    $game_type = $game['game_type'];
                    // Get number of levels for this game
                    $levels_count = 0;
                    $lvl_stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM levels WHERE game_id = ?");
                    if ($lvl_stmt) {
                        $lvl_stmt->bind_param("i", $game['game_id']);
                        $lvl_stmt->execute();
                        $lvl_res = $lvl_stmt->get_result()->fetch_assoc();
                        $levels_count = (int)($lvl_res['cnt'] ?? 0);
                        $lvl_stmt->close();
                    }
                    
                    // Get icon and color with fallback
                    $icon = isset($game_icons[$game_type]) ? $game_icons[$game_type] : '🎮';
                    $color = isset($game_colors[$game_type]) ? $game_colors[$game_type] : '#3b82f6';
                ?>
                
                <div class="game-card" data-game="<?php echo htmlspecialchars($game_type); ?>">
                    <div class="game-badge" style="background: <?php echo htmlspecialchars($color); ?>;">
                        Level Tertinggi: <?php echo (int)$user_level; ?>
                    </div>
                    
                    <div class="game-icon" style="background: <?php echo htmlspecialchars($color); ?>;">
                        <?php echo $icon; ?>
                    </div>
                    
                    <h3><?php echo htmlspecialchars($game['game_name'] ?? 'Game'); ?></h3>
                    <p><?php echo htmlspecialchars($game['description'] ?? ''); ?></p>
                    
                    <div class="game-stats">
                        <div class="game-stat-item">
                            <span>📊</span> <?php echo $levels_count > 0 ? $levels_count . ' Level' : '1 Level'; ?>
                        </div>
                        <div class="game-stat-item">
                            <span>⏱️</span> 5 Menit
                        </div>
                    </div>
                    
                    <a href="../games/<?php echo htmlspecialchars($game_type); ?>.php?game_id=<?php echo (int)$game['game_id']; ?>" 
                       class="btn-play" 
                       style="background: linear-gradient(135deg, <?php echo htmlspecialchars($color); ?> 0%, <?php echo htmlspecialchars($color); ?>dd 100%);">
                        🎮 Mulai Bermain
                    </a>
                </div>
                
                <?php endwhile; ?>
            </div>
        </section>

        <!-- Tips Section -->
        <section class="tips-section">
            <div class="tips-card">
                <div class="tips-icon">💡</div>
                <div class="tips-content">
                    <h3>Tips Bermain</h3>
                    <ul>
                        <li>✅ Selesaikan level 1 terlebih dahulu untuk membuka level berikutnya</li>
                        <li>✅ Kumpulkan poin sebanyak mungkin untuk naik ke leaderboard</li>
                        <li>✅ Pelajari feedback setelah menjawab untuk meningkatkan pengetahuan</li>
                        <li>✅ Bermain secara konsisten untuk hasil terbaik</li>
                    </ul>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 Badan Pusat Statistik. All rights reserved.</p>
    </footer>

    <script src="../assets/js/games.js"></script>
</body>
</html>
