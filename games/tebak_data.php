<?php
require_once '../config/config.php';

// allow guest play
$user_id = isLoggedIn() ? $_SESSION['user_id'] : 0;
$game_id = isset($_GET['game_id']) ? intval($_GET['game_id']) : 2;

// Get game info
$game_query = "SELECT * FROM games WHERE game_id = ?";
$stmt = $conn->prepare($game_query);
$stmt->bind_param("i", $game_id);
$stmt->execute();
$game = $stmt->get_result()->fetch_assoc();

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

$selected_level = isset($_GET['level']) ? intval($_GET['level']) : 1;
if ($selected_level > $highest_level && $selected_level > 1) {
    $selected_level = $highest_level;
}

// Get level info
$level_query = "SELECT * FROM levels WHERE game_id = ? AND level_number = ?";
$stmt = $conn->prepare($level_query);
$stmt->bind_param("ii", $game_id, $selected_level);
$stmt->execute();
$level = $stmt->get_result()->fetch_assoc();

// Get data questions for this level
$questions_query = "SELECT * FROM data_questions WHERE level_id = ? ORDER BY RAND()";
$stmt = $conn->prepare($questions_query);
$stmt->bind_param("i", $level['level_id']);
$stmt->execute();
$questions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($game['game_name']); ?></title>
    <link rel="stylesheet" href="../assets/css/quiz.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        .guess-input {
            width: 100%;
            padding: 20px;
            font-size: 1.5rem;
            border: 3px solid #e2e8f0;
            border-radius: 15px;
            text-align: center;
            font-weight: 700;
            margin-bottom: 20px;
            font-family: 'Poppins', sans-serif;
        }
        .guess-input:focus {
            outline: none;
            border-color: var(--primary);
        }
        .btn-submit {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.4);
        }
        .hint-box {
            background: #fef3c7;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            border: 2px solid #f59e0b;
        }
        .hint-box strong {
            color: #92400e;
        }
        .unit-badge {
            display: inline-block;
            background: var(--primary);
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            margin-bottom: 20px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="animated-bg"></div>
    <div class="game-container">
        <header class="game-header">
            <a href="../pages/games.php" class="btn-back">← Kembali</a>
            <div class="game-info">
                <h2>🎯 <?php echo htmlspecialchars($game['game_name']); ?></h2>
                <p>Level <?php echo $selected_level; ?></p>
            </div>
            <div class="timer-display">
                <span id="timer">⏱️ <span id="time"><?php echo $level['time_limit']; ?></span>s</span>
            </div>
        </header>

        <div class="character-section">
            <div class="character">🎯</div>
            <div class="bubble-chat">
                <p id="character-message">Tebak angka dengan tepat! 🎲</p>
            </div>
        </div>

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

        <div id="quiz-container">
            <div id="start-screen" class="screen active">
                <div class="start-content">
                    <div class="game-icon">🎯</div>
                    <h1>Tebak Data Indonesia!</h1>
                    <div class="level-details">
                        <p><strong>Level:</strong> <?php echo htmlspecialchars($level['level_name']); ?></p>
                        <p><strong>Jumlah Soal:</strong> <?php echo count($questions); ?> pertanyaan</p>
                        <p><strong>Waktu:</strong> <?php echo $level['time_limit']; ?> detik</p>
                        <p><strong>Cara Bermain:</strong> Tebak angka statistik dengan akurat!</p>
                    </div>
                    <button onclick="startGame()" class="btn-start">🚀 Mulai Bermain</button>
                </div>
            </div>

            <div id="question-screen" class="screen">
                <div class="progress-bar">
                    <div id="progress-fill" class="progress-fill"></div>
                </div>
                <div class="question-card">
                    <h2 id="question-text"></h2>
                    <div class="unit-badge" id="unit-badge"></div>
                    <div class="hint-box">
                        <strong>💡 Hint:</strong> <span id="hint-text"></span>
                    </div>
                    <input type="number" id="guess-input" class="guess-input" placeholder="Masukkan tebakanmu...">
                    <button onclick="submitAnswer()" class="btn-submit">✓ Submit Jawaban</button>
                </div>
            </div>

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
                            <span class="stat-label">Akurasi</span>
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
        const questions = <?php echo json_encode($questions); ?>;
        const gameId = <?php echo $game_id; ?>;
        const levelId = <?php echo $level['level_id']; ?>;
        const userId = <?php echo $user_id; ?>;
        const timeLimit = <?php echo $level['time_limit']; ?>;
        const passingScore = <?php echo $level['passing_score']; ?>;
        const currentLevelNumber = <?php echo $selected_level; ?>;
        
        let currentQuestion = 0;
        let score = 0;
        let correctAnswers = 0;
        let wrongAnswers = 0;
        let timeRemaining = timeLimit;
        let timerInterval;

        function startGame() {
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
                    endGame();
                }
            }, 1000);
        }

        function showQuestion() {
            if (currentQuestion >= questions.length) {
                endGame();
                return;
            }

            const question = questions[currentQuestion];
            const progress = ((currentQuestion + 1) / questions.length) * 100;
            
            document.getElementById('progress-fill').style.width = progress + '%';
            document.getElementById('current-question').textContent = currentQuestion + 1;
            document.getElementById('question-text').textContent = question.question_text;
            document.getElementById('unit-badge').textContent = question.unit || '';
            document.getElementById('hint-text').textContent = question.hint;
            document.getElementById('guess-input').value = '';
            document.getElementById('guess-input').focus();
        }

        function submitAnswer() {
            clearInterval(timerInterval);
            
            const question = questions[currentQuestion];
            const userAnswer = parseFloat(document.getElementById('guess-input').value);
            const correctAnswer = parseFloat(question.correct_answer);
            const tolerance = parseFloat(question.tolerance || 0);
            
            const difference = Math.abs(userAnswer - correctAnswer);
            const isCorrect = difference <= tolerance;
            
            if (isCorrect) {
                score += parseInt(question.points);
                correctAnswers++;
                showFeedback(true, `Benar! Jawabannya adalah ${correctAnswer} ${question.unit}`);
            } else {
                wrongAnswers++;
                showFeedback(false, `Jawaban yang benar adalah ${correctAnswer} ${question.unit}. Tebakanmu: ${userAnswer}`);
            }
            
            document.getElementById('score').textContent = score;
            
            setTimeout(() => {
                currentQuestion++;
                document.querySelector('.explanation').remove();
                showQuestion();
                if (currentQuestion < questions.length) {
                    startTimer();
                }
            }, 3000);
        }

        function showFeedback(isCorrect, message) {
            const explanation = document.createElement('div');
            explanation.className = 'explanation ' + (isCorrect ? 'correct' : 'wrong');
            explanation.innerHTML = `<strong>${isCorrect ? '✅ Benar!' : '❌ Salah!'}</strong><br>${message}`;
            document.querySelector('.question-card').appendChild(explanation);
        }

        function endGame() {
            clearInterval(timerInterval);
            
            const totalQuestions = questions.length;
            const percentage = Math.round((correctAnswers / totalQuestions) * 100);
            const passed = percentage >= passingScore;
            const timeTaken = timeLimit - timeRemaining;
            
            saveScore(score, timeTaken, passed);
            
            document.getElementById('question-screen').classList.remove('active');
            document.getElementById('result-screen').classList.add('active');
            
            document.getElementById('result-icon').textContent = passed ? '🎉' : '😔';
            document.getElementById('result-title').textContent = passed ? 'Luar Biasa!' : 'Hampir Berhasil!';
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
            });
        }

        // Allow Enter key to submit
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('guess-input');
            if (input) {
                input.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        submitAnswer();
                    }
                });
            }
        });
    </script>
</body>
</html>
