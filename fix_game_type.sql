-- Fix untuk masalah game_type yang kosong atau NULL
-- Jalankan query ini di phpMyAdmin jika masih error

-- Cek data games saat ini
SELECT game_id, game_name, game_type, is_active FROM games;

-- Update game_type jika kosong atau NULL
UPDATE games SET game_type = 'quiz' WHERE game_id = 1 AND (game_type IS NULL OR game_type = '');
UPDATE games SET game_type = 'tebak_data' WHERE game_id = 2 AND (game_type IS NULL OR game_type = '');
UPDATE games SET game_type = 'memory_match' WHERE game_id = 3 AND (game_type IS NULL OR game_type = '');

-- Pastikan game_type tidak boleh NULL di masa depan
ALTER TABLE games MODIFY COLUMN game_type ENUM('quiz', 'tebak_data', 'memory_match') NOT NULL;

-- Verifikasi hasil
SELECT game_id, game_name, game_type, is_active FROM games;
