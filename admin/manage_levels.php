<?php
require_once '../config/config.php';
requireAdmin();

$success = '';
$error = '';

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $game_id = intval($_POST['game_id']);
        $level_number = intval($_POST['level_number']);
        $level_name = sanitize($_POST['level_name']);
        $description = sanitize($_POST['description']);
        $passing_score = intval($_POST['passing_score']);
        $time_limit = intval($_POST['time_limit']);
        
        $stmt = $conn->prepare("INSERT INTO levels (game_id, level_number, level_name, description, passing_score, time_limit) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissii", $game_id, $level_number, $level_name, $description, $passing_score, $time_limit);
        
        if ($stmt->execute()) {
            $success = "Level berhasil ditambahkan!";
        } else {
            $error = "Gagal menambahkan level: " . $conn->error;
        }
    }
    
    if ($action === 'edit') {
        $level_id = intval($_POST['level_id']);
        $game_id = intval($_POST['game_id']);
        $level_number = intval($_POST['level_number']);
        $level_name = sanitize($_POST['level_name']);
        $description = sanitize($_POST['description']);
        $passing_score = intval($_POST['passing_score']);
        $time_limit = intval($_POST['time_limit']);
        
        $stmt = $conn->prepare("UPDATE levels SET game_id=?, level_number=?, level_name=?, description=?, passing_score=?, time_limit=? WHERE level_id=?");
        $stmt->bind_param("iissiii", $game_id, $level_number, $level_name, $description, $passing_score, $time_limit, $level_id);
        
        if ($stmt->execute()) {
            $success = "Level berhasil diupdate!";
        } else {
            $error = "Gagal mengupdate level: " . $conn->error;
        }
    }
    
    if ($action === 'delete') {
        $level_id = intval($_POST['level_id']);
        $stmt = $conn->prepare("DELETE FROM levels WHERE level_id=?");
        $stmt->bind_param("i", $level_id);
        
        if ($stmt->execute()) {
            $success = "Level berhasil dihapus!";
        } else {
            $error = "Gagal menghapus level: " . $conn->error;
        }
    }
}

// Get selected game filter
$selected_game = isset($_GET['game_id']) ? intval($_GET['game_id']) : 0;

// Fetch all games for filter
$games_list = $conn->query("SELECT game_id, game_name FROM games ORDER BY game_name");

// Fetch levels (filtered or all)
if ($selected_game > 0) {
    $stmt = $conn->prepare("SELECT l.*, g.game_name FROM levels l JOIN games g ON l.game_id = g.game_id WHERE l.game_id = ? ORDER BY l.level_number ASC");
    $stmt->bind_param("i", $selected_game);
    $stmt->execute();
    $levels = $stmt->get_result();
} else {
    $levels = $conn->query("SELECT l.*, g.game_name FROM levels l JOIN games g ON l.game_id = g.game_id ORDER BY g.game_name, l.level_number ASC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Levels - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/games.css">
    <style>
        .admin-container { max-width: 1200px; margin: 40px auto; padding: 20px; }
        .page-header { background: white; padding: 30px; border-radius: 12px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #10b981; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #ef4444; }
        .btn { padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-block; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-success { background: #10b981; color: white; }
        .btn-warning { background: #f59e0b; color: white; }
        .btn-danger { background: #ef4444; color: white; }
        .btn-secondary { background: #6b7280; color: white; }
        .filter-section { background: white; padding: 20px; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .table-container { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { background: var(--light-cream); font-weight: 700; color: var(--dark); }
        tr:hover { background: #f9fafb; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 9999; align-items: center; justify-content: center; }
        .modal.show { display: flex; }
        .modal-content { background: white; padding: 30px; border-radius: 12px; max-width: 600px; width: 90%; max-height: 90vh; overflow-y: auto; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--dark); }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 1rem; }
        .form-group textarea { min-height: 100px; resize: vertical; }
        .form-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="animated-bg"></div>
    <div class="admin-container">
        <div class="page-header">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1>📊 Kelola Levels</h1>
                    <p style="color: #6b7280; margin-top: 5px;">Tambah, edit, atau hapus level per game</p>
                </div>
                <div>
                    <button onclick="openAddModal()" class="btn btn-primary">➕ Tambah Level</button>
                    <a href="dashboard.php" class="btn btn-secondary">🏠 Dashboard</a>
                </div>
            </div>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success">✅ <?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error">❌ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="filter-section">
            <form method="GET" style="display: flex; gap: 10px; align-items: center;">
                <label style="font-weight: 600;">Filter Game:</label>
                <select name="game_id" style="padding: 10px; border-radius: 8px; border: 2px solid #e5e7eb;">
                    <option value="0">-- Semua Game --</option>
                    <?php while ($game = $games_list->fetch_assoc()): ?>
                        <option value="<?php echo $game['game_id']; ?>" <?php echo $selected_game == $game['game_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($game['game_name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <button type="submit" class="btn btn-primary">🔍 Filter</button>
            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Level ID</th>
                        <th>Game</th>
                        <th>Level #</th>
                        <th>Nama Level</th>
                        <th>Passing Score</th>
                        <th>Time Limit (s)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($level = $levels->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $level['level_id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($level['game_name']); ?></strong></td>
                        <td><span style="background: var(--accent); padding: 4px 12px; border-radius: 20px; font-weight: 600;"><?php echo $level['level_number']; ?></span></td>
                        <td><?php echo htmlspecialchars($level['level_name']); ?></td>
                        <td><?php echo $level['passing_score']; ?>%</td>
                        <td><?php echo $level['time_limit']; ?>s</td>
                        <td>
                            <button onclick='editLevel(<?php echo json_encode($level); ?>)' class="btn btn-warning" style="padding: 6px 12px;">✏️ Edit</button>
                            <button onclick="deleteLevel(<?php echo $level['level_id']; ?>, '<?php echo htmlspecialchars($level['level_name']); ?>')" class="btn btn-danger" style="padding: 6px 12px;">🗑️ Hapus</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal" id="levelModal">
        <div class="modal-content">
            <h2 id="modalTitle">Tambah Level</h2>
            <form method="POST" id="levelForm">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="level_id" id="levelId">
                
                <div class="form-group">
                    <label>Game *</label>
                    <select name="game_id" id="levelGameId" required>
                        <?php 
                        $games_list2 = $conn->query("SELECT game_id, game_name FROM games ORDER BY game_name");
                        while ($game = $games_list2->fetch_assoc()): 
                        ?>
                            <option value="<?php echo $game['game_id']; ?>"><?php echo htmlspecialchars($game['game_name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Level Number *</label>
                    <input type="number" name="level_number" id="levelNumber" min="1" required>
                </div>
                
                <div class="form-group">
                    <label>Nama Level *</label>
                    <input type="text" name="level_name" id="levelName" required>
                </div>
                
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" id="levelDescription"></textarea>
                </div>
                
                <div class="form-group">
                    <label>Passing Score (%)</label>
                    <input type="number" name="passing_score" id="levelPassingScore" min="0" max="100" value="70">
                </div>
                
                <div class="form-group">
                    <label>Time Limit (detik)</label>
                    <input type="number" name="time_limit" id="levelTimeLimit" min="0" value="300">
                </div>
                
                <div class="form-actions">
                    <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-success">💾 Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Form (hidden) -->
    <form method="POST" id="deleteForm" style="display: none;">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="level_id" id="deleteLevelId">
    </form>

    <script>
        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Tambah Level';
            document.getElementById('formAction').value = 'add';
            document.getElementById('levelForm').reset();
            document.getElementById('levelModal').classList.add('show');
        }

        function editLevel(level) {
            document.getElementById('modalTitle').textContent = 'Edit Level';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('levelId').value = level.level_id;
            document.getElementById('levelGameId').value = level.game_id;
            document.getElementById('levelNumber').value = level.level_number;
            document.getElementById('levelName').value = level.level_name;
            document.getElementById('levelDescription').value = level.description;
            document.getElementById('levelPassingScore').value = level.passing_score;
            document.getElementById('levelTimeLimit').value = level.time_limit;
            document.getElementById('levelModal').classList.add('show');
        }

        function closeModal() {
            document.getElementById('levelModal').classList.remove('show');
        }

        function deleteLevel(id, name) {
            if (confirm(`Yakin ingin menghapus level "${name}"?\n\nPeringatan: Semua soal terkait juga akan terhapus!`)) {
                document.getElementById('deleteLevelId').value = id;
                document.getElementById('deleteForm').submit();
            }
        }

        // Close modal on outside click
        document.getElementById('levelModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>
</body>
</html>
