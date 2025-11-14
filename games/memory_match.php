<?php
require_once '../config/config.php';

// allow guest play
$user_id = isLoggedIn() ? $_SESSION['user_id'] : 0;
$game_id = isset($_GET['game_id']) ? intval($_GET['game_id']) : 3;

$game_query = "SELECT * FROM games WHERE game_id = ?";
$stmt = $conn->prepare($game_query);
$stmt->bind_param("i", $game_id);
$stmt->execute();
$game = $stmt->get_result()->fetch_assoc();

// Card pairs for memory game - data statistik Indonesia
$card_data = [
    ['text' => 'Ibukota\nIndonesia', 'match' => 'Jakarta'],
    ['text' => 'Jakarta', 'match' => 'Ibukota\nIndonesia'],
    ['text' => 'Jumlah\nProvinsi', 'match' => '38'],
    ['text' => '38', 'match' => 'Jumlah\nProvinsi'],
    ['text' => 'Populasi', 'match' => '275 Juta'],
    ['text' => '275 Juta', 'match' => 'Populasi'],
    ['text' => 'Luas\nWilayah', 'match' => '1.9 Juta km²'],
    ['text' => '1.9 Juta km²', 'match' => 'Luas\nWilayah'],
    ['text' => 'Jumlah\nPulau', 'match' => '17.504'],
    ['text' => '17.504', 'match' => 'Jumlah\nPulau'],
    ['text' => 'Bahasa\nResmi', 'match' => 'Indonesia'],
    ['text' => 'Indonesia', 'match' => 'Bahasa\nResmi']
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($game['game_name']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        .header {
            background: white;
            padding: 25px;
            border-radius: 20px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .btn-back {
            padding: 12px 25px;
            background: #ef4444;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
        }
        .stats {
            display: flex;
            gap: 30px;
            font-weight: 600;
            font-size: 1.2rem;
        }
        .game-board {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        .card {
            aspect-ratio: 1;
            background: white;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            position: relative;
            transform-style: preserve-3d;
            white-space: pre-line;
            padding: 10px;
        }
        .card.flipped {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .card.matched {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            pointer-events: none;
        }
        .card:hover:not(.flipped):not(.matched) {
            transform: scale(1.05);
        }
        .start-screen, .result-screen {
            background: white;
            padding: 60px 40px;
            border-radius: 25px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }
        .game-icon { font-size: 6rem; margin-bottom: 20px; }
        .btn-start {
            padding: 18px 50px;
            font-size: 1.3rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 15px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 30px;
        }
        .hidden { display: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="../pages/games.php" class="btn-back">← Kembali</a>
            <h2>🧩 <?php echo htmlspecialchars($game['game_name']); ?></h2>
            <div class="stats">
                <span>⏱️ <span id="timer">0</span>s</span>
                <span>🎯 Langkah: <span id="moves">0</span></span>
            </div>
        </div>

        <div id="start-screen" class="start-screen">
            <div class="game-icon">🧩</div>
            <h1>Memory Match Statistik</h1>
            <p style="margin: 20px 0; font-size: 1.1rem;">Cocokkan kartu data statistik yang sama!</p>
            <button onclick="startGame()" class="btn-start">🚀 Mulai Bermain</button>
        </div>

        <div id="game-area" class="hidden">
            <div class="game-board" id="game-board"></div>
        </div>

        <div id="result-screen" class="result-screen hidden">
            <div class="game-icon">🎉</div>
            <h1>Selamat!</h1>
            <p style="margin: 20px 0; font-size: 1.2rem;">
                <strong>Waktu:</strong> <span id="final-time">0</span> detik<br>
                <strong>Langkah:</strong> <span id="final-moves">0</span>
            </p>
            <button onclick="location.reload()" class="btn-start">🔄 Main Lagi</button>
            <a href="../pages/games.php" class="btn-start" style="display:inline-block; margin-left:10px; text-decoration:none;">🏠 Kembali</a>
        </div>
    </div>

    <script>
        const cardData = <?php echo json_encode($card_data); ?>;
        const gameId = <?php echo $game_id; ?>;
        const userId = <?php echo $user_id; ?>;
        
        let cards = [];
        let flippedCards = [];
        let matchedPairs = 0;
        let moves = 0;
        let seconds = 0;
        let timerInterval;

        function startGame() {
            document.getElementById('start-screen').classList.add('hidden');
            document.getElementById('game-area').classList.remove('hidden');
            
            // Shuffle cards
            cards = [...cardData].sort(() => Math.random() - 0.5);
            
            const board = document.getElementById('game-board');
            board.innerHTML = '';
            
            cards.forEach((card, index) => {
                const cardElement = document.createElement('div');
                cardElement.className = 'card';
                cardElement.dataset.index = index;
                cardElement.dataset.match = card.match;
                cardElement.innerHTML = '<div class="card-back">?</div>';
                cardElement.onclick = () => flipCard(cardElement, card.text);
                board.appendChild(cardElement);
            });
            
            timerInterval = setInterval(() => {
                seconds++;
                document.getElementById('timer').textContent = seconds;
            }, 1000);
        }

        function flipCard(element, text) {
            if (flippedCards.length >= 2 || element.classList.contains('flipped') || element.classList.contains('matched')) {
                return;
            }
            
            element.classList.add('flipped');
            element.innerHTML = text;
            flippedCards.push(element);
            
            if (flippedCards.length === 2) {
                moves++;
                document.getElementById('moves').textContent = moves;
                checkMatch();
            }
        }

        function checkMatch() {
            const [card1, card2] = flippedCards;
            const match1 = card1.dataset.match;
            const match2 = card2.dataset.match;
            
            setTimeout(() => {
                if (card1.textContent.trim() === match2 && card2.textContent.trim() === match1) {
                    card1.classList.add('matched');
                    card2.classList.add('matched');
                    matchedPairs++;
                    
                    if (matchedPairs === cards.length / 2) {
                        endGame();
                    }
                } else {
                    card1.classList.remove('flipped');
                    card2.classList.remove('flipped');
                    card1.innerHTML = '<div class="card-back">?</div>';
                    card2.innerHTML = '<div class="card-back">?</div>';
                }
                flippedCards = [];
            }, 1000);
        }

        function endGame() {
            clearInterval(timerInterval);
            
            setTimeout(() => {
                document.getElementById('game-area').classList.add('hidden');
                document.getElementById('result-screen').classList.remove('hidden');
                document.getElementById('final-time').textContent = seconds;
                document.getElementById('final-moves').textContent = moves;
                
                // Calculate score based on time and moves
                const score = Math.max(1000 - (seconds * 2) - (moves * 10), 100);
                saveScore(score, seconds);
            }, 500);
        }

        function saveScore(score, timeTaken) {
            const formData = new FormData();
            formData.append('user_id', userId);
            formData.append('game_id', gameId);
            formData.append('level_id', 7); // Level 1 for memory game
            formData.append('score', score);
            formData.append('time_taken', timeTaken);
            formData.append('passed', 1);
            formData.append('current_level', 1);

            fetch('../includes/save_score.php', {
                method: 'POST',
                body: formData
            });
        }
    </script>
</body>
</html>
