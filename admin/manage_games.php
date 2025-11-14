<?php
require_once '../config/config.php';
requireAdmin();

$success = '';
$error = '';

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $game_name = sanitize($_POST['game_name']);
        $game_type = sanitize($_POST['game_type']);
        $description = sanitize($_POST['description']);
        $thumbnail = sanitize($_POST['thumbnail']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        $stmt = $conn->prepare("INSERT INTO games (game_name, game_type, description, thumbnail, is_active) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $game_name, $game_type, $description, $thumbnail, $is_active);
        
        if ($stmt->execute()) {
            $success = "Game berhasil ditambahkan!";
        } else {
            $error = "Gagal menambahkan game: " . $conn->error;
        }
    }
    
    if ($action === 'edit') {
        $game_id = intval($_POST['game_id']);
        $game_name = sanitize($_POST['game_name']);
        $game_type = sanitize($_POST['game_type']);
        $description = sanitize($_POST['description']);
        $thumbnail = sanitize($_POST['thumbnail']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        $stmt = $conn->prepare("UPDATE games SET game_name=?, game_type=?, description=?, thumbnail=?, is_active=? WHERE game_id=?");
        $stmt->bind_param("ssssii", $game_name, $game_type, $description, $thumbnail, $is_active, $game_id);
        
        if ($stmt->execute()) {
            $success = "Game berhasil diupdate!";
        } else {
            $error = "Gagal mengupdate game: " . $conn->error;
        }
    }
    
    if ($action === 'delete') {
        $game_id = intval($_POST['game_id']);
        $stmt = $conn->prepare("DELETE FROM games WHERE game_id=?");
        $stmt->bind_param("i", $game_id);
        
        if ($stmt->execute()) {
            $success = "Game berhasil dihapus!";
        } else {
            $error = "Gagal menghapus game: " . $conn->error;
        }
    }
}

// Fetch all games
$games = $conn->query("SELECT * FROM games ORDER BY game_id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Games - Admin Panel</title>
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
        .badge { padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; }
        .badge-active { background: #d1fae5; color: #065f46; }
        .badge-inactive { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="animated-bg"></div>
    <div class="admin-container">
        <div class="page-header">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1>🎮 Kelola Games</h1>
                    <p style="color: #6b7280; margin-top: 5px;">Tambah, edit, atau hapus game</p>
                </div>
                <div>
                    <button onclick="openAddModal()" class="btn btn-primary">➕ Tambah Game</button>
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

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Game</th>
                        <th>Tipe</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($game = $games->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $game['game_id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($game['game_name']); ?></strong></td>
                        <td><code><?php echo htmlspecialchars($game['game_type']); ?></code></td>
                        <td><?php echo substr(htmlspecialchars($game['description']), 0, 60); ?>...</td>
                        <td>
                            <span class="badge <?php echo $game['is_active'] ? 'badge-active' : 'badge-inactive'; ?>">
                                <?php echo $game['is_active'] ? 'Aktif' : 'Nonaktif'; ?>
                            </span>
                        </td>
                        <td>
                            <button onclick='editGame(<?php echo json_encode($game); ?>)' class="btn btn-warning" style="padding: 6px 12px;">✏️ Edit</button>
                            <button onclick="deleteGame(<?php echo $game['game_id']; ?>, '<?php echo htmlspecialchars($game['game_name']); ?>')" class="btn btn-danger" style="padding: 6px 12px;">🗑️ Hapus</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal" id="gameModal">
        <div class="modal-content">
            <h2 id="modalTitle">Tambah Game</h2>
            <form method="POST" id="gameForm">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="game_id" id="gameId">
                
                <div class="form-group">
                    <label>Nama Game *</label>
                    <input type="text" name="game_name" id="gameName" required>
                </div>
                
                <div class="form-group">
                    <label>Tipe Game *</label>
                    <select name="game_type" id="gameType" required>
                        <option value="quiz">quiz</option>
                        <option value="tebak_data">tebak_data</option>
                        <option value="memory_match">memory_match</option>
                        <option value="guess_number">guess_number</option>
                        <option value="quick_math">quick_math</option>
                        <option value="guess_word">guess_word</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" id="gameDescription"></textarea>
                </div>
                
                <div class="form-group">
                    <label>Thumbnail (nama file)</label>
                    <input type="text" name="thumbnail" id="gameThumbnail" placeholder="game.png">
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_active" id="gameActive" checked>
                        Aktif
                    </label>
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
        <input type="hidden" name="game_id" id="deleteGameId">
    </form>

    <script>
        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Tambah Game';
            document.getElementById('formAction').value = 'add';
            document.getElementById('gameForm').reset();
            document.getElementById('gameModal').classList.add('show');
        }

        function editGame(game) {
            document.getElementById('modalTitle').textContent = 'Edit Game';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('gameId').value = game.game_id;
            document.getElementById('gameName').value = game.game_name;
            document.getElementById('gameType').value = game.game_type;
            document.getElementById('gameDescription').value = game.description;
            document.getElementById('gameThumbnail').value = game.thumbnail;
            document.getElementById('gameActive').checked = game.is_active == 1;
            document.getElementById('gameModal').classList.add('show');
        }

        function closeModal() {
            document.getElementById('gameModal').classList.remove('show');
        }

        function deleteGame(id, name) {
            if (confirm(`Yakin ingin menghapus game "${name}"?\n\nPeringatan: Semua level dan soal terkait juga akan terhapus!`)) {
                document.getElementById('deleteGameId').value = id;
                document.getElementById('deleteForm').submit();
            }
        }

        // Close modal on outside click
        document.getElementById('gameModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>
</body>
</html>
