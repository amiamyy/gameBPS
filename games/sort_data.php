<?php
require_once '../config/config.php';

// Guest support
$user_id = isLoggedIn() ? $_SESSION['user_id'] : 0;
$game_id = isset($_GET['game_id']) ? intval($_GET['game_id']) : 7; // default game_id for sort_data
$level_id = isset($_GET['level_id']) ? intval($_GET['level_id']) : 1;

// Level configuration with sample data to sort
$levels_data = [
    1 => [
        'name' => 'Mudah',
        'description' => 'Urutkan provinsi berdasarkan jumlah penduduk',
        'questions' => [
            ['items' => ['Jakarta (10.6 juta)', 'Papua (4.3 juta)', 'Bali (4.3 juta)', 'Aceh (5.3 juta)', 'Jawa Timur (40.7 juta)'], 'answer' => [1, 2, 3, 0, 4], 'unit' => 'penduduk'], // indices of sorted order
            ['items' => ['Sumatera Utara (15 jt)', 'Kalimantan Timur (3.7 jt)', 'Sulawesi Selatan (9 jt)', 'NTB (5.3 jt)', 'DI Yogyakarta (3.7 jt)'], 'answer' => [4, 1, 3, 2, 0], 'unit' => 'penduduk'],
            ['items' => ['Banten (13 jt)', 'Papua Barat (1.1 jt)', 'Lampung (9 jt)', 'Riau (6.9 jt)', 'Gorontalo (1.2 jt)'], 'answer' => [1, 4, 3, 2, 0], 'unit' => 'penduduk'],
        ]
    ],
    2 => [
        'name' => 'Sedang',
        'description' => 'Urutkan data ekonomi dari kecil ke besar',
        'questions' => [
            ['items' => ['Inflasi 2023: 2.6%', 'Inflasi 2021: 1.6%', 'Inflasi 2022: 5.5%', 'Inflasi 2020: 1.7%', 'Inflasi 2019: 2.7%'], 'answer' => [1, 3, 0, 4, 2], 'unit' => 'inflasi'],
            ['items' => ['Ekspor 2023: $258M', 'Ekspor 2020: $163M', 'Ekspor 2022: $292M', 'Ekspor 2021: $231M', 'Ekspor 2019: $167M'], 'answer' => [1, 4, 3, 0, 2], 'unit' => 'ekspor'],
            ['items' => ['Pertumbuhan Q1: 5.3%', 'Pertumbuhan Q4: 5.0%', 'Pertumbuhan Q2: 5.2%', 'Pertumbuhan Q3: 4.9%'], 'answer' => [3, 1, 2, 0], 'unit' => 'pertumbuhan'],
        ]
    ],
    3 => [
        'name' => 'Sulit',
        'description' => 'Urutkan data statistik kompleks',
        'questions' => [
            ['items' => ['IPM Jakarta: 81.1', 'IPM Papua: 60.4', 'IPM Jateng: 72.9', 'IPM Kalbar: 68.2', 'IPM Sumut: 72.4', 'IPM Bali: 76.4'], 'answer' => [1, 3, 4, 2, 5, 0], 'unit' => 'IPM'],
            ['items' => ['Kemiskinan Sumbar: 6.0%', 'Kemiskinan Papua: 26.8%', 'Kemiskinan Bali: 4.5%', 'Kemiskinan Maluku: 17.7%', 'Kemiskinan Jatim: 10.3%'], 'answer' => [2, 0, 4, 3, 1], 'unit' => 'kemiskinan'],
            ['items' => ['PDRB Jatim: 2,320 T', 'PDRB Papua: 215 T', 'PDRB Jakarta: 3,062 T', 'PDRB Kaltim: 806 T', 'PDRB Jabar: 2,144 T'], 'answer' => [1, 4, 3, 0, 2], 'unit' => 'PDRB'],
        ]
    ]
];

$current_level = $levels_data[$level_id] ?? $levels_data[1];
$questions_json = json_encode($current_level['questions']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Urut Data - Level <?php echo htmlspecialchars($current_level['name']); ?></title>
    <link rel="stylesheet" href="../assets/css/quiz.css">
    <style>
        .sort-container { 
            max-width: 900px; 
            margin: 60px auto; 
            background: white; 
            padding: 40px; 
            border-radius: 16px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.08); 
        }
        .question-box {
            background: var(--light-cream);
            padding: 25px;
            border-radius: 12px;
            margin: 25px 0;
        }
        .sortable-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin: 25px 0;
            min-height: 300px;
        }
        .sortable-item {
            background: white;
            padding: 20px;
            border-radius: 12px;
            border: 3px solid var(--accent);
            cursor: move;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s;
            user-select: none;
        }
        .sortable-item:hover {
            transform: translateX(5px);
            border-color: var(--secondary);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .sortable-item.dragging {
            opacity: 0.5;
            cursor: grabbing;
        }
        .sortable-item.correct {
            background: #d1fae5;
            border-color: #10b981;
        }
        .sortable-item.wrong {
            background: #fee2e2;
            border-color: #ef4444;
        }
        .item-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .item-text {
            flex: 1;
            font-weight: 600;
            color: var(--dark);
        }
        .drag-handle {
            font-size: 1.5rem;
            color: #94a3b8;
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
        .instruction {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="animated-bg"></div>
    <div class="container">
        <div class="sort-container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h1>📊 Urut Data</h1>
                <span style="background: var(--primary); color: white; padding: 8px 16px; border-radius: 20px; font-weight: 600;">
                    Level <?php echo htmlspecialchars($current_level['name']); ?>
                </span>
            </div>

            <div class="instruction">
                <strong>💡 Instruksi:</strong> Seret dan susun item dari yang <strong>TERKECIL</strong> ke <strong>TERBESAR</strong>
            </div>

            <!-- Stats -->
            <div class="stats-row">
                <div class="stat-box">
                    <div class="stat-label">📝 Soal</div>
                    <div class="stat-value" id="questionCount">1/3</div>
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

            <!-- Question -->
            <div class="question-box">
                <h3 id="questionText">Urutkan data berikut:</h3>
            </div>

            <!-- Sortable List -->
            <div class="sortable-list" id="sortableList"></div>

            <!-- Controls -->
            <div style="display: flex; gap: 12px; justify-content: center; margin-top: 25px;">
                <button id="checkBtn" class="btn btn-success" style="padding: 14px 28px;">✓ Cek Jawaban</button>
                <button id="nextBtn" class="btn btn-primary" style="padding: 14px 28px; display: none;">➡️ Lanjut</button>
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
    const questions = <?php echo $questions_json; ?>;
    const config = {
        userId: <?php echo $user_id; ?>,
        gameId: <?php echo $game_id; ?>,
        levelId: <?php echo $level_id; ?>
    };

    let gameState = {
        currentQuestion: 0,
        correctAnswers: 0,
        score: 0,
        currentOrder: [],
        startTime: Date.now()
    };

    const elements = {
        sortableList: document.getElementById('sortableList'),
        questionText: document.getElementById('questionText'),
        checkBtn: document.getElementById('checkBtn'),
        nextBtn: document.getElementById('nextBtn'),
        retryBtn: document.getElementById('retryBtn'),
        questionCount: document.getElementById('questionCount'),
        correctCount: document.getElementById('correctCount'),
        scoreDisplay: document.getElementById('scoreDisplay'),
        resultModal: document.getElementById('resultModal'),
        finalScore: document.getElementById('finalScore'),
        resultTitle: document.getElementById('resultTitle'),
        resultMessage: document.getElementById('resultMessage')
    };

    function init() {
        loadQuestion();
        elements.checkBtn.addEventListener('click', checkAnswer);
        elements.nextBtn.addEventListener('click', nextQuestion);
        elements.retryBtn.addEventListener('click', () => location.reload());
    }

    function loadQuestion() {
        if (gameState.currentQuestion >= questions.length) {
            endGame();
            return;
        }

        const q = questions[gameState.currentQuestion];
        elements.questionText.textContent = `Urutkan ${q.unit || 'data'} dari TERKECIL ke TERBESAR:`;
        
        // Shuffle items
        const shuffled = [...q.items].sort(() => Math.random() - 0.5);
        gameState.currentOrder = shuffled;
        
        renderItems(shuffled);
        elements.checkBtn.style.display = 'inline-block';
        elements.nextBtn.style.display = 'none';
        updateStats();
    }

    function renderItems(items) {
        elements.sortableList.innerHTML = '';
        items.forEach((item, index) => {
            const div = document.createElement('div');
            div.className = 'sortable-item';
            div.draggable = true;
            div.dataset.index = index;
            div.innerHTML = `
                <span class="drag-handle">☰</span>
                <span class="item-number">${index + 1}</span>
                <span class="item-text">${item}</span>
            `;
            
            div.addEventListener('dragstart', handleDragStart);
            div.addEventListener('dragover', handleDragOver);
            div.addEventListener('drop', handleDrop);
            div.addEventListener('dragend', handleDragEnd);
            
            elements.sortableList.appendChild(div);
        });
    }

    let draggedElement = null;

    function handleDragStart(e) {
        draggedElement = this;
        this.classList.add('dragging');
        e.dataTransfer.effectAllowed = 'move';
    }

    function handleDragOver(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
        
        const afterElement = getDragAfterElement(elements.sortableList, e.clientY);
        if (afterElement == null) {
            elements.sortableList.appendChild(draggedElement);
        } else {
            elements.sortableList.insertBefore(draggedElement, afterElement);
        }
    }

    function handleDrop(e) {
        e.preventDefault();
    }

    function handleDragEnd(e) {
        this.classList.remove('dragging');
        updateOrder();
    }

    function getDragAfterElement(container, y) {
        const draggableElements = [...container.querySelectorAll('.sortable-item:not(.dragging)')];
        
        return draggableElements.reduce((closest, child) => {
            const box = child.getBoundingClientRect();
            const offset = y - box.top - box.height / 2;
            
            if (offset < 0 && offset > closest.offset) {
                return { offset: offset, element: child };
            } else {
                return closest;
            }
        }, { offset: Number.NEGATIVE_INFINITY }).element;
    }

    function updateOrder() {
        const items = elements.sortableList.querySelectorAll('.sortable-item .item-text');
        gameState.currentOrder = Array.from(items).map(item => item.textContent);
    }

    function checkAnswer() {
        updateOrder();
        const q = questions[gameState.currentQuestion];
        const correctOrder = q.answer.map(idx => q.items[idx]);
        
        const items = elements.sortableList.querySelectorAll('.sortable-item');
        let allCorrect = true;
        
        items.forEach((item, index) => {
            const itemText = item.querySelector('.item-text').textContent;
            if (itemText === correctOrder[index]) {
                item.classList.add('correct');
                item.classList.remove('wrong');
            } else {
                item.classList.add('wrong');
                item.classList.remove('correct');
                allCorrect = false;
            }
        });

        if (allCorrect) {
            gameState.correctAnswers++;
            gameState.score += 100;
            setTimeout(() => {
                items.forEach(item => {
                    item.classList.remove('correct');
                });
                gameState.currentQuestion++;
                if (gameState.currentQuestion < questions.length) {
                    elements.checkBtn.style.display = 'none';
                    elements.nextBtn.style.display = 'inline-block';
                } else {
                    endGame();
                }
            }, 1500);
        } else {
            setTimeout(() => {
                items.forEach(item => {
                    item.classList.remove('wrong', 'correct');
                });
            }, 2000);
        }

        updateStats();
    }

    function nextQuestion() {
        loadQuestion();
    }

    function updateStats() {
        elements.questionCount.textContent = `${gameState.currentQuestion + 1}/${questions.length}`;
        elements.correctCount.textContent = gameState.correctAnswers;
        elements.scoreDisplay.textContent = gameState.score;
    }

    function endGame() {
        const timeTaken = Math.floor((Date.now() - gameState.startTime) / 1000);
        const accuracy = (gameState.correctAnswers / questions.length) * 100;

        elements.finalScore.textContent = `${gameState.score} Poin`;
        elements.resultTitle.textContent = accuracy >= 80 ? '🎉 Luar Biasa!' : accuracy >= 60 ? '👍 Bagus!' : '💪 Coba Lagi!';
        elements.resultMessage.innerHTML = `
            Jawaban Benar: <strong>${gameState.correctAnswers}/${questions.length}</strong><br>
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
