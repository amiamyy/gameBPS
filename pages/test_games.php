<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Games Data</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { color: #333; }
        .success { color: green; }
        .error { color: red; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #667eea; color: white; }
        pre { background: #f8f8f8; padding: 15px; border-radius: 5px; overflow-x: auto; }
        .fix-button { background: #ef4444; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin: 10px 0; }
        .fix-button:hover { background: #dc2626; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Test Games Data</h1>
        
        <?php
        require_once '../config/config.php';
        
        echo "<h2>Status Koneksi Database</h2>";
        if ($conn->connect_error) {
            echo "<p class='error'>❌ Koneksi gagal: " . $conn->connect_error . "</p>";
            exit;
        } else {
            echo "<p class='success'>✅ Koneksi berhasil ke database: " . DB_NAME . "</p>";
        }
        
        // Check games table
        echo "<h2>Data Games di Database</h2>";
        $games_query = "SELECT * FROM games ORDER BY game_id";
        $result = $conn->query($games_query);
        
        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>ID</th><th>Nama</th><th>Type</th><th>Type Length</th><th>Deskripsi</th><th>Active</th></tr>";
            
            $has_empty = false;
            while($game = $result->fetch_assoc()) {
                $type_length = strlen($game['game_type'] ?? '');
                $is_empty = empty($game['game_type']) || $game['game_type'] === null;
                if ($is_empty) $has_empty = true;
                
                $row_style = $is_empty ? "style='background: #fee2e2;'" : "";
                
                echo "<tr $row_style>";
                echo "<td>" . $game['game_id'] . "</td>";
                echo "<td>" . htmlspecialchars($game['game_name']) . "</td>";
                echo "<td>" . ($is_empty ? "<span class='error'>❌ KOSONG</span>" : htmlspecialchars($game['game_type'])) . "</td>";
                echo "<td>" . $type_length . "</td>";
                echo "<td>" . htmlspecialchars(substr($game['description'], 0, 50)) . "...</td>";
                echo "<td>" . ($game['is_active'] ? '✅' : '❌') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            
            if ($has_empty) {
                echo "<div style='background: #fee2e2; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
                echo "<h3 class='error'>⚠️ Ditemukan Game dengan Type Kosong!</h3>";
                echo "<p>Jalankan SQL berikut di phpMyAdmin untuk memperbaiki:</p>";
                echo "<pre>";
                echo "UPDATE games SET game_type = 'quiz' WHERE game_id = 1;\n";
                echo "UPDATE games SET game_type = 'tebak_data' WHERE game_id = 2;\n";
                echo "UPDATE games SET game_type = 'memory_match' WHERE game_id = 3;";
                echo "</pre>";
                echo "<p><strong>ATAU</strong> hapus database dan import ulang file database.sql</p>";
                echo "</div>";
            } else {
                echo "<p class='success'>✅ Semua data game sudah benar!</p>";
            }
        } else {
            echo "<p class='error'>❌ Tidak ada data games di database!</p>";
            echo "<p>Silakan import file <code>database.sql</code> terlebih dahulu.</p>";
        }
        
        // Check game icons and colors mapping
        echo "<h2>Mapping Icons & Colors</h2>";
        $game_icons = ['quiz' => '❓', 'tebak_data' => '🎯', 'memory_match' => '🧩'];
        $game_colors = ['quiz' => '#3b82f6', 'tebak_data' => '#10b981', 'memory_match' => '#f59e0b'];
        
        echo "<table>";
        echo "<tr><th>Game Type</th><th>Icon</th><th>Color</th><th>Status</th></tr>";
        
        $result = $conn->query("SELECT DISTINCT game_type FROM games WHERE is_active = 1");
        while($row = $result->fetch_assoc()) {
            $type = $row['game_type'];
            $has_icon = isset($game_icons[$type]);
            $has_color = isset($game_colors[$type]);
            
            echo "<tr>";
            echo "<td>" . htmlspecialchars($type) . "</td>";
            echo "<td>" . ($has_icon ? $game_icons[$type] : '❌') . "</td>";
            echo "<td style='background:" . ($has_color ? $game_colors[$type] : '#ccc') . "; color: white;'>" . ($has_color ? $game_colors[$type] : 'NOT FOUND') . "</td>";
            echo "<td>" . ($has_icon && $has_color ? "<span class='success'>✅ OK</span>" : "<span class='error'>❌ Missing</span>") . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        ?>
        
        <hr style="margin: 30px 0;">
        <p><a href="games.php">← Kembali ke Halaman Games</a></p>
        <p><a href="../index.php">← Kembali ke Home</a></p>
    </div>
</body>
</html>
