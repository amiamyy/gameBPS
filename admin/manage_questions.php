<?php
require_once '../config/config.php';
requireAdmin();

$success = '';
$error = '';

// Get selected level
$selected_level = isset($_GET['level_id']) ? intval($_GET['level_id']) : 0;
$question_type = isset($_GET['type']) ? $_GET['type'] : 'quiz'; // quiz, data, word

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $type = $_POST['type'] ?? 'quiz';
    
    if ($type === 'quiz') {
        if ($action === 'add') {
            $level_id = intval($_POST['level_id']);
            $question_text = sanitize($_POST['question_text']);
            $option_a = sanitize($_POST['option_a']);
            $option_b = sanitize($_POST['option_b']);
            $option_c = sanitize($_POST['option_c']);
            $option_d = sanitize($_POST['option_d']);
            $correct_answer = sanitize($_POST['correct_answer']);
            $explanation = sanitize($_POST['explanation']);
            $points = intval($_POST['points']);
            
            $stmt = $conn->prepare("INSERT INTO questions (level_id, question_text, option_a, option_b, option_c, option_d, correct_answer, explanation, points) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssssssi", $level_id, $question_text, $option_a, $option_b, $option_c, $option_d, $correct_answer, $explanation, $points);
            
            if ($stmt->execute()) {
                $success = "Soal quiz berhasil ditambahkan!";
            } else {
                $error = "Gagal menambahkan soal: " . $conn->error;
            }
        }
        
        if ($action === 'edit') {
            $question_id = intval($_POST['question_id']);
            $level_id = intval($_POST['level_id']);
            $question_text = sanitize($_POST['question_text']);
            $option_a = sanitize($_POST['option_a']);
            $option_b = sanitize($_POST['option_b']);
            $option_c = sanitize($_POST['option_c']);
            $option_d = sanitize($_POST['option_d']);
            $correct_answer = sanitize($_POST['correct_answer']);
            $explanation = sanitize($_POST['explanation']);
            $points = intval($_POST['points']);
            
            $stmt = $conn->prepare("UPDATE questions SET level_id=?, question_text=?, option_a=?, option_b=?, option_c=?, option_d=?, correct_answer=?, explanation=?, points=? WHERE question_id=?");
            $stmt->bind_param("isssssssii", $level_id, $question_text, $option_a, $option_b, $option_c, $option_d, $correct_answer, $explanation, $points, $question_id);
            
            if ($stmt->execute()) {
                $success = "Soal quiz berhasil diupdate!";
            } else {
                $error = "Gagal mengupdate soal: " . $conn->error;
            }
        }
        
        if ($action === 'delete') {
            $question_id = intval($_POST['question_id']);
            $stmt = $conn->prepare("DELETE FROM questions WHERE question_id=?");
            $stmt->bind_param("i", $question_id);
            
            if ($stmt->execute()) {
                $success = "Soal quiz berhasil dihapus!";
            } else {
                $error = "Gagal menghapus soal: " . $conn->error;
            }
        }
    }
    
    if ($type === 'data') {
        if ($action === 'add') {
            $level_id = intval($_POST['level_id']);
            $question_text = sanitize($_POST['question_text']);
            $correct_answer = sanitize($_POST['correct_answer']);
            $unit = sanitize($_POST['unit']);
            $hint = sanitize($_POST['hint']);
            $tolerance = intval($_POST['tolerance']);
            $points = intval($_POST['points']);
            
            $stmt = $conn->prepare("INSERT INTO data_questions (level_id, question_text, correct_answer, unit, hint, tolerance, points) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issssii", $level_id, $question_text, $correct_answer, $unit, $hint, $tolerance, $points);
            
            if ($stmt->execute()) {
                $success = "Soal tebak data berhasil ditambahkan!";
            } else {
                $error = "Gagal menambahkan soal: " . $conn->error;
            }
        }
        
        if ($action === 'edit') {
            $data_question_id = intval($_POST['question_id']);
            $level_id = intval($_POST['level_id']);
            $question_text = sanitize($_POST['question_text']);
            $correct_answer = sanitize($_POST['correct_answer']);
            $unit = sanitize($_POST['unit']);
            $hint = sanitize($_POST['hint']);
            $tolerance = intval($_POST['tolerance']);
            $points = intval($_POST['points']);
            
            $stmt = $conn->prepare("UPDATE data_questions SET level_id=?, question_text=?, correct_answer=?, unit=?, hint=?, tolerance=?, points=? WHERE data_question_id=?");
            $stmt->bind_param("isssiii", $level_id, $question_text, $correct_answer, $unit, $hint, $tolerance, $points, $data_question_id);
            
            if ($stmt->execute()) {
                $success = "Soal tebak data berhasil diupdate!";
            } else {
                $error = "Gagal mengupdate soal: " . $conn->error;
            }
        }
        
        if ($action === 'delete') {
            $data_question_id = intval($_POST['question_id']);
            $stmt = $conn->prepare("DELETE FROM data_questions WHERE data_question_id=?");
            $stmt->bind_param("i", $data_question_id);
            
            if ($stmt->execute()) {
                $success = "Soal tebak data berhasil dihapus!";
            } else {
                $error = "Gagal menghapus soal: " . $conn->error;
            }
        }
    }
    
    if ($type === 'word') {
        if ($action === 'add') {
            $level_id = intval($_POST['level_id']);
            $word_text = strtoupper(sanitize($_POST['word_text']));
            $hint = sanitize($_POST['hint']);
            $points = intval($_POST['points']);
            
            $stmt = $conn->prepare("INSERT INTO word_questions (level_id, word_text, hint, points) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("issi", $level_id, $word_text, $hint, $points);
            
            if ($stmt->execute()) {
                $success = "Kata berhasil ditambahkan!";
            } else {
                $error = "Gagal menambahkan kata: " . $conn->error;
            }
        }
        
        if ($action === 'edit') {
            $word_question_id = intval($_POST['question_id']);
            $level_id = intval($_POST['level_id']);
            $word_text = strtoupper(sanitize($_POST['word_text']));
            $hint = sanitize($_POST['hint']);
            $points = intval($_POST['points']);
            
            $stmt = $conn->prepare("UPDATE word_questions SET level_id=?, word_text=?, hint=?, points=? WHERE word_question_id=?");
            $stmt->bind_param("issii", $level_id, $word_text, $hint, $points, $word_question_id);
            
            if ($stmt->execute()) {
                $success = "Kata berhasil diupdate!";
            } else {
                $error = "Gagal mengupdate kata: " . $conn->error;
            }
        }
        
        if ($action === 'delete') {
            $word_question_id = intval($_POST['question_id']);
            $stmt = $conn->prepare("DELETE FROM word_questions WHERE word_question_id=?");
            $stmt->bind_param("i", $word_question_id);
            
            if ($stmt->execute()) {
                $success = "Kata berhasil dihapus!";
            } else {
                $error = "Gagal menghapus kata: " . $conn->error;
            }
        }
    }
}

// Fetch levels for filter
$levels_list = $conn->query("SELECT l.level_id, l.level_name, g.game_name FROM levels l JOIN games g ON l.game_id = g.game_id ORDER BY g.game_name, l.level_number");

// Fetch questions based on type and level
$questions = [];
if ($selected_level > 0) {
    if ($question_type === 'quiz') {
        $stmt = $conn->prepare("SELECT * FROM questions WHERE level_id = ? ORDER BY question_id");
        $stmt->bind_param("i", $selected_level);
        $stmt->execute();
        $questions = $stmt->get_result();
    } elseif ($question_type === 'data') {
        $stmt = $conn->prepare("SELECT * FROM data_questions WHERE level_id = ? ORDER BY data_question_id");
        $stmt->bind_param("i", $selected_level);
        $stmt->execute();
        $questions = $stmt->get_result();
    } elseif ($question_type === 'word') {
        $stmt = $conn->prepare("SELECT * FROM word_questions WHERE level_id = ? ORDER BY word_question_id");
        $stmt->bind_param("i", $selected_level);
        $stmt->execute();
        $questions = $stmt->get_result();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Soal - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/games.css">
    <style>
        .admin-container { max-width: 1400px; margin: 40px auto; padding: 20px; }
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
        .filter-section { background: white; padding: 20px; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; gap: 15px; flex-wrap: wrap; align-items: center; }
        .table-container { background: white; border-radius: 12px; overflow-x: auto; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; min-width: 800px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { background: var(--light-cream); font-weight: 700; color: var(--dark); white-space: nowrap; }
        tr:hover { background: #f9fafb; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 9999; align-items: center; justify-content: center; overflow-y: auto; }
        .modal.show { display: flex; }
        .modal-content { background: white; padding: 30px; border-radius: 12px; max-width: 700px; width: 90%; max-height: 90vh; overflow-y: auto; margin: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--dark); }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 1rem; }
        .form-group textarea { min-height: 100px; resize: vertical; }
        .form-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
        .tab-buttons { display: flex; gap: 10px; margin-bottom: 20px; }
        .tab-btn { padding: 12px 24px; border: 2px solid var(--accent); background: white; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .tab-btn.active { background: var(--primary); color: white; border-color: var(--primary); }
    </style>
</head>
<body>
    <div class="animated-bg"></div>
    <div class="admin-container">
        <div class="page-header">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                <div>
                    <h1>📝 Kelola Soal</h1>
                    <p style="color: #6b7280; margin-top: 5px;">Kelola soal untuk quiz, tebak data, dan tebak kata</p>
                </div>
                <div>
                    <button onclick="openAddModal()" class="btn btn-primary">➕ Tambah Soal</button>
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
            <form method="GET" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <label style="font-weight: 600;">Tipe Soal:</label>
                <select name="type" style="padding: 10px; border-radius: 8px; border: 2px solid #e5e7eb;">
                    <option value="quiz" <?php echo $question_type === 'quiz' ? 'selected' : ''; ?>>Quiz (Multiple Choice)</option>
                    <option value="data" <?php echo $question_type === 'data' ? 'selected' : ''; ?>>Tebak Data (Angka)</option>
                    <option value="word" <?php echo $question_type === 'word' ? 'selected' : ''; ?>>Tebak Kata (Hangman)</option>
                </select>
                
                <label style="font-weight: 600;">Level:</label>
                <select name="level_id" style="padding: 10px; border-radius: 8px; border: 2px solid #e5e7eb;">
                    <option value="0">-- Pilih Level --</option>
                    <?php 
                    $levels_list2 = $conn->query("SELECT l.level_id, l.level_name, g.game_name FROM levels l JOIN games g ON l.game_id = g.game_id ORDER BY g.game_name, l.level_number");
                    while ($level = $levels_list2->fetch_assoc()): 
                    ?>
                        <option value="<?php echo $level['level_id']; ?>" <?php echo $selected_level == $level['level_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($level['game_name'] . ' - ' . $level['level_name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                
                <button type="submit" class="btn btn-primary">🔍 Tampilkan</button>
            </form>
        </div>

        <?php if ($selected_level > 0): ?>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <?php if ($question_type === 'quiz'): ?>
                            <th>Pertanyaan</th>
                            <th>Pilihan</th>
                            <th>Jawaban</th>
                            <th>Poin</th>
                        <?php elseif ($question_type === 'data'): ?>
                            <th>Pertanyaan</th>
                            <th>Jawaban</th>
                            <th>Unit</th>
                            <th>Toleransi</th>
                            <th>Poin</th>
                        <?php elseif ($question_type === 'word'): ?>
                            <th>Kata</th>
                            <th>Petunjuk</th>
                            <th>Poin</th>
                        <?php endif; ?>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($q = $questions->fetch_assoc()): ?>
                    <tr>
                        <?php if ($question_type === 'quiz'): ?>
                            <td><?php echo $q['question_id']; ?></td>
                            <td style="max-width: 300px;"><?php echo substr(htmlspecialchars($q['question_text']), 0, 80); ?>...</td>
                            <td style="font-size: 0.85rem;">
                                A: <?php echo substr(htmlspecialchars($q['option_a']), 0, 20); ?>...<br>
                                B: <?php echo substr(htmlspecialchars($q['option_b']), 0, 20); ?>...
                            </td>
                            <td><strong><?php echo $q['correct_answer']; ?></strong></td>
                            <td><?php echo $q['points']; ?></td>
                        <?php elseif ($question_type === 'data'): ?>
                            <td><?php echo $q['data_question_id']; ?></td>
                            <td style="max-width: 300px;"><?php echo substr(htmlspecialchars($q['question_text']), 0, 80); ?>...</td>
                            <td><strong><?php echo htmlspecialchars($q['correct_answer']); ?></strong></td>
                            <td><?php echo htmlspecialchars($q['unit']); ?></td>
                            <td>±<?php echo $q['tolerance']; ?></td>
                            <td><?php echo $q['points']; ?></td>
                        <?php elseif ($question_type === 'word'): ?>
                            <td><?php echo $q['word_question_id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($q['word_text']); ?></strong></td>
                            <td style="max-width: 300px;"><?php echo substr(htmlspecialchars($q['hint']), 0, 80); ?></td>
                            <td><?php echo $q['points']; ?></td>
                        <?php endif; ?>
                        <td>
                            <button onclick='editQuestion(<?php echo json_encode($q); ?>, "<?php echo $question_type; ?>")' class="btn btn-warning" style="padding: 6px 12px;">✏️</button>
                            <button onclick="deleteQuestion(<?php echo $question_type === 'quiz' ? $q['question_id'] : ($question_type === 'data' ? $q['data_question_id'] : $q['word_question_id']); ?>, '<?php echo $question_type; ?>')" class="btn btn-danger" style="padding: 6px 12px;">🗑️</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <div style="background: white; padding: 40px; border-radius: 12px; text-align: center; color: #6b7280;">
                <h3>Pilih level untuk menampilkan soal</h3>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal (will change form fields based on type) -->
    <div class="modal" id="questionModal">
        <div class="modal-content">
            <h2 id="modalTitle">Tambah Soal</h2>
            <form method="POST" id="questionForm">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="type" id="formType" value="<?php echo $question_type; ?>">
                <input type="hidden" name="question_id" id="questionId">
                
                <div class="form-group">
                    <label>Level *</label>
                    <select name="level_id" id="questionLevelId" required>
                        <?php 
                        $levels_list3 = $conn->query("SELECT l.level_id, l.level_name, g.game_name FROM levels l JOIN games g ON l.game_id = g.game_id ORDER BY g.game_name, l.level_number");
                        while ($level = $levels_list3->fetch_assoc()): 
                        ?>
                            <option value="<?php echo $level['level_id']; ?>" <?php echo $selected_level == $level['level_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($level['game_name'] . ' - ' . $level['level_name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div id="quizFields" style="display: <?php echo $question_type === 'quiz' ? 'block' : 'none'; ?>;">
                    <div class="form-group">
                        <label>Pertanyaan *</label>
                        <textarea name="question_text" id="quizQuestionText"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Pilihan A *</label>
                        <input type="text" name="option_a" id="quizOptionA">
                    </div>
                    <div class="form-group">
                        <label>Pilihan B *</label>
                        <input type="text" name="option_b" id="quizOptionB">
                    </div>
                    <div class="form-group">
                        <label>Pilihan C *</label>
                        <input type="text" name="option_c" id="quizOptionC">
                    </div>
                    <div class="form-group">
                        <label>Pilihan D *</label>
                        <input type="text" name="option_d" id="quizOptionD">
                    </div>
                    <div class="form-group">
                        <label>Jawaban Benar *</label>
                        <select name="correct_answer" id="quizCorrectAnswer">
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Penjelasan</label>
                        <textarea name="explanation" id="quizExplanation"></textarea>
                    </div>
                </div>
                
                <div id="dataFields" style="display: <?php echo $question_type === 'data' ? 'block' : 'none'; ?>;">
                    <div class="form-group">
                        <label>Pertanyaan *</label>
                        <textarea name="question_text" id="dataQuestionText"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Jawaban (angka) *</label>
                        <input type="text" name="correct_answer" id="dataCorrectAnswer">
                    </div>
                    <div class="form-group">
                        <label>Unit</label>
                        <input type="text" name="unit" id="dataUnit" placeholder="juta jiwa, km², dll">
                    </div>
                    <div class="form-group">
                        <label>Petunjuk</label>
                        <textarea name="hint" id="dataHint"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Toleransi (±)</label>
                        <input type="number" name="tolerance" id="dataTolerance" value="5">
                    </div>
                </div>
                
                <div id="wordFields" style="display: <?php echo $question_type === 'word' ? 'block' : 'none'; ?>;">
                    <div class="form-group">
                        <label>Kata (akan otomatis UPPERCASE) *</label>
                        <input type="text" name="word_text" id="wordText">
                    </div>
                    <div class="form-group">
                        <label>Petunjuk *</label>
                        <textarea name="hint" id="wordHint"></textarea>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Poin</label>
                    <input type="number" name="points" id="questionPoints" value="10">
                </div>
                
                <div class="form-actions">
                    <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-success">💾 Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Form -->
    <form method="POST" id="deleteForm" style="display: none;">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="type" id="deleteType">
        <input type="hidden" name="question_id" id="deleteQuestionId">
    </form>

    <script>
        const currentType = '<?php echo $question_type; ?>';
        
        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Tambah Soal';
            document.getElementById('formAction').value = 'add';
            document.getElementById('formType').value = currentType;
            document.getElementById('questionForm').reset();
            showFieldsForType(currentType);
            document.getElementById('questionModal').classList.add('show');
        }

        function editQuestion(q, type) {
            document.getElementById('modalTitle').textContent = 'Edit Soal';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('formType').value = type;
            
            if (type === 'quiz') {
                document.getElementById('questionId').value = q.question_id;
                document.getElementById('questionLevelId').value = q.level_id;
                document.getElementById('quizQuestionText').value = q.question_text;
                document.getElementById('quizOptionA').value = q.option_a;
                document.getElementById('quizOptionB').value = q.option_b;
                document.getElementById('quizOptionC').value = q.option_c;
                document.getElementById('quizOptionD').value = q.option_d;
                document.getElementById('quizCorrectAnswer').value = q.correct_answer;
                document.getElementById('quizExplanation').value = q.explanation;
                document.getElementById('questionPoints').value = q.points;
            } else if (type === 'data') {
                document.getElementById('questionId').value = q.data_question_id;
                document.getElementById('questionLevelId').value = q.level_id;
                document.getElementById('dataQuestionText').value = q.question_text;
                document.getElementById('dataCorrectAnswer').value = q.correct_answer;
                document.getElementById('dataUnit').value = q.unit;
                document.getElementById('dataHint').value = q.hint;
                document.getElementById('dataTolerance').value = q.tolerance;
                document.getElementById('questionPoints').value = q.points;
            } else if (type === 'word') {
                document.getElementById('questionId').value = q.word_question_id;
                document.getElementById('questionLevelId').value = q.level_id;
                document.getElementById('wordText').value = q.word_text;
                document.getElementById('wordHint').value = q.hint;
                document.getElementById('questionPoints').value = q.points;
            }
            
            showFieldsForType(type);
            document.getElementById('questionModal').classList.add('show');
        }

        function showFieldsForType(type) {
            document.getElementById('quizFields').style.display = type === 'quiz' ? 'block' : 'none';
            document.getElementById('dataFields').style.display = type === 'data' ? 'block' : 'none';
            document.getElementById('wordFields').style.display = type === 'word' ? 'block' : 'none';
        }

        function closeModal() {
            document.getElementById('questionModal').classList.remove('show');
        }

        function deleteQuestion(id, type) {
            if (confirm('Yakin ingin menghapus soal ini?')) {
                document.getElementById('deleteType').value = type;
                document.getElementById('deleteQuestionId').value = id;
                document.getElementById('deleteForm').submit();
            }
        }

        document.getElementById('questionModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>
</body>
</html>
