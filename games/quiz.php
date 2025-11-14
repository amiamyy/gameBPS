<?php
require_once '../config/config.php';

// allow guest play: user_id = 0 for guest
$user_id = isLoggedIn() ? $_SESSION['user_id'] : 0;
$game_id = isset($_GET['game_id']) ? intval($_GET['game_id']) : 1;

// Get game info
$game_query = "SELECT * FROM games WHERE game_id = ?";
$stmt = $conn->prepare($game_query);
$stmt->bind_param("i", $game_id);
$stmt->execute();
$game = $stmt->get_result()->fetch_assoc();

if (!$game) {
    die("Game tidak ditemukan!");
}

// Get user's highest level (only for logged-in users)
if ($user_id > 0) {
    $progress_query = "SELECT MAX(highest_level) as max_level FROM user_progress 
                       WHERE user_id = ? AND game_id = ?";
    $stmt = $conn->prepare($progress_query);
    $stmt->bind_param("ii", $user_id, $game_id);
    $stmt->execute();
    $progress = $stmt->get_result()->fetch_assoc();
    $highest_level = $progress['max_level'] ?? 1;
} else {
    $highest_level = 1;
}

// Get selected level or default to 1
$selected_level = isset($_GET['level']) ? intval($_GET['level']) : 1;

// Check if user can access this level
if ($selected_level > $highest_level && $selected_level > 1) {
    $selected_level = $highest_level;
}

// Get level info
$level_query = "SELECT * FROM levels WHERE game_id = ? AND level_number = ?";
$stmt = $conn->prepare($level_query);
$stmt->bind_param("ii", $game_id, $selected_level);
$stmt->execute();
$level = $stmt->get_result()->fetch_assoc();

if (!$level) {
    die("Level tidak ditemukan!");
}

// Get questions for this level
$questions_query = "SELECT * FROM questions WHERE level_id = ? ORDER BY RAND()";
$stmt = $conn->prepare($questions_query);
$stmt->bind_param("i", $level['level_id']);
$stmt->execute();
$questions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get all levels for this game
$all_levels_query = "SELECT * FROM levels WHERE game_id = ? ORDER BY level_number";
$stmt = $conn->prepare($all_levels_query);
$stmt->bind_param("i", $game_id);
$stmt->execute();
$all_levels = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($game['game_name']); ?> - Level <?php echo $selected_level; ?></title>
    <link rel="stylesheet" href="../assets/css/quiz.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Background -->
    <div class="animated-bg"></div>

    <!-- Game Container -->
    <div class="game-container">
        <!-- Header -->
        <header class="game-header">
            <a href="../pages/games.php" class="btn-back">← Kembali</a>
            <div class="game-info">
                <h2><?php echo htmlspecialchars($game['game_name']); ?></h2>
                <p>Level <?php echo $selected_level; ?>: <?php echo htmlspecialchars($level['level_name']); ?></p>
            </div>
            <div class="timer-display">
                <span id="timer">⏱️ <span id="time"><?php echo $level['time_limit']; ?></span>s</span>
            </div>
        </header>

        <!-- Level Selection -->
        <div class="level-selector">
            <h3>Pilih Level:</h3>
            <div class="level-buttons">
                <?php foreach ($all_levels as $lvl): 
                    $is_locked = $lvl['level_number'] > $highest_level;
                    $is_active = $lvl['level_number'] == $selected_level;
                ?>
                <a href="?game_id=<?php echo $game_id; ?>&level=<?php echo $lvl['level_number']; ?>" 
                   class="level-btn <?php echo $is_active ? 'active' : ''; ?> <?php echo $is_locked ? 'locked' : ''; ?>"
                   <?php echo $is_locked ? 'onclick="return false;"' : ''; ?>>
                    <?php echo $is_locked ? '🔒' : '⭐'; ?> Level <?php echo $lvl['level_number']; ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Character with Bubble -->
        <div class="character-section">
            <div class="character">😊</div>
            <div class="bubble-chat">
                <p id="character-message">Siap untuk tantangan? Semangat! 💪</p>
            </div>
        </div>

        <!-- Score Display -->
        <div class="score-display">
            <div class="score-item">
                <span class="label">Pertanyaan:</span>
                <span class="value"><span id="current-question">0</span> / <span id="total-questions"><?php echo count($questions); ?></span></span>
            </div>
            <div class="score-item">
                <span class="label">Skor:</span>
                <span class="value" id="score">0</span>
            </div>
        </div>

        <!-- Quiz Container -->
        <div id="quiz-container">
            <!-- Start Screen -->
            <div id="start-screen" class="screen active">
                <div class="start-content">
                    <div class="game-icon">❓</div>
                    <h1>Siap Bermain?</h1>
                    <div class="level-details">
                        <p><strong>Level:</strong> <?php echo htmlspecialchars($level['level_name']); ?></p>
                        <p><strong>Jumlah Soal:</strong> <?php echo count($questions); ?> pertanyaan</p>
                        <p><strong>Waktu:</strong> <?php echo $level['time_limit']; ?> detik</p>
                        <p><strong>Passing Score:</strong> <?php echo $level['passing_score']; ?>%</p>
                    </div>
                    <button onclick="startQuiz()" class="btn-start">🚀 Mulai Quiz</button>
                </div>
            </div>

            <!-- Question Screen -->
            <div id="question-screen" class="screen">
                <div class="progress-bar">
                    <div id="progress-fill" class="progress-fill"></div>
                </div>
                
                <div class="question-card">
                    <h2 id="question-text"></h2>
                    <div class="options" id="options-container"></div>
                </div>
            </div>

            <!-- Result Screen -->
            <div id="result-screen" class="screen">
                <div class="result-content">
                    <div id="result-icon" class="result-icon"></div>
                    <h1 id="result-title"></h1>
                    <div class="result-stats">
                        <div class="result-stat">
                            <span class="stat-label">Skor Akhir</span>
                            <span class="stat-value" id="final-score">0</span>
                        </div>
                        <div class="result-stat">
                            <span class="stat-label">Benar</span>
                            <span class="stat-value" id="correct-answers">0</span>
                        </div>
                        <div class="result-stat">
                            <span class="stat-label">Salah</span>
                            <span class="stat-value" id="wrong-answers">0</span>
                        </div>
                        <div class="result-stat">
                            <span class="stat-label">Persentase</span>
                            <span class="stat-value" id="percentage">0%</span>
                        </div>
                    </div>
                    <div class="result-actions">
                        <button onclick="location.reload()" class="btn-action">🔄 Main Lagi</button>
                        <a href="../pages/games.php" class="btn-action">🏠 Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Game data from PHP
        const questions = <?php echo json_encode($questions); ?>;
        const gameId = <?php echo $game_id; ?>;
        const levelId = <?php echo $level['level_id']; ?>;
        const userId = <?php echo $user_id; ?>;
        const passingScore = <?php echo $level['passing_score']; ?>;
        const timeLimit = <?php echo $level['time_limit']; ?>;
        const currentLevelNumber = <?php echo $selected_level; ?>;
        const highestLevel = <?php echo $highest_level; ?>;
        
        let currentQuestion = 0;
        let score = 0;
        let correctAnswers = 0;
        let wrongAnswers = 0;
        let timeRemaining = timeLimit;
        let timerInterval;

        function startQuiz() {
            document.getElementById('start-screen').classList.remove('active');
            document.getElementById('question-screen').classList.add('active');
            showQuestion();
            startTimer();
        }

        function startTimer() {
            timerInterval = setInterval(() => {
                timeRemaining--;
                document.getElementById('time').textContent = timeRemaining;
                
                if (timeRemaining <= 0) {
                    clearInterval(timerInterval);
                    endQuiz();
                }
            }, 1000);
        }

        function showQuestion() {
            if (currentQuestion >= questions.length) {
                endQuiz();
                return;
            }

            const question = questions[currentQuestion];
            const progress = ((currentQuestion + 1) / questions.length) * 100;
            
            document.getElementById('progress-fill').style.width = progress + '%';
            document.getElementById('current-question').textContent = currentQuestion + 1;
            document.getElementById('question-text').textContent = question.question_text;
            
            const optionsContainer = document.getElementById('options-container');
            optionsContainer.innerHTML = '';
            
            const options = ['A', 'B', 'C', 'D'];
            options.forEach(opt => {
                const button = document.createElement('button');
                button.className = 'option-btn';
                button.innerHTML = `<span class="option-letter">${opt}</span> ${question['option_' + opt.toLowerCase()]}`;
                button.onclick = () => checkAnswer(opt, question.correct_answer, question.explanation, question.points);
                optionsContainer.appendChild(button);
            });

            updateCharacterMessage();
        }

        function checkAnswer(selected, correct, explanation, points) {
            clearInterval(timerInterval);
            
            const buttons = document.querySelectorAll('.option-btn');
            buttons.forEach(btn => btn.disabled = true);
            
            const isCorrect = selected === correct;
            
            buttons.forEach(btn => {
                const letter = btn.querySelector('.option-letter').textContent;
                if (letter === correct) {
                    btn.classList.add('correct');
                }
                if (letter === selected && !isCorrect) {
                    btn.classList.add('wrong');
                }
            });

            if (isCorrect) {
                score += points;
                correctAnswers++;
                updateCharacterMessage(true);
            } else {
                wrongAnswers++;
                updateCharacterMessage(false);
            }
            
            document.getElementById('score').textContent = score;

            // Show explanation
            const explanationDiv = document.createElement('div');
            explanationDiv.className = 'explanation ' + (isCorrect ? 'correct' : 'wrong');
            explanationDiv.innerHTML = `
                <strong>${isCorrect ? '✅ Benar!' : '❌ Salah!'}</strong><br>
                ${explanation}
            `;
            document.querySelector('.question-card').appendChild(explanationDiv);

            setTimeout(() => {
                currentQuestion++;
                document.querySelector('.explanation').remove();
                buttons.forEach(btn => {
                    btn.disabled = false;
                    btn.classList.remove('correct', 'wrong');
                });
                showQuestion();
                if (currentQuestion < questions.length) {
                    startTimer();
                }
            }, 3000);
        }

        function updateCharacterMessage(isCorrect = null) {
            const messages = {
                start: ["Ayo kita mulai! 🚀", "Kamu pasti bisa! 💪", "Fokus dan teliti ya! 🎯"],
                correct: ["Keren! Jawabanmu benar! 🎉", "Hebat! Lanjutkan! ⭐", "Bagus sekali! 👏"],
                wrong: ["Jangan menyerah! Coba lagi! 💪", "Tidak apa-apa, terus belajar! 📚", "Yuk semangat lagi! 🔥"]
            };
            
            let messageArray;
            if (isCorrect === true) messageArray = messages.correct;
            else if (isCorrect === false) messageArray = messages.wrong;
            else messageArray = messages.start;
            
            const message = messageArray[Math.floor(Math.random() * messageArray.length)];
            document.getElementById('character-message').textContent = message;
        }

        function endQuiz() {
            clearInterval(timerInterval);
            
            const totalQuestions = questions.length;
            const percentage = Math.round((correctAnswers / totalQuestions) * 100);
            const passed = percentage >= passingScore;
            const timeTaken = timeLimit - timeRemaining;
            
            // Save score to database
            saveScore(score, timeTaken, passed);
            
            document.getElementById('question-screen').classList.remove('active');
            document.getElementById('result-screen').classList.add('active');
            
            document.getElementById('result-icon').textContent = passed ? '🎉' : '😔';
            document.getElementById('result-title').textContent = passed ? 'Selamat! Kamu Lulus!' : 'Hampir Berhasil!';
            document.getElementById('final-score').textContent = score;
            document.getElementById('correct-answers').textContent = correctAnswers;
            document.getElementById('wrong-answers').textContent = wrongAnswers;
            document.getElementById('percentage').textContent = percentage + '%';
            
            if (passed) {
                document.querySelector('.result-content').classList.add('passed');
            }
        }

        function saveScore(finalScore, timeTaken, passed) {
            const formData = new FormData();
            formData.append('user_id', userId);
            formData.append('game_id', gameId);
            formData.append('level_id', levelId);
            formData.append('score', finalScore);
            formData.append('time_taken', timeTaken);
            formData.append('passed', passed ? 1 : 0);
            formData.append('current_level', currentLevelNumber);

            fetch('../includes/save_score.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Score saved successfully!');
                    if (data.level_unlocked) {
                        alert('🎊 Selamat! Level ' + data.new_level + ' telah terbuka!');
                    }
                }
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
</body>
</html>
