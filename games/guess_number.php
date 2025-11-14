<?php
require_once '../config/config.php';

// Guest support
$user_id = isLoggedIn() ? $_SESSION['user_id'] : 0;
$game_id = isset($_GET['game_id']) ? intval($_GET['game_id']) : 4; // default game_id if DB entry added later

// Simple game config
$min = 1;
$max = 100;

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tebak Angka - Game Cepat</title>
    <link rel="stylesheet" href="../assets/css/quiz.css">
    <style>
        .guess-container { max-width: 700px; margin: 60px auto; background: white; padding: 30px; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .guess-input { width: 100%; padding: 18px; font-size: 1.5rem; border-radius: 12px; border: 2px solid #e2e8f0; }
        .hint { margin-top: 15px; color: var(--dark); font-weight:600 }
        .small { color: #64748b; font-size:0.9rem }
    </style>
</head>
<body>
    <div class="animated-bg"></div>
    <div class="container">
        <div class="guess-container">
            <h1>🎲 Tebak Angka</h1>
            <p class="small">Tebak angka antara <strong><?php echo $min; ?></strong> dan <strong><?php echo $max; ?></strong>. Semakin sedikit tebakan, semakin tinggi skor.</p>

            <div id="status" class="hint">Mulai dengan menebak angka!</div>

            <div style="margin-top:20px; display:flex; gap:12px;">
                <input id="guess" type="number" class="guess-input" placeholder="Masukkan tebakan..." min="<?php echo $min; ?>" max="<?php echo $max; ?>">
                <button id="tryBtn" class="btn btn-primary" style="padding:14px 20px;">Tebak</button>
            </div>

            <div style="margin-top:20px; display:flex; gap:12px;">
                <button id="restart" class="btn" style="background:#f3f4f6;">Mulai Ulang</button>
                <a href="../pages/games.php" class="btn" style="background:#fff;">Kembali</a>
            </div>

            <div style="margin-top:18px;" class="small">Mode: <?php echo $user_id > 0 ? 'Terhubung sebagai pengguna' : 'Tamu (guest)'; ?></div>
        </div>
    </div>

    <script>
        (function(){
            const min = <?php echo $min; ?>;
            const max = <?php echo $max; ?>;
            let secret = Math.floor(Math.random()*(max-min+1))+min;
            let attempts = 0;
            const status = document.getElementById('status');
            const guessEl = document.getElementById('guess');
            const tryBtn = document.getElementById('tryBtn');
            const restart = document.getElementById('restart');

            function updateStatus(msg){ status.textContent = msg; }

            tryBtn.addEventListener('click', function(){
                const val = parseInt(guessEl.value,10);
                if (isNaN(val)) return updateStatus('Masukkan angka valid!');
                attempts++;
                if (val === secret){
                    updateStatus('🎉 Benar! Anda menebak dalam ' + attempts + ' percobaan. Menyimpan skor...');
                    saveScore(attempts);
                } else if (val < secret){
                    updateStatus('➡️ Terlalu kecil! Coba angka lebih besar.');
                } else {
                    updateStatus('⬅️ Terlalu besar! Coba angka lebih kecil.');
                }
            });

            restart.addEventListener('click', function(){
                secret = Math.floor(Math.random()*(max-min+1))+min;
                attempts = 0;
                guessEl.value = '';
                updateStatus('Permainan di-reset. Mulai menebak!');
            });

            function saveScore(attempts){
                // convert attempts to a simple score: higher is better
                const score = Math.max(0, 100 - (attempts-1)*10);
                const data = new FormData();
                data.append('user_id', <?php echo $user_id; ?>);
                data.append('game_id', <?php echo $game_id; ?>);
                data.append('level_id', 1);
                data.append('score', score);
                data.append('time_taken', 0);
                data.append('passed', 1);
                data.append('current_level', 1);

                fetch('../includes/save_score.php', { method: 'POST', body: data })
                .then(r=>r.json()).then(res=>{
                    if (res.success){
                        updateStatus('Skor tersimpan! Poin: ' + score + (res.level_unlocked ? ' — Level baru terbuka!' : ''));
                    } else {
                        updateStatus('Gagal menyimpan skor: ' + (res.message || 'error'));
                    }
                }).catch(()=>{
                    updateStatus('Gagal menyimpan skor (koneksi).');
                });
            }
        })();
    </script>
</body>
</html>
