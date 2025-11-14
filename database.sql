-- Database untuk Game Edukasi BPS
-- Buat database terlebih dahulu, lalu jalankan script ini

CREATE DATABASE IF NOT EXISTS bps_game_db;
USE bps_game_db;

-- Tabel Users
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    avatar VARCHAR(255) DEFAULT 'default.png'
);

-- Tabel Games
CREATE TABLE games (
    game_id INT AUTO_INCREMENT PRIMARY KEY,
    game_name VARCHAR(100) NOT NULL,
    -- ditambahkan 'guess_number', 'quick_math', 'guess_word', 'sort_data'
    game_type ENUM('quiz', 'tebak_data', 'memory_match', 'guess_number', 'quick_math', 'guess_word', 'sort_data') NOT NULL,
    description TEXT,
    thumbnail VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Levels
CREATE TABLE levels (
    level_id INT AUTO_INCREMENT PRIMARY KEY,
    game_id INT NOT NULL,
    level_number INT NOT NULL,
    level_name VARCHAR(100) NOT NULL,
    description TEXT,
    passing_score INT DEFAULT 70,
    time_limit INT DEFAULT 300,
    FOREIGN KEY (game_id) REFERENCES games(game_id) ON DELETE CASCADE,
    UNIQUE KEY unique_game_level (game_id, level_number)
);

-- Tabel Questions (untuk Quiz)
CREATE TABLE questions (
    question_id INT AUTO_INCREMENT PRIMARY KEY,
    level_id INT NOT NULL,
    question_text TEXT NOT NULL,
    option_a VARCHAR(255) NOT NULL,
    option_b VARCHAR(255) NOT NULL,
    option_c VARCHAR(255) NOT NULL,
    option_d VARCHAR(255) NOT NULL,
    correct_answer ENUM('A', 'B', 'C', 'D') NOT NULL,
    explanation TEXT,
    points INT DEFAULT 10,
    FOREIGN KEY (level_id) REFERENCES levels(level_id) ON DELETE CASCADE
);

-- Tabel Data Questions (untuk Tebak Data)
CREATE TABLE data_questions (
    data_question_id INT AUTO_INCREMENT PRIMARY KEY,
    level_id INT NOT NULL,
    question_text TEXT NOT NULL,
    correct_answer VARCHAR(100) NOT NULL,
    unit VARCHAR(50),
    hint TEXT,
    tolerance INT DEFAULT 5,
    points INT DEFAULT 10,
    FOREIGN KEY (level_id) REFERENCES levels(level_id) ON DELETE CASCADE
);

-- Tabel Word Questions (untuk Tebak Kata)
CREATE TABLE word_questions (
    word_question_id INT AUTO_INCREMENT PRIMARY KEY,
    level_id INT NOT NULL,
    word_text VARCHAR(100) NOT NULL,
    hint TEXT,
    points INT DEFAULT 10,
    FOREIGN KEY (level_id) REFERENCES levels(level_id) ON DELETE CASCADE
);

-- Tabel User Progress
CREATE TABLE user_progress (
    progress_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    game_id INT NOT NULL,
    level_id INT NOT NULL,
    highest_level INT DEFAULT 1,
    is_completed BOOLEAN DEFAULT FALSE,
    completed_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (game_id) REFERENCES games(game_id) ON DELETE CASCADE,
    FOREIGN KEY (level_id) REFERENCES levels(level_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_game_level (user_id, game_id, level_id)
);

-- Tabel Scores
CREATE TABLE scores (
    score_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    game_id INT NOT NULL,
    level_id INT NOT NULL,
    score INT NOT NULL,
    time_taken INT NOT NULL,
    played_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (game_id) REFERENCES games(game_id) ON DELETE CASCADE,
    FOREIGN KEY (level_id) REFERENCES levels(level_id) ON DELETE CASCADE
);

-- Tabel Achievements
CREATE TABLE achievements (
    achievement_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    achievement_name VARCHAR(100) NOT NULL,
    achievement_description TEXT,
    earned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Insert Default Admin
INSERT INTO users (username, email, password, full_name, role) VALUES
('admin', 'admin@bps.go.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator BPS', 'admin');
-- Password default: password123

-- Insert Games
INSERT INTO games (game_name, game_type, description, thumbnail) VALUES
('Quiz Statistik Indonesia', 'quiz', 'Uji pengetahuan Anda tentang data dan statistik Indonesia', 'quiz.png'),
('Tebak Data Indonesia', 'tebak_data', 'Tebak angka statistik penting Indonesia dengan tepat', 'tebak_data.png'),
('Memory Match Statistik', 'memory_match', 'Cocokkan kartu data statistik yang sama', 'memory.png');

-- Tambahan: game baru "Tebak Angka" (guest-friendly)
INSERT INTO games (game_name, game_type, description, thumbnail) VALUES
('Tebak Angka', 'guess_number', 'Permainan sederhana: tebak angka dari 1 sampai 100. Cocok untuk permainan cepat dan guest play.', 'guess_number.png');

-- Tambahan: game baru "Hitung Cepat" (guest-friendly)
INSERT INTO games (game_name, game_type, description, thumbnail) VALUES
('Hitung Cepat', 'quick_math', 'Latih kemampuan matematika dengan soal hitung cepat. Semakin cepat dan akurat, semakin tinggi skor!', 'quick_math.png');

-- Tambahan: game baru "Tebak Kata" (guest-friendly, Hangman-style)
INSERT INTO games (game_name, game_type, description, thumbnail) VALUES
('Tebak Kata', 'guess_word', 'Tebak kata tentang statistik dan ekonomi. Seperti permainan Hangman klasik!', 'guess_word.png');

-- Tambahan: game baru "Urut Data" (guest-friendly, educational sorting game)
INSERT INTO games (game_name, game_type, description, thumbnail) VALUES
('Urut Data', 'sort_data', 'Latih kemampuan mengurutkan data statistik dari terkecil ke terbesar. Seret dan susun dengan benar!', 'sort_data.png');

-- Insert Levels untuk Quiz Statistik (Game ID 1)
INSERT INTO levels (game_id, level_number, level_name, description, passing_score) VALUES
(1, 1, 'Pemula - Mengenal Data Dasar', 'Pertanyaan dasar tentang statistik Indonesia', 70),
(1, 2, 'Menengah - Data Ekonomi', 'Pertanyaan tentang ekonomi dan perdagangan', 75),
(1, 3, 'Mahir - Data Demografi', 'Pertanyaan mendalam tentang kependudukan', 80);

-- Insert Questions untuk Level 1 Quiz
INSERT INTO questions (level_id, question_text, option_a, option_b, option_c, option_d, correct_answer, explanation, points) VALUES
(1, 'Apa kepanjangan dari BPS?', 'Badan Pusat Statistik', 'Badan Penelitian Statistik', 'Biro Pusat Statistik', 'Badan Pemerintah Statistik', 'A', 'BPS adalah Badan Pusat Statistik, lembaga pemerintah yang menangani data statistik Indonesia', 10),
(1, 'Sensus Penduduk di Indonesia dilakukan setiap berapa tahun sekali?', '5 tahun', '10 tahun', '15 tahun', '20 tahun', 'B', 'Sensus Penduduk Indonesia dilakukan setiap 10 tahun sekali', 10),
(1, 'Apa nama ibukota Indonesia?', 'Jakarta', 'Bandung', 'Surabaya', 'Nusantara', 'A', 'Jakarta adalah ibukota Indonesia saat ini', 10),
(1, 'Berapa jumlah provinsi di Indonesia saat ini?', '34', '35', '36', '38', 'D', 'Indonesia memiliki 38 provinsi setelah penambahan provinsi baru', 10),
(1, 'Apa yang dimaksud dengan IPM?', 'Indeks Pembangunan Manusia', 'Indeks Produksi Manufaktur', 'Indeks Perdagangan Makanan', 'Indeks Pertumbuhan Mandiri', 'A', 'IPM adalah Indeks Pembangunan Manusia yang mengukur kualitas hidup', 10);

-- Insert Levels untuk Tebak Data (Game ID 2)
INSERT INTO levels (game_id, level_number, level_name, description, passing_score) VALUES
(2, 1, 'Level 1 - Data Populasi', 'Tebak data kependudukan Indonesia', 70),
(2, 2, 'Level 2 - Data Ekonomi', 'Tebak data ekonomi Indonesia', 75),
(2, 3, 'Level 3 - Data Wilayah', 'Tebak data geografis Indonesia', 80);

-- Insert Data Questions untuk Level 1 Tebak Data
INSERT INTO data_questions (level_id, question_text, correct_answer, unit, hint, tolerance, points) VALUES
(4, 'Berapa jumlah penduduk Indonesia (dalam juta)?', '275', 'juta jiwa', 'Lebih dari 270 juta', 5, 10),
(4, 'Berapa jumlah pulau di Indonesia?', '17504', 'pulau', 'Lebih dari 17.000 pulau', 500, 10),
(4, 'Berapa luas wilayah Indonesia (dalam juta km²)?', '1.9', 'juta km²', 'Hampir 2 juta km²', 0, 10);

-- Insert Levels untuk Memory Match (Game ID 3)
INSERT INTO levels (game_id, level_number, level_name, description, passing_score) VALUES
(3, 1, 'Level 1 - Match Mudah', 'Cocokkan 6 pasang kartu data', 70),
(3, 2, 'Level 2 - Match Sedang', 'Cocokkan 8 pasang kartu data', 75),
(3, 3, 'Level 3 - Match Sulit', 'Cocokkan 10 pasang kartu data', 80);

-- Insert Levels untuk Tebak Angka (Game ID 4)
-- Jika Anda sudah menambah game lain setelah ini, periksa game_id di DB dan sesuaikan
INSERT INTO levels (game_id, level_number, level_name, description, passing_score) VALUES
(4, 1, 'Tebak Angka - Dasar', 'Tebak angka antara 1 dan 100. Skor berdasarkan jumlah tebakan (lebih sedikit tebakan = skor lebih tinggi).', 0);

-- Insert Levels untuk Hitung Cepat (Game ID 5)
-- Level 1: Mudah (penjumlahan & pengurangan, angka kecil)
-- Level 2: Sedang (tambah perkalian, angka sedang)
-- Level 3: Sulit (semua operasi termasuk pembagian, angka besar)
INSERT INTO levels (game_id, level_number, level_name, description, passing_score) VALUES
(5, 1, 'Hitung Cepat - Mudah', '10 soal penjumlahan & pengurangan sederhana (angka 1-20). Waktu: 60 detik.', 60),
(5, 2, 'Hitung Cepat - Sedang', '15 soal termasuk perkalian (angka 1-50). Waktu: 90 detik.', 70),
(5, 3, 'Hitung Cepat - Sulit', '20 soal semua operasi matematika (angka 1-100). Waktu: 120 detik.', 80);

-- Insert Levels untuk Tebak Kata (Game ID 6)
INSERT INTO levels (game_id, level_number, level_name, description, passing_score) VALUES
(6, 1, 'Tebak Kata - Mudah', 'Kata-kata umum tentang statistik (5-8 huruf)', 70),
(6, 2, 'Tebak Kata - Sedang', 'Istilah ekonomi dan data (8-12 huruf)', 75),
(6, 3, 'Tebak Kata - Sulit', 'Terminologi statistik lanjutan', 80);

-- Insert sample Word Questions untuk Tebak Kata
-- CATATAN: Setelah menjalankan INSERT levels di atas, cek level_id yang sebenarnya dengan:
-- SELECT level_id, level_name FROM levels WHERE game_id = 6;
-- Lalu sesuaikan level_id di bawah ini sesuai hasil query

-- Contoh jika level_id untuk game 6 adalah 10, 11, 12:
-- Level 1 Tebak Kata (ganti 10 dengan level_id sebenarnya)
INSERT INTO word_questions (level_id, word_text, hint, points)
SELECT l.level_id, 'STATISTIK', 'Ilmu tentang pengumpulan dan analisis data', 10
FROM levels l WHERE l.game_id = 6 AND l.level_number = 1
UNION ALL
SELECT l.level_id, 'SENSUS', 'Pendataan penduduk nasional secara berkala', 10
FROM levels l WHERE l.game_id = 6 AND l.level_number = 1
UNION ALL
SELECT l.level_id, 'POPULASI', 'Jumlah penduduk suatu wilayah', 10
FROM levels l WHERE l.game_id = 6 AND l.level_number = 1
UNION ALL
SELECT l.level_id, 'EKONOMI', 'Ilmu tentang produksi dan konsumsi', 10
FROM levels l WHERE l.game_id = 6 AND l.level_number = 1
UNION ALL
SELECT l.level_id, 'INFLASI', 'Kenaikan harga barang secara umum', 10
FROM levels l WHERE l.game_id = 6 AND l.level_number = 1;

-- Level 2 Tebak Kata
INSERT INTO word_questions (level_id, word_text, hint, points)
SELECT l.level_id, 'DEMOGRAFI', 'Ilmu tentang kependudukan', 10
FROM levels l WHERE l.game_id = 6 AND l.level_number = 2
UNION ALL
SELECT l.level_id, 'PERDAGANGAN', 'Aktivitas jual beli barang dan jasa', 10
FROM levels l WHERE l.game_id = 6 AND l.level_number = 2
UNION ALL
SELECT l.level_id, 'PERTUMBUHAN', 'Peningkatan nilai dari waktu ke waktu', 10
FROM levels l WHERE l.game_id = 6 AND l.level_number = 2
UNION ALL
SELECT l.level_id, 'PRODUKTIVITAS', 'Kemampuan menghasilkan output', 10
FROM levels l WHERE l.game_id = 6 AND l.level_number = 2
UNION ALL
SELECT l.level_id, 'EKSPOR', 'Pengiriman barang ke luar negeri', 10
FROM levels l WHERE l.game_id = 6 AND l.level_number = 2;

-- Level 3 Tebak Kata
INSERT INTO word_questions (level_id, word_text, hint, points)
SELECT l.level_id, 'INDEKS', 'Angka untuk mengukur perubahan relatif', 10
FROM levels l WHERE l.game_id = 6 AND l.level_number = 3
UNION ALL
SELECT l.level_id, 'TABULASI', 'Penyajian data dalam bentuk tabel', 10
FROM levels l WHERE l.game_id = 6 AND l.level_number = 3
UNION ALL
SELECT l.level_id, 'REGRESSION', 'Analisis hubungan antar variabel', 10
FROM levels l WHERE l.game_id = 6 AND l.level_number = 3
UNION ALL
SELECT l.level_id, 'SAMPLING', 'Pengambilan contoh dari populasi', 10
FROM levels l WHERE l.game_id = 6 AND l.level_number = 3
UNION ALL
SELECT l.level_id, 'KORELASI', 'Hubungan antara dua variabel', 10
FROM levels l WHERE l.game_id = 6 AND l.level_number = 3;

-- Insert Levels untuk Urut Data (Game ID 7)
-- Game ini tidak butuh tabel soal terpisah (soal hardcoded di PHP dengan data asli Indonesia)
INSERT INTO levels (game_id, level_number, level_name, description, passing_score) VALUES
(7, 1, 'Urut Data - Mudah', 'Urutkan data provinsi berdasarkan jumlah penduduk', 70),
(7, 2, 'Urut Data - Sedang', 'Urutkan data ekonomi Indonesia (inflasi, ekspor, pertumbuhan)', 75),
(7, 3, 'Urut Data - Sulit', 'Urutkan data statistik kompleks (IPM, kemiskinan, PDRB)', 80);

