<?php
// Debug script untuk mengecek data games
require_once '../config/config.php';

echo "<h2>Debug Games Data</h2>";

// Check games table
$games_query = "SELECT * FROM games WHERE is_active = 1 ORDER BY game_id";
$games = $conn->query($games_query);

echo "<h3>Games Data:</h3>";
echo "<pre>";
while($game = $games->fetch_assoc()) {
    echo "Game ID: " . $game['game_id'] . "\n";
    echo "Game Name: " . $game['game_name'] . "\n";
    echo "Game Type: '" . $game['game_type'] . "' (Length: " . strlen($game['game_type']) . ")\n";
    echo "Description: " . $game['description'] . "\n";
    echo "Active: " . $game['is_active'] . "\n";
    echo "---\n";
}
echo "</pre>";

// Check if game_type column exists and is not null
$check_query = "SELECT COUNT(*) as total, 
                COUNT(CASE WHEN game_type IS NULL OR game_type = '' THEN 1 END) as empty_types
                FROM games";
$result = $conn->query($check_query)->fetch_assoc();

echo "<h3>Game Type Status:</h3>";
echo "<p>Total Games: " . $result['total'] . "</p>";
echo "<p>Games with empty/null type: " . $result['empty_types'] . "</p>";

if ($result['empty_types'] > 0) {
    echo "<p style='color: red;'><strong>⚠️ Ada game dengan game_type kosong!</strong></p>";
    echo "<p>Jalankan SQL berikut untuk memperbaiki:</p>";
    echo "<pre>";
    echo "UPDATE games SET game_type = 'quiz' WHERE game_id = 1;\n";
    echo "UPDATE games SET game_type = 'tebak_data' WHERE game_id = 2;\n";
    echo "UPDATE games SET game_type = 'memory_match' WHERE game_id = 3;\n";
    echo "</pre>";
}

?>
