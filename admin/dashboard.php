<?php
require_once '../config/config.php';
requireLogin();
requireAdmin();

// Get statistics
$total_users_query = "SELECT COUNT(*) as total FROM users WHERE role = 'user'";
$total_users = $conn->query($total_users_query)->fetch_assoc()['total'];

$total_games_query = "SELECT COUNT(*) as total FROM scores";
$total_games = $conn->query($total_games_query)->fetch_assoc()['total'];

$total_score_query = "SELECT SUM(score) as total FROM scores";
$total_score = $conn->query($total_score_query)->fetch_assoc()['total'] ?? 0;

// Get content management stats
$total_games_count = $conn->query("SELECT COUNT(*) as total FROM games")->fetch_assoc()['total'];
$total_levels_count = $conn->query("SELECT COUNT(*) as total FROM levels")->fetch_assoc()['total'];
$total_questions_count = $conn->query("SELECT COUNT(*) as total FROM questions")->fetch_assoc()['total'];
$total_data_questions_count = $conn->query("SELECT COUNT(*) as total FROM data_questions")->fetch_assoc()['total'];
$total_word_questions_count = $conn->query("SELECT COUNT(*) as total FROM word_questions")->fetch_assoc()['total'];
$total_all_questions = $total_questions_count + $total_data_questions_count + $total_word_questions_count;

// Get recent players
$recent_players = $conn->query("
    SELECT u.username, u.full_name, s.score, s.played_at, g.game_name
    FROM scores s
    JOIN users u ON s.user_id = u.user_id
    JOIN games g ON s.game_id = g.game_id
    ORDER BY s.played_at DESC
    LIMIT 10
")->fetch_all(MYSQLI_ASSOC);

// Get top players
$top_players = $conn->query("
    SELECT u.username, u.full_name, SUM(s.score) as total_score, COUNT(s.score_id) as games_played
    FROM scores s
    JOIN users u ON s.user_id = u.user_id
    GROUP BY s.user_id
    ORDER BY total_score DESC
    LIMIT 10
")->fetch_all(MYSQLI_ASSOC);

// Get all users
$all_users = $conn->query("
    SELECT user_id, username, full_name, email, role, created_at, last_login
    FROM users
    ORDER BY created_at DESC
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BPS Bangkalan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }
        .navbar {
            background: linear-gradient(135deg, #dc2626 0%, #ea580c 100%);
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        .navbar h1 { 
            font-size: 1.8rem; 
            cursor: pointer;
            transition: all 0.3s;
        }
        .navbar h1:hover {
            opacity: 0.8;
            transform: translateY(-2px);
        }
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .navbar a:hover { background: rgba(255, 255, 255, 0.3); }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .stat-info h3 {
            font-size: 2.5rem;
            color: #667eea;
            margin-bottom: 5px;
        }
        .stat-info p {
            color: #64748b;
            font-size: 0.95rem;
        }
        .section {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }
        .section h2 {
            font-size: 1.8rem;
            margin-bottom: 25px;
            color: #1e293b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th {
            background: #f8fafc;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #475569;
            border-bottom: 2px solid #e2e8f0;
        }
        table td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
        }
        table tr:hover {
            background: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .badge-user { background: #dbeafe; color: #1e40af; }
        .badge-admin { background: #fecaca; color: #991b1b; }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-block;
        }
        .btn-danger { background: #ef4444; color: white; }
        .btn-danger:hover { background: #dc2626; }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        @media (max-width: 968px) {
            .grid-2 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="../index.php" style="text-decoration: none; color: white;">
            <h1>🏝️ Admin Dashboard BPS Bangkalan</h1>
        </a>
        <div>
            <span style="margin-right: 20px;">Halo, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</span>
            <a href="../pages/logout.php">🚪 Logout</a>
        </div>
    </nav>

    <div class="container">
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-info">
                    <h3><?php echo $total_users; ?></h3>
                    <p>Total Users</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🎮</div>
                <div class="stat-info">
                    <h3><?php echo $total_games; ?></h3>
                    <p>Total Game Dimainkan</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-info">
                    <h3><?php echo number_format($total_score); ?></h3>
                    <p>Total Skor</p>
                </div>
            </div>
        </div>

        <!-- Content Management Section -->
        <div class="section" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white;">
            <h2 style="color: white; margin-bottom: 20px;">🛠️ Kelola Konten Game</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 25px;">
                <div style="background: rgba(255,255,255,0.15); padding: 20px; border-radius: 12px; text-align: center;">
                    <div style="font-size: 2.5rem; font-weight: 700;"><?php echo $total_games_count; ?></div>
                    <div>Total Games</div>
                </div>
                <div style="background: rgba(255,255,255,0.15); padding: 20px; border-radius: 12px; text-align: center;">
                    <div style="font-size: 2.5rem; font-weight: 700;"><?php echo $total_levels_count; ?></div>
                    <div>Total Levels</div>
                </div>
                <div style="background: rgba(255,255,255,0.15); padding: 20px; border-radius: 12px; text-align: center;">
                    <div style="font-size: 2.5rem; font-weight: 700;"><?php echo $total_all_questions; ?></div>
                    <div>Total Soal</div>
                </div>
            </div>
            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <a href="manage_games.php" class="btn" style="background: white; color: var(--primary); padding: 12px 24px; font-size: 1rem;">🎮 Kelola Games</a>
                <a href="manage_levels.php" class="btn" style="background: white; color: var(--primary); padding: 12px 24px; font-size: 1rem;">📊 Kelola Levels</a>
                <a href="manage_questions.php" class="btn" style="background: white; color: var(--primary); padding: 12px 24px; font-size: 1rem;">📝 Kelola Soal</a>
            </div>
        </div>

        <div class="grid-2">
            <!-- Recent Activity -->
            <div class="section">
                <h2>📊 Aktivitas Terbaru</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Player</th>
                            <th>Game</th>
                            <th>Skor</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_players as $player): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($player['username']); ?></strong></td>
                            <td><?php echo htmlspecialchars($player['game_name']); ?></td>
                            <td><strong><?php echo $player['score']; ?></strong></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($player['played_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Top Players -->
            <div class="section">
                <h2>🏆 Top Players</h2>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Player</th>
                            <th>Total Skor</th>
                            <th>Games</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($top_players as $index => $player): ?>
                        <tr>
                            <td><strong><?php echo $index + 1; ?></strong></td>
                            <td><?php echo htmlspecialchars($player['username']); ?></td>
                            <td><strong><?php echo number_format($player['total_score']); ?></strong></td>
                            <td><?php echo $player['games_played']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- All Users -->
        <div class="section">
            <h2>👥 Manajemen Users</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Terdaftar</th>
                        <th>Last Login</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_users as $user): ?>
                    <tr>
                        <td><?php echo $user['user_id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $user['role']; ?>">
                                <?php echo strtoupper($user['role']); ?>
                            </span>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                        <td><?php echo $user['last_login'] ? date('d/m/Y H:i', strtotime($user['last_login'])) : '-'; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
