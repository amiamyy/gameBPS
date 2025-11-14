<?php
require_once '../config/config.php';

// Guest support
$user_id = isLoggedIn() ? $_SESSION['user_id'] : 0;
$game_id = isset($_GET['game_id']) ? intval($_GET['game_id']) : 5; // default game_id for quick_math
$level_id = isset($_GET['level_id']) ? intval($_GET['level_id']) : 1;

// Level configuration
$levels = [
    1 => ['name' => 'Mudah', 'questions' => 10, 'time_limit' => 60, 'max_number' => 20, 'operations' => ['+', '-']],
    2 => ['name' => 'Sedang', 'questions' => 15, 'time_limit' => 90, 'max_number' => 50, 'operations' => ['+', '-', '*']],
    3 => ['name' => 'Sulit', 'questions' => 20, 'time_limit' => 120, 'max_number' => 100, 'operations' => ['+', '-', '*', '/']]
];

$current_level = $levels[$level_id] ?? $levels[1];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hitung Cepat - Level <?php echo htmlspecialchars($current_level['name']); ?></title>
    <link rel="stylesheet" href="../assets/css/quiz.css">
    <style>
        .math-container { 
            max-width: 800px; 
            margin: 60px auto; 
            background: white; 
            padding: 40px; 
            border-radius: 16px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.08); 
        }
        .timer-bar {
            height: 8px;
            background: var(--light-cream);
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 20px;
        }
        .timer-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            transition: width 0.1s linear;
        }
        .question-box {
            background: var(--light-cream);
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            margin: 20px 0;
        }
        .question-text {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 20px;
        }
        .answer-input {
            width: 200px;
            padding: 15px;
            font-size: 1.8rem;
            text-align: center;
            border: 3px solid var(--accent);
            border-radius: 12px;
            font-weight: 600;
        }
        .stats-row {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
            gap: 15px;
        }
        .stat-box {
            flex: 1;
            background: var(--light-cream);
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }
        .stat-label { font-size: 0.9rem; color: #64748b; }
        .stat-value { font-size: 1.8rem; font-weight: 700; color: var(--primary); }
        .result-card {
            background: var(--light-cream);
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            display: none;
        }
        .result-card.show { display: block; }
        .score-big { font-size: 3rem; font-weight: 700; color: var(--primary); margin: 20px 0; }
    </style>
</head>
<body>
    <div class="animated-bg"></div>
    <div class="container">
        <div class="math-container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h1>⚡ Hitung Cepat</h1>
                <span style="background: var(--primary); color: white; padding: 8px 16px; border-radius: 20px; font-weight: 600;">
                    Level <?php echo htmlspecialchars($current_level['name']); ?>
                </span>
            </div>

            <!-- Timer Bar -->
            <div class="timer-bar">
                <div class="timer-fill" id="timerFill"></div>
            </div>

            <!-- Stats -->
            <div class="stats-row">
                <div class="stat-box">
                    <div class="stat-label">⏱️ Waktu</div>
                    <div class="stat-value" id="timeDisplay">--</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">📝 Soal</div>
                    <div class="stat-value" id="questionCount">0/<?php echo $current_level['questions']; ?></div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">✅ Benar</div>
                    <div class="stat-value" id="correctCount">0</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">⭐ Skor</div>
                    <div class="stat-value" id="scoreDisplay">0</div>
                </div>
            </div>

            <!-- Question Box -->
            <div class="question-box" id="questionBox">
                <div class="question-text" id="questionText">Klik mulai untuk bermain</div>
                <input type="number" class="answer-input" id="answerInput" placeholder="?" disabled>
            </div>

            <!-- Controls -->
            <div style="display: flex; gap: 12px; justify-content: center;">
                <button id="startBtn" class="btn btn-primary" style="padding: 14px 28px;">▶️ Mulai</button>
                <button id="submitBtn" class="btn btn-success" style="padding: 14px 28px; display: none;">✓ Jawab</button>
                <button id="skipBtn" class="btn" style="padding: 14px 28px; display: none; background: #f3f4f6;">⏭️ Lewati</button>
                <a href="../pages/games.php" class="btn" style="padding: 14px 28px; background: #fff;">🏠 Kembali</a>
            </div>

            <!-- Result Card -->
            <div class="result-card" id="resultCard">
                <h2 id="resultTitle">🎉 Selesai!</h2>
                <div class="score-big" id="finalScore">0</div>
                <p id="resultMessage"></p>
                <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: center;">
                    <button id="retryBtn" class="btn btn-primary">🔄 Main Lagi</button>
                    <a href="../pages/games.php" class="btn" style="background: #fff;">🏠 Menu Utama</a>
                </div>
            </div>

            <div style="margin-top: 20px; text-align: center; font-size: 0.9rem; color: #64748b;">
                Mode: <?php echo $user_id > 0 ? 'User terdaftar' : 'Guest'; ?>
            </div>
        </div>
    </div>

    <script>
    (function(){
        const config = {
            userId: <?php echo $user_id; ?>,
            gameId: <?php echo $game_id; ?>,
            levelId: <?php echo $level_id; ?>,
            totalQuestions: <?php echo $current_level['questions']; ?>,
            timeLimit: <?php echo $current_level['time_limit']; ?>,
            maxNumber: <?php echo $current_level['max_number']; ?>,
            operations: <?php echo json_encode($current_level['operations']); ?>
        };

        let gameState = {
            started: false,
            currentQuestion: 0,
            correctAnswers: 0,
            score: 0,
            timeRemaining: config.timeLimit,
            currentAnswer: 0,
            startTime: 0
        };

        const elements = {
            startBtn: document.getElementById('startBtn'),
            submitBtn: document.getElementById('submitBtn'),
            skipBtn: document.getElementById('skipBtn'),
            retryBtn: document.getElementById('retryBtn'),
            answerInput: document.getElementById('answerInput'),
            questionText: document.getElementById('questionText'),
            questionBox: document.getElementById('questionBox'),
            resultCard: document.getElementById('resultCard'),
            timeDisplay: document.getElementById('timeDisplay'),
            questionCount: document.getElementById('questionCount'),
            correctCount: document.getElementById('correctCount'),
            scoreDisplay: document.getElementById('scoreDisplay'),
            timerFill: document.getElementById('timerFill'),
            finalScore: document.getElementById('finalScore'),
            resultTitle: document.getElementById('resultTitle'),
            resultMessage: document.getElementById('resultMessage')
        };

        let timerInterval;

        function generateQuestion() {
            const op = config.operations[Math.floor(Math.random() * config.operations.length)];
            let a = Math.floor(Math.random() * config.maxNumber) + 1;
            let b = Math.floor(Math.random() * config.maxNumber) + 1;
            let answer;

            switch(op) {
                case '+': answer = a + b; break;
                case '-': 
                    if (a < b) [a, b] = [b, a]; // ensure positive result
                    answer = a - b; 
                    break;
                case '*': 
                    a = Math.floor(Math.random() * Math.min(config.maxNumber / 5, 20)) + 1;
                    b = Math.floor(Math.random() * Math.min(config.maxNumber / 5, 20)) + 1;
                    answer = a * b; 
                    break;
                case '/':
                    b = Math.floor(Math.random() * 10) + 2;
                    answer = Math.floor(Math.random() * 15) + 1;
                    a = b * answer; // ensure clean division
                    break;
            }

            return { question: `${a} ${op} ${b}`, answer };
        }

        function startGame() {
            gameState = {
                started: true,
                currentQuestion: 0,
                correctAnswers: 0,
                score: 0,
                timeRemaining: config.timeLimit,
                currentAnswer: 0,
                startTime: Date.now()
            };

            elements.startBtn.style.display = 'none';
            elements.submitBtn.style.display = 'inline-block';
            elements.skipBtn.style.display = 'inline-block';
            elements.answerInput.disabled = false;
            elements.answerInput.value = '';
            elements.resultCard.classList.remove('show');
            elements.questionBox.style.display = 'block';

            nextQuestion();
            startTimer();
        }

        function nextQuestion() {
            if (gameState.currentQuestion >= config.totalQuestions) {
                endGame();
                return;
            }

            gameState.currentQuestion++;
            const q = generateQuestion();
            gameState.currentAnswer = q.answer;
            
            elements.questionText.textContent = q.question + ' = ?';
            elements.answerInput.value = '';
            elements.answerInput.focus();
            updateStats();
        }

        function submitAnswer() {
            const userAnswer = parseInt(elements.answerInput.value);
            if (isNaN(userAnswer)) return;

            if (userAnswer === gameState.currentAnswer) {
                gameState.correctAnswers++;
                gameState.score += 10;
                showFeedback(true);
            } else {
                showFeedback(false);
            }

            setTimeout(() => nextQuestion(), 500);
        }

        function skipQuestion() {
            showFeedback(false, true);
            setTimeout(() => nextQuestion(), 500);
        }

        function showFeedback(correct, skipped = false) {
            if (skipped) {
                elements.questionBox.style.background = '#f3f4f6';
            } else {
                elements.questionBox.style.background = correct ? '#86efac' : '#fca5a5';
            }
            setTimeout(() => {
                elements.questionBox.style.background = 'var(--light-cream)';
            }, 500);
        }

        function startTimer() {
            timerInterval = setInterval(() => {
                gameState.timeRemaining--;
                updateTimer();

                if (gameState.timeRemaining <= 0) {
                    endGame();
                }
            }, 1000);
        }

        function updateTimer() {
            const minutes = Math.floor(gameState.timeRemaining / 60);
            const seconds = gameState.timeRemaining % 60;
            elements.timeDisplay.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
            
            const percentage = (gameState.timeRemaining / config.timeLimit) * 100;
            elements.timerFill.style.width = percentage + '%';
        }

        function updateStats() {
            elements.questionCount.textContent = `${gameState.currentQuestion}/${config.totalQuestions}`;
            elements.correctCount.textContent = gameState.correctAnswers;
            elements.scoreDisplay.textContent = gameState.score;
        }

        function endGame() {
            clearInterval(timerInterval);
            gameState.started = false;

            elements.questionBox.style.display = 'none';
            elements.submitBtn.style.display = 'none';
            elements.skipBtn.style.display = 'none';
            elements.answerInput.disabled = true;

            // Calculate final score with time bonus
            const timeTaken = config.timeLimit - gameState.timeRemaining;
            const accuracy = (gameState.correctAnswers / config.totalQuestions) * 100;
            const timeBonus = Math.max(0, gameState.timeRemaining * 2);
            const finalScore = gameState.score + timeBonus;

            elements.finalScore.textContent = `${finalScore} Poin`;
            elements.resultTitle.textContent = accuracy >= 80 ? '🎉 Luar Biasa!' : accuracy >= 60 ? '👍 Bagus!' : '💪 Coba Lagi!';
            elements.resultMessage.innerHTML = `
                Jawaban Benar: <strong>${gameState.correctAnswers}/${config.totalQuestions}</strong><br>
                Akurasi: <strong>${accuracy.toFixed(1)}%</strong><br>
                Waktu: <strong>${Math.floor(timeTaken / 60)}:${(timeTaken % 60).toString().padStart(2, '0')}</strong><br>
                Bonus Waktu: <strong>+${timeBonus}</strong>
            `;
            elements.resultCard.classList.add('show');

            // Save score
            saveScore(finalScore, timeTaken);
        }

        function saveScore(score, timeTaken) {
            const data = new FormData();
            data.append('user_id', config.userId);
            data.append('game_id', config.gameId);
            data.append('level_id', config.levelId);
            data.append('score', score);
            data.append('time_taken', timeTaken);
            data.append('passed', 1);
            data.append('current_level', config.levelId);

            fetch('../includes/save_score.php', { method: 'POST', body: data })
            .then(r => r.json())
            .then(res => {
                console.log('Score saved:', res);
            })
            .catch(err => {
                console.error('Failed to save score:', err);
            });
        }

        // Event listeners
        elements.startBtn.addEventListener('click', startGame);
        elements.submitBtn.addEventListener('click', submitAnswer);
        elements.skipBtn.addEventListener('click', skipQuestion);
        elements.retryBtn.addEventListener('click', () => {
            location.reload();
        });

        elements.answerInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && gameState.started) {
                submitAnswer();
            }
        });

        // Initialize display
        updateTimer();
    })();
    </script>
</body>
</html>
