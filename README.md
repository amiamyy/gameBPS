# 🎮 BPS Game Edukasi - Website Game Statistik Indonesia

Website game edukasi interaktif untuk Badan Pusat Statistik dengan 3 jenis permainan yang dirancang untuk meningkatkan literasi data Indonesia.

## ✨ Fitur Utama

### 🎯 Untuk User
- **Landing Page Menarik** - Desain modern dengan animasi karakter dan bubble chat
- **7 Jenis Permainan:**
  - 🎯 **Quiz Statistik Indonesia** - Pertanyaan seputar data BPS
  - 📊 **Tebak Data Indonesia** - Tebak angka statistik dengan akurat
  - 🧩 **Memory Match Statistik** - Cocokkan kartu data yang sama
  - 🎲 **Tebak Angka** - Game cepat tebak angka (guest friendly)
  - ⚡ **Hitung Cepat** - Latih kemampuan matematika dengan soal hitung cepat dan timer
  - 🔤 **Tebak Kata** - Tebak kata seperti Hangman (guest friendly)
  - 📊 **Urut Data** - Urutkan data statistik Indonesia (edukatif & interaktif)
- **Sistem Level** - User harus menyelesaikan level 1 untuk unlock level berikutnya
- **Tracking Progress** - Skor, level tertinggi, dan achievements
- **Leaderboard** - Kompetisi dengan pemain lain

> **Catatan penting:** Fitur pendaftaran dan login untuk pengguna umum saat ini dinonaktifkan. Pengunjung dapat memainkan game sebagai tamu (guest). Jika membutuhkan akun, hubungi administrator.

### 👨‍💼 Untuk Admin
- **Dashboard Analytics** - Statistik lengkap aktivitas user
- **Manajemen User** - Lihat dan kelola semua user
- **Monitoring Game** - Aktivitas game real-time
- **Top Players** - Ranking pemain terbaik
- **Kelola Games** - CRUD untuk menambah, edit, hapus game
- **Kelola Levels** - CRUD untuk mengelola level setiap game
- **Kelola Soal** - CRUD untuk mengelola soal quiz, tebak data, dan tebak kata

## 🗂️ Struktur Folder

```
game2/
├── admin/                  # Panel Admin
│   ├── dashboard.php      # Dashboard admin
│   ├── login.php          # Login admin
│   ├── manage_games.php   # CRUD Games
│   ├── manage_levels.php  # CRUD Levels
│   └── manage_questions.php # CRUD Soal (quiz/data/word)
├── assets/
│   ├── css/               # File CSS
│   │   ├── landing.css    # Style landing page
│   │   ├── auth.css       # Style login/register
│   │   ├── games.css      # Style halaman games
│   │   └── quiz.css       # Style game quiz
│   ├── js/                # File JavaScript
│   │   ├── landing.js     # Script landing page
│   │   └── games.js       # Script halaman games
│   └── images/            # Gambar dan asset
├── config/
│   └── config.php         # Konfigurasi database & functions
├── games/                 # File game
│   ├── quiz.php           # Game Quiz Statistik
│   ├── tebak_data.php     # Game Tebak Data
│   ├── memory_match.php   # Game Memory Match
│   ├── guess_number.php   # Game Tebak Angka
│   ├── quick_math.php     # Game Hitung Cepat
│   ├── guess_word.php     # Game Tebak Kata
│   └── sort_data.php      # Game Urut Data
├── includes/
│   └── save_score.php     # Handler simpan skor
├── pages/
│   └── (user login/registration: DINONAKTIFKAN)
│   ├── games.php          # Halaman pilih game
│   └── logout.php         # Logout
├── database.sql           # SQL Database Schema
└── index.php              # Landing Page
```

## 🚀 Cara Install

### Persyaratan
- **XAMPP** / WAMP / LAMP / MAMP
- **PHP** 7.4 atau lebih baru
- **MySQL** 5.7 atau lebih baru
- Browser modern (Chrome, Firefox, Edge)

### Langkah-langkah Instalasi

#### 1. Setup Database

1. Buka **phpMyAdmin** (http://localhost/phpmyadmin)
2. Buat database baru dengan nama `bps_game_db`
3. Pilih database tersebut
4. Klik tab **Import**
5. Pilih file `database.sql` yang ada di folder project
6. Klik **Go** untuk mengimpor

#### 2. Konfigurasi File

1. Buka file `config/config.php`
2. Sesuaikan setting database jika perlu:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bps_game_db');
```
3. Sesuaikan BASE_URL jika folder berbeda:
```php
define('BASE_URL', 'http://localhost/game2/');
```

#### 3. Jalankan Aplikasi

1. Pastikan Apache dan MySQL di XAMPP sudah running
2. Buka browser dan akses: **http://localhost/game2/**
3. Landing page akan tampil dengan animasi

## 👤 Akun Default

### Akun

- User biasa: pendaftaran dan login pengguna umum dinonaktifkan. Anda dapat bermain sebagai tamu.
- Admin:
  - **Username:** `admin`
  - **Password:** `password123`
  - **URL Login:** http://localhost/game2/admin/login.php

## 🎮 Cara Bermain

### Quiz Statistik
1. Login ke akun Anda
2. Pilih "Quiz Statistik Indonesia"
3. Mulai dari Level 1
4. Jawab pertanyaan dengan benar
5. Dapatkan skor minimal 70% untuk unlock level berikutnya

### Tebak Data
1. Pilih "Tebak Data Indonesia"
2. Baca pertanyaan dengan cermat
3. Perhatikan hint yang diberikan
4. Masukkan angka tebakan Anda
5. Semakin akurat, semakin tinggi skornya!

### Memory Match
1. Pilih "Memory Match Statistik"
2. Klik kartu untuk membalik
3. Cocokkan 2 kartu yang berpasangan
4. Selesaikan dengan waktu dan langkah seminimal mungkin

### Tebak Angka
1. Pilih "Tebak Angka"
2. Sistem akan memilih angka acak 1-100
3. Masukkan tebakan Anda
4. Ikuti petunjuk (terlalu besar/kecil)
5. Semakin sedikit percobaan, semakin tinggi skor!

### Hitung Cepat
1. Pilih "Hitung Cepat" dan pilih level (Mudah/Sedang/Sulit)
2. Jawab soal matematika secepat mungkin
3. Perhatikan timer yang berjalan
4. Skor berdasarkan akurasi + bonus waktu tersisa
5. Klik "Lewati" jika ingin skip soal

### Tebak Kata
1. Pilih "Tebak Kata"
2. Baca petunjuk (hint) yang diberikan
3. Tebak huruf dengan mengklik keyboard virtual
4. Hindari salah tebak terlalu banyak (maksimal 6 kesalahan)
5. Selesaikan semua kata untuk skor maksimal

### Urut Data
1. Pilih "Urut Data" dan pilih level
2. Baca instruksi urutan yang diminta (terkecil → terbesar)
3. Seret (drag) dan lepas (drop) kartu data untuk mengurutkan
4. Klik "Cek Jawaban" untuk validasi
5. Data yang benar akan hijau, yang salah akan merah
6. Perbaiki urutan hingga semua benar dan klik "Submit"

## 🔧 Panel Admin

### Fitur CRUD Lengkap

#### Kelola Games
- **URL:** `http://localhost/game2/admin/manage_games.php`
- **Fitur:**
  - Tambah game baru dengan nama, tipe, deskripsi, thumbnail
  - Edit game yang sudah ada
  - Hapus game (akan menghapus semua level dan soal terkait)
  - Toggle status aktif/nonaktif

#### Kelola Levels
- **URL:** `http://localhost/game2/admin/manage_levels.php`
- **Fitur:**
  - Tambah level untuk setiap game
  - Set level number, nama, deskripsi
  - Atur passing score dan time limit
  - Edit/hapus level
  - Filter per game

#### Kelola Soal
- **URL:** `http://localhost/game2/admin/manage_questions.php`
- **Fitur:**
  - Support 3 jenis soal:
    - **Quiz:** Multiple choice dengan 4 pilihan (A/B/C/D)
    - **Tebak Data:** Soal angka dengan tolerance ±
    - **Tebak Kata:** Kata dan petunjuk untuk game Hangman
  - Tambah soal per level
  - Edit soal yang ada
  - Hapus soal
  - Filter per level dan tipe soal

### Cara Menggunakan Admin Panel
1. Login sebagai admin di `http://localhost/game2/admin/login.php`
2. Di dashboard, klik tombol **"🎮 Kelola Games"**, **"📊 Kelola Levels"**, atau **"📝 Kelola Soal"**
3. Untuk menambah game baru:
   - Klik "➕ Tambah Game"
   - Isi form (nama, tipe, deskripsi, thumbnail)
   - Klik "💾 Simpan"
4. Untuk menambah level:
   - Pilih game di "Kelola Levels"
   - Klik "➕ Tambah Level"
   - Isi level number, nama, passing score, time limit
5. Untuk menambah soal:
   - Pilih tipe soal (Quiz/Data/Word)
   - Pilih level dari dropdown
   - Klik "➕ Tambah Soal"
   - Isi form sesuai tipe soal
   - Klik "💾 Simpan"

## 🎯 Sistem Level

- Setiap game memiliki **3 level**
- Level 1: Pemula (mudah)
- Level 2: Menengah (sedang)
- Level 3: Mahir (sulit)
- User harus **lulus level sebelumnya** untuk membuka level berikutnya
- **Passing Score:** 70-80% tergantung level

## 🗃️ Struktur Database

### Tabel Utama:
- **users** - Data user dan admin
- **games** - Daftar game yang tersedia
- **levels** - Level untuk setiap game
- **questions** - Soal untuk quiz (multiple choice)
- **data_questions** - Soal untuk tebak data (angka)
- **word_questions** - Kata untuk tebak kata (Hangman)
- **scores** - Rekaman skor user
- **user_progress** - Progress user di setiap game
- **achievements** - Pencapaian user

## 🎨 Fitur Desain

- ✅ **Responsive Design** - Tampil sempurna di desktop dan mobile
- ✅ **Animasi Smooth** - Animasi karakter dan elemen interaktif
- ✅ **Bubble Chat** - Karakter dengan pesan dinamis
- ✅ **Gradient Modern** - Warna tema Indonesia yang menarik
- ✅ **Icon Emoji** - Penggunaan emoji untuk visual yang fun
- ✅ **Shadow & Effects** - Depth dan dimensi yang profesional

## 🔧 Kustomisasi

### Menambah Pertanyaan Quiz
Edit file `database.sql` atau tambah langsung via phpMyAdmin:
```sql
INSERT INTO questions (level_id, question_text, option_a, option_b, option_c, option_d, correct_answer, explanation, points) 
VALUES (1, 'Pertanyaan baru?', 'A', 'B', 'C', 'D', 'A', 'Penjelasan', 10);
```

### Mengubah Tema Warna
Edit file `assets/css/*.css` dan ubah CSS variables. Catatan: proyek kini menggunakan palet warna baru; contoh variabel saat ini:
```css
:root {
  --primary: #8E2B2B;    /* deep brick red */
  --secondary: #C57F5A;  /* warm tan/brown */
  --accent: #E9D7A6;     /* light beige */
  --light-cream: #FBF4CF;/* pale cream */
}
```

### Menambah Level Baru
```sql
INSERT INTO levels (game_id, level_number, level_name, description, passing_score, time_limit) 
VALUES (1, 4, 'Level 4 - Expert', 'Level sangat sulit', 85, 300);
```

## 📱 Browser Support

- ✅ Google Chrome (Recommended)
- ✅ Mozilla Firefox
- ✅ Microsoft Edge
- ✅ Safari
- ⚠️ Internet Explorer (Not Recommended)

## 🐛 Troubleshooting

### Database Connection Error
- Pastikan MySQL running di XAMPP
- Cek kredensial database di `config/config.php`
- Pastikan database `bps_game_db` sudah dibuat

### Page Not Found (404)
- Periksa BASE_URL di `config/config.php`
- Pastikan folder berada di `htdocs/game2/`

### Session Error
- Pastikan PHP session enabled
- Cek folder `tmp` memiliki write permission

### CSS/JS Not Loading
- Clear browser cache
- Periksa path file di HTML
- Cek console browser untuk error

## 📈 Pengembangan Lebih Lanjut

Ide fitur tambahan:
- [ ] Sistem ranking global
- [ ] Badges dan achievements lebih banyak
- [ ] Multiplayer mode
- [ ] Export data ke Excel
- [ ] Integrasi API BPS
- [ ] Notifikasi real-time
- [ ] Mobile app version

## 👨‍💻 Developer Info

Project ini dibuat untuk Badan Pusat Statistik Indonesia sebagai media edukasi interaktif tentang data dan statistik Indonesia.

### Tech Stack:
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
- **Backend:** PHP 7.4+
- **Database:** MySQL
- **Design:** Custom CSS dengan Poppins font

## 📝 License

© 2025 Badan Pusat Statistik. All rights reserved.

---

## 🎉 Selamat Bermain!

Jelajahi dunia statistik Indonesia dengan cara yang fun dan interaktif! 🇮🇩📊

**Ada pertanyaan?**
Hubungi tim developer atau baca dokumentasi lebih lanjut.

---

**Made with ❤️ for BPS Indonesia**
