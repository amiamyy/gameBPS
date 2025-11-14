<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BPS Kabupaten Bangkalan - Game Edukasi Statistik Madura</title>
    <link rel="stylesheet" href="assets/css/landing.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Animated Background -->
    <div class="animated-bg">
        <div class="floating-icon" style="left: 10%; animation-delay: 0s;">📊</div>
        <div class="floating-icon" style="left: 20%; animation-delay: 2s;">🌊</div>
        <div class="floating-icon" style="left: 30%; animation-delay: 1s;">�</div>
        <div class="floating-icon" style="left: 70%; animation-delay: 3s;">🏝️</div>
        <div class="floating-icon" style="left: 80%; animation-delay: 1.5s;">⛵</div>
        <div class="floating-icon" style="left: 90%; animation-delay: 2.5s;">�</div>
    </div>

    <!-- Main Container -->
    <div class="container">
        <!-- Header -->
        <header class="header">
            <div class="logo-section">
                <div class="logo-icon">📊</div>
                <h1 class="logo-text">BPS Bangkalan<span> Game Edukasi</span></h1>
            </div>
            <nav class="nav">
                <!-- User login/registration disabled -->
                <a href="pages/games.php" class="nav-link">Mulai Bermain</a>
                <a href="admin/login.php" class="nav-link">Admin</a>
            </nav>
        </header>

        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <div class="badge">�️ Badan Pusat Statistik Kabupaten Bangkalan</div>
                <h1 class="hero-title">
                    Bermain Sambil Belajar <br>
                    <span class="gradient-text">Data Bangkalan & Madura</span>
                </h1>
                <p class="hero-subtitle">
                    Jelajahi statistik Kabupaten Bangkalan dan Pulau Madura melalui game interaktif! 
                    Kenali potensi daerah sambil bersenang-senang dengan data yang menarik.
                </p>
                <div class="hero-buttons">
                    <a href="pages/games.php" class="btn btn-primary btn-play">
                        <span class="btn-icon">🎮</span>
                        MULAI BERMAIN
                    </a>
                    <a href="#features" class="btn btn-secondary">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
                <div class="stats-row">
                    <div class="stat-item">
                        <div class="stat-number">3</div>
                        <div class="stat-label">Game Seru</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">9</div>
                        <div class="stat-label">Level Menantang</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">∞</div>
                        <div class="stat-label">Pengetahuan Baru</div>
                    </div>
                </div>
            </div>

            <!-- Animated Character -->
            <div class="hero-character">
                <div class="character-container">
                    <div class="character">
                        <div class="character-head">
                            <div class="character-face">😊</div>
                        </div>
                        <div class="character-body"></div>
                    </div>
                    
                    <!-- Bubble Chat -->
                    <div class="bubble-chat">
                        <p id="chat-text">Selamat datang di Bangkalan! 🏝️</p>
                    </div>
                    
                    <!-- Floating Data Elements -->
                    <div class="floating-data" style="top: 10%; left: -20%;">
                        <div class="data-card">📈 +12%</div>
                    </div>
                    <div class="floating-data" style="top: 50%; right: -30%;">
                        <div class="data-card">🏆 Level UP!</div>
                    </div>
                    <div class="floating-data" style="bottom: 20%; left: -10%;">
                        <div class="data-card">⭐ 100pts</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="features">
            <h2 class="section-title">Pilihan <span class="gradient-text">Game</span> Kami</h2>
            <p class="section-subtitle">Tiga jenis permainan yang dirancang khusus untuk mengenal Bangkalan dan Madura</p>
            
            <div class="features-grid">
                <!-- Quiz Statistik -->
                <div class="feature-card" data-aos="fade-up">
                    <div class="feature-icon">❓</div>
                    <h3>Quiz Statistik Bangkalan</h3>
                    <p>Uji pengetahuanmu tentang data dan statistik Bangkalan & Madura melalui pertanyaan menarik dengan sistem level bertingkat</p>
                    <div class="feature-badge">3 Level</div>
                </div>

                <!-- Tebak Data -->
                <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-icon">🎯</div>
                    <h3>Tebak Data Bangkalan</h3>
                    <p>Asah intuisi statistikmu! Tebak angka-angka penting tentang Bangkalan dan Madura dengan akurat</p>
                    <div class="feature-badge">3 Level</div>
                </div>

                <!-- Memory Match -->
                <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon">🧩</div>
                    <h3>Memory Match Statistik</h3>
                    <p>Latih memori dan konsentrasimu dengan mencocokkan kartu-kartu data statistik yang sama</p>
                    <div class="feature-badge">3 Level</div>
                </div>
            </div>
        </section>

        <!-- How to Play Section -->
        <section class="how-to-play">
            <h2 class="section-title">Cara <span class="gradient-text">Bermain</span></h2>
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3>Mulai</h3>
                    <p>Klik "Mulai Bermain" untuk langsung menjelajah game (fitur akun dinonaktifkan)</p>
                </div>
                <div class="step-arrow">→</div>
                <div class="step">
                    <div class="step-number">2</div>
                    <h3>Pilih Game</h3>
                    <p>Pilih salah satu dari 3 game yang tersedia</p>
                </div>
                <div class="step-arrow">→</div>
                <div class="step">
                    <div class="step-number">3</div>
                    <h3>Selesaikan Level</h3>
                    <p>Mainkan dari level 1 hingga unlock semua level</p>
                </div>
                <div class="step-arrow">→</div>
                <div class="step">
                    <div class="step-number">4</div>
                    <h3>Raih Skor Tertinggi</h3>
                    <p>Kumpulkan poin dan jadilah yang terbaik!</p>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section">
            <div class="cta-content">
                <h2>Siap Mengenal Bangkalan Lebih Dalam?</h2>
                <p>Bergabunglah dengan ribuan pemain lainnya dan tingkatkan pengetahuan tentang Bangkalan & Madura!</p>
                <a href="pages/games.php" class="btn btn-primary btn-large">
                    🚀 Mulai Sekarang Gratis!
                </a>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>BPS Bangkalan Game Edukasi</h3>
                    <p>Platform edukasi interaktif untuk mengenal statistik Kabupaten Bangkalan dan Pulau Madura</p>
                </div>
                <div class="footer-section">
                    <h4>Link Cepat</h4>
                    <a href="pages/games.php">Mulai Bermain</a>
                    <a href="admin/login.php">Admin</a>
                </div>
                <div class="footer-section">
                    <h4>Tentang</h4>
                    <a href="https://bangkalankab.bps.go.id" target="_blank">BPS Bangkalan</a>
                    <a href="https://www.bps.go.id" target="_blank">BPS Indonesia</a>
                    <a href="#">Kontak Kami</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Badan Pusat Statistik Kabupaten Bangkalan. Hak Cipta Dilindungi.</p>
            </div>
        </footer>
    </div>

    <script src="assets/js/landing.js"></script>
</body>
</html>
