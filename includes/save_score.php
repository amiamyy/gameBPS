<?php
require_once '../config/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$user_id = intval($_POST['user_id']);
$game_id = intval($_POST['game_id']);
$level_id = intval($_POST['level_id']);
$score = intval($_POST['score']);
$time_taken = intval($_POST['time_taken']);
$passed = intval($_POST['passed']);
$current_level = intval($_POST['current_level']);

try {
    // Save score. If user_id == 0 (guest), store NULL for user_id using NULLIF(?,0)
    $stmt = $conn->prepare("INSERT INTO scores (user_id, game_id, level_id, score, time_taken) VALUES (NULLIF(?,0), ?, ?, ?, ?)");
    $stmt->bind_param("iiiii", $user_id, $game_id, $level_id, $score, $time_taken);
    $stmt->execute();
    
    $response = ['success' => true];
    
    // Update user progress if passed and user is logged in
    if ($passed && $user_id > 0) {
        // Check current progress
        $check_query = "SELECT highest_level FROM user_progress WHERE user_id = ? AND game_id = ? ORDER BY highest_level DESC LIMIT 1";
        $check_stmt = $conn->prepare($check_query);
        $check_stmt->bind_param("ii", $user_id, $game_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        $current_highest = 0;
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $current_highest = $row['highest_level'];
        }
        
        $new_level = max($current_highest, $current_level);
        
        // If passed current level, unlock next level
        if ($passed && $current_level >= $current_highest) {
            $new_level = $current_level + 1;
        }
        
        // Insert or update progress
        $progress_query = "INSERT INTO user_progress (user_id, game_id, level_id, highest_level, is_completed) 
                          VALUES (?, ?, ?, ?, 1)
                          ON DUPLICATE KEY UPDATE 
                          highest_level = GREATEST(highest_level, ?),
                          is_completed = 1,
                          completed_at = NOW()";
    $progress_stmt = $conn->prepare($progress_query);
    $progress_stmt->bind_param("iiiii", $user_id, $game_id, $level_id, $new_level, $new_level);
    $progress_stmt->execute();
        
        // Check if new level was unlocked
        if ($new_level > $current_highest) {
            $response['level_unlocked'] = true;
            $response['new_level'] = $new_level;
            
            // Add achievement
            $achievement_name = "Level $new_level Unlocked";
            $achievement_desc = "Berhasil membuka level $new_level";
            $achievement_stmt = $conn->prepare("INSERT INTO achievements (user_id, achievement_name, achievement_description) VALUES (?, ?, ?)");
            $achievement_stmt->bind_param("iss", $user_id, $achievement_name, $achievement_desc);
            $achievement_stmt->execute();
        }
    }
    
    echo json_encode($response);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
