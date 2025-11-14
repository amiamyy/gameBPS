<?php
require_once '../config/config.php';

// Guest support
$user_id = isLoggedIn() ? $_SESSION['user_id'] : 0;
$game_id = isset($_GET['game_id']) ? intval($_GET['game_id']) : 6; // default game_id for guess_word
$level_id = isset($_GET['level_id']) ? intval($_GET['level_id']) : 1;

// Fetch words for this level from database
$words_query = "SELECT word_text, hint FROM word_questions WHERE level_id = ? ORDER BY RAND() LIMIT 10";
$stmt = $conn->prepare($words_query);
$stmt->bind_param("i", $level_id);
$stmt->execute();
$result = $stmt->get_result();
$words = [];
while ($row = $result->fetch_assoc()) {
    $words[] = $row;
}
$stmt->close();

// Fallback if no words in DB
if (empty($words)) {
    $words = [
        ['word_text' => 'STATISTIK', 'hint' => 'Ilmu tentang data dan angka'],
        ['word_text' => 'SENSUS', 'hint' => 'Pendataan penduduk nasional'],
        ['word_text' => 'POPULASI', 'hint' => 'Jumlah penduduk suatu wilayah'],
        ['word_text' => 'INFLASI', 'hint' => 'Kenaikan harga barang secara umum'],
        ['word_text' => 'EKONOMI', 'hint' => 'Ilmu tentang produksi dan konsumsi']
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tebak Kata - Level <?php echo $level_id; ?></title>
    <link rel="stylesheet" href="../assets/css/quiz.css">
    <style>
        .word-container { 
            max-width: 900px; 
            margin: 60px auto; 
            background: white; 
            padding: 40px; 
            border-radius: 16px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.08); 
        }
        .hangman-display {
            text-align: center;
            margin: 30px 0;
        }
        .hangman-svg {
            width: 200px;
            height: 250px;
            margin: 0 auto;
        }
        .word-display {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 30px 0;
            flex-wrap: wrap;
        }
        .letter-box {
            width: 50px;
            height: 60px;
            border: 3px solid var(--accent);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark);
            background: var(--light-cream);
        }
        .letter-box.revealed {
            background: var(--accent);
            border-color: var(--secondary);
        }
        .keyboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(45px, 1fr));
            gap: 8px;
            margin: 30px 0;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        .key-btn {
            padding: 12px;
            border: 2px solid var(--accent);
            background: white;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .key-btn:hover:not(:disabled) {
            background: var(--accent);
            transform: translateY(-2px);
        }
        .key-btn:disabled {
            opacity: 0.3;
            cursor: not-allowed;
            background: #f3f4f6;
        }
        .key-btn.wrong {
            background: #fca5a5;
            border-color: #ef4444;
        }
        .hint-box {
            background: var(--light-cream);
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
            text-align: center;
        }
        .stats-row {
            display: flex;
            justify-content: space-around;
            gap: 15px;
            margin: 20px 0;
        }
        .stat-box {
            flex: 1;
            background: var(--light-cream);
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }
        .stat-label { font-size: 0.9rem; color: #64748b; }
        .stat-value { font-size: 1.5rem; font-weight: 700; color: var(--primary); }
        .result-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }
        .result-modal.show { display: flex; }
        .result-content {
            background: white;
            padding: 40px;
            border-radius: 16px;
            text-align: center;
            max-width: 500px;
            animation: slideIn 0.3s;
        }
        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="animated-bg"></div>
    <div class="container">
        <div class="word-container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h1>🔤 Tebak Kata</h1>
                <span style="background: var(--primary); color: white; padding: 8px 16px; border-radius: 20px; font-weight: 600;">
                    Level <?php echo $level_id; ?>
                </span>
            </div>

            <!-- Stats -->
            <div class="stats-row">
                <div class="stat-box">
                    <div class="stat-label">📝 Kata</div>
                    <div class="stat-value" id="wordCount">1/<?php echo count($words); ?></div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">❤️ Nyawa</div>
                    <div class="stat-value" id="livesDisplay">6</div>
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

            <!-- Hangman Display -->
            <div class="hangman-display">
                <svg class="hangman-svg" viewBox="0 0 200 250" id="hangmanSvg">
                    <!-- Gallows -->
                    <line x1="10" y1="230" x2="150" y2="230" stroke="#8E2B2B" stroke-width="4"/>
                    <line x1="50" y1="230" x2="50" y2="20" stroke="#8E2B2B" stroke-width="4"/>
                    <line x1="50" y1="20" x2="130" y2="20" stroke="#8E2B2B" stroke-width="4"/>
                    <line x1="130" y1="20" x2="130" y2="50" stroke="#8E2B2B" stroke-width="4"/>
                    <!-- Head -->
                    <circle cx="130" cy="70" r="20" stroke="#C57F5A" stroke-width="3" fill="none" class="hangman-part" data-part="0" style="display:none"/>
                    <!-- Body -->
                    <line x1="130" y1="90" x2="130" y2="150" stroke="#C57F5A" stroke-width="3" class="hangman-part" data-part="1" style="display:none"/>
                    <!-- Left arm -->
                    <line x1="130" y1="110" x2="100" y2="130" stroke="#C57F5A" stroke-width="3" class="hangman-part" data-part="2" style="display:none"/>
                    <!-- Right arm -->
                    <line x1="130" y1="110" x2="160" y2="130" stroke="#C57F5A" stroke-width="3" class="hangman-part" data-part="3" style="display:none"/>
                    <!-- Left leg -->
                    <line x1="130" y1="150" x2="100" y2="190" stroke="#C57F5A" stroke-width="3" class="hangman-part" data-part="4" style="display:none"/>
                    <!-- Right leg -->
                    <line x1="130" y1="150" x2="160" y2="190" stroke="#C57F5A" stroke-width="3" class="hangman-part" data-part="5" style="display:none"/>
                </svg>
            </div>

            <!-- Hint -->
            <div class="hint-box">
                <strong>💡 Petunjuk:</strong> <span id="hintText">Klik mulai untuk bermain</span>
            </div>

            <!-- Word Display -->
            <div class="word-display" id="wordDisplay"></div>

            <!-- Keyboard -->
            <div class="keyboard" id="keyboard"></div>

            <!-- Controls -->
            <div style="display: flex; gap: 12px; justify-content: center; margin-top: 20px;">
                <button id="startBtn" class="btn btn-primary" style="padding: 14px 28px;">▶️ Mulai</button>
                <button id="skipBtn" class="btn" style="padding: 14px 28px; display: none; background: #f3f4f6;">⏭️ Lewati Kata</button>
                <a href="../pages/games.php" class="btn" style="padding: 14px 28px; background: #fff;">🏠 Kembali</a>
            </div>

            <div style="margin-top: 20px; text-align: center; font-size: 0.9rem; color: #64748b;">
                Mode: <?php echo $user_id > 0 ? 'User terdaftar' : 'Guest'; ?>
            </div>
        </div>
    </div>

    <!-- Result Modal -->
    <div class="result-modal" id="resultModal">
        <div class="result-content">
            <h2 id="resultTitle">🎉 Selesai!</h2>
            <div style="font-size: 3rem; font-weight: 700; color: var(--primary); margin: 20px 0;" id="finalScore">0</div>
            <p id="resultMessage"></p>
            <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: center;">
                <button id="retryBtn" class="btn btn-primary">🔄 Main Lagi</button>
                <a href="../pages/games.php" class="btn" style="background: #fff;">🏠 Menu Utama</a>
            </div>
        </div>
    </div>

    <script>
    const wordsData = <?php echo json_encode($words); ?>;
    const config = {
        userId: <?php echo $user_id; ?>,
        gameId: <?php echo $game_id; ?>,
        levelId: <?php echo $level_id; ?>
    };

    let gameState = {
        currentWordIndex: 0,
        currentWord: '',
        revealedLetters: new Set(),
        wrongGuesses: 0,
        maxWrong: 6,
        score: 0,
        correctWords: 0,
        usedLetters: new Set(),
        startTime: 0
    };

    const elements = {
        startBtn: document.getElementById('startBtn'),
        skipBtn: document.getElementById('skipBtn'),
        retryBtn: document.getElementById('retryBtn'),
        wordDisplay: document.getElementById('wordDisplay'),
        keyboard: document.getElementById('keyboard'),
        hintText: document.getElementById('hintText'),
        wordCount: document.getElementById('wordCount'),
        livesDisplay: document.getElementById('livesDisplay'),
        correctCount: document.getElementById('correctCount'),
        scoreDisplay: document.getElementById('scoreDisplay'),
        resultModal: document.getElementById('resultModal'),
        finalScore: document.getElementById('finalScore'),
        resultTitle: document.getElementById('resultTitle'),
        resultMessage: document.getElementById('resultMessage')
    };

    const alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('');

    function init() {
        createKeyboard();
        elements.startBtn.addEventListener('click', startGame);
        elements.skipBtn.addEventListener('click', skipWord);
        elements.retryBtn.addEventListener('click', () => location.reload());
    }

    function createKeyboard() {
        alphabet.forEach(letter => {
            const btn = document.createElement('button');
            btn.textContent = letter;
            btn.className = 'key-btn';
            btn.dataset.letter = letter;
            btn.addEventListener('click', () => guessLetter(letter));
            elements.keyboard.appendChild(btn);
        });
    }

    function startGame() {
        gameState.startTime = Date.now();
        elements.startBtn.style.display = 'none';
        elements.skipBtn.style.display = 'inline-block';
        loadWord();
    }

    function loadWord() {
        if (gameState.currentWordIndex >= wordsData.length) {
            endGame();
            return;
        }

        const wordData = wordsData[gameState.currentWordIndex];
        gameState.currentWord = wordData.word_text.toUpperCase();
        gameState.revealedLetters = new Set();
        gameState.usedLetters = new Set();
        gameState.wrongGuesses = 0;

        elements.hintText.textContent = wordData.hint;
        updateWordDisplay();
        updateHangman();
        resetKeyboard();
        updateStats();
    }

    function updateWordDisplay() {
        elements.wordDisplay.innerHTML = '';
        for (let letter of gameState.currentWord) {
            const box = document.createElement('div');
            box.className = 'letter-box';
            if (letter === ' ') {
                box.style.border = 'none';
                box.style.background = 'transparent';
            } else if (gameState.revealedLetters.has(letter)) {
                box.textContent = letter;
                box.classList.add('revealed');
            } else {
                box.textContent = '';
            }
            elements.wordDisplay.appendChild(box);
        }
    }

    function guessLetter(letter) {
        if (gameState.usedLetters.has(letter)) return;
        gameState.usedLetters.add(letter);

        const btn = document.querySelector(`[data-letter="${letter}"]`);
        btn.disabled = true;

        if (gameState.currentWord.includes(letter)) {
            gameState.revealedLetters.add(letter);
            updateWordDisplay();
            checkWin();
        } else {
            gameState.wrongGuesses++;
            btn.classList.add('wrong');
            updateHangman();
            checkLose();
        }

        updateStats();
    }

    function updateHangman() {
        document.querySelectorAll('.hangman-part').forEach((part, index) => {
            part.style.display = index < gameState.wrongGuesses ? 'block' : 'none';
        });
    }

    function checkWin() {
        const allRevealed = [...gameState.currentWord].every(letter => 
            letter === ' ' || gameState.revealedLetters.has(letter)
        );
        if (allRevealed) {
            gameState.correctWords++;
            gameState.score += 100 - (gameState.wrongGuesses * 10);
            updateStats();
            setTimeout(() => nextWord(), 1000);
        }
    }

    function checkLose() {
        if (gameState.wrongGuesses >= gameState.maxWrong) {
            setTimeout(() => nextWord(), 1500);
        }
    }

    function nextWord() {
        gameState.currentWordIndex++;
        loadWord();
    }

    function skipWord() {
        nextWord();
    }

    function resetKeyboard() {
        document.querySelectorAll('.key-btn').forEach(btn => {
            btn.disabled = false;
            btn.classList.remove('wrong');
        });
    }

    function updateStats() {
        elements.wordCount.textContent = `${gameState.currentWordIndex + 1}/${wordsData.length}`;
        elements.livesDisplay.textContent = gameState.maxWrong - gameState.wrongGuesses;
        elements.correctCount.textContent = gameState.correctWords;
        elements.scoreDisplay.textContent = gameState.score;
    }

    function endGame() {
        const timeTaken = Math.floor((Date.now() - gameState.startTime) / 1000);
        const accuracy = (gameState.correctWords / wordsData.length) * 100;

        elements.finalScore.textContent = `${gameState.score} Poin`;
        elements.resultTitle.textContent = accuracy >= 80 ? '🎉 Luar Biasa!' : accuracy >= 60 ? '👍 Bagus!' : '💪 Coba Lagi!';
        elements.resultMessage.innerHTML = `
            Kata Benar: <strong>${gameState.correctWords}/${wordsData.length}</strong><br>
            Akurasi: <strong>${accuracy.toFixed(1)}%</strong><br>
            Waktu: <strong>${Math.floor(timeTaken / 60)}:${(timeTaken % 60).toString().padStart(2, '0')}</strong>
        `;
        elements.resultModal.classList.add('show');

        saveScore(gameState.score, timeTaken);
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
        .then(res => console.log('Score saved:', res))
        .catch(err => console.error('Failed to save score:', err));
    }

    init();
    </script>
</body>
</html>
